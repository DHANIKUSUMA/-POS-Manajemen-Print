<?php
require_once __DIR__ . '/config/Config.php';
class SupabaseStorage
{
    private string $projectUrl;
    private string $secretKey;

    public function __construct()
    {
        $this->projectUrl = SUPABASE_URL;
        $this->secretKey  = SUPABASE_KEY;
    }

    /**
     * Mengunggah file ke Supabase Storage lewat REST API (cURL), tanpa SDK/Composer.
     *
     * @param string $tmpFilePath Path file sementara dari $_FILES['xxx']['tmp_name']
     * @param string $fileName    Nama file yang akan disimpan di Supabase (sudah termasuk ekstensi)
     * @param string $bucketName  Nama bucket tujuan di Supabase Storage
     * @return string|null        URL publik file jika berhasil, null jika gagal
     */
    public function upload(string $tmpFilePath, string $fileName, string $bucketName = 'bukti-pembayaran'): ?string
    {
        // 0. Bersihkan nama file: ganti spasi & karakter aneh dengan underscore,
        //    supaya aman dipakai sebagai bagian dari URL
        $fileName = preg_replace('/\s+/', '_', $fileName);            // spasi -> underscore
        $fileName = preg_replace('/[^A-Za-z0-9._-]/', '', $fileName); // buang karakter selain huruf/angka/titik/underscore/strip

        // 1. Baca isi file dari lokasi sementara
        $fileContent = file_get_contents($tmpFilePath);
        if ($fileContent === false) {
            error_log('Gagal membaca file sementara: ' . $tmpFilePath);
            return null;
        }

        $mimeType = mime_content_type($tmpFilePath);

        // 2. Susun endpoint Supabase Storage API
        //    Format: {project_url}/storage/v1/object/{bucket}/{path_file}
        $endpoint = "{$this->projectUrl}/storage/v1/object/{$bucketName}/{$fileName}";

        // 3. Kirim request PUT via cURL
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fileContent);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'apikey: ' . $this->secretKey,                 // key format baru (sb_secret_...) WAJIB dikirim di sini
            'Authorization: Bearer ' . $this->secretKey,   // boleh tetap ada, aman karena nilainya identik dengan apikey
            'Content-Type: ' . $mimeType,
            'x-upsert: true', // true = boleh menimpa jika nama file sama
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response  = curl_exec($ch);
        $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);


        curl_close($ch);

        // 4. Cek hasil upload
        if ($curlError) {
            error_log('Supabase upload cURL error: ' . $curlError);
            return null;
        }

        if ($httpCode !== 200) {
            error_log('Supabase upload gagal. HTTP ' . $httpCode . ' - ' . $response);
            return null;
        }

        // 5. Kalau berhasil, susun dan kembalikan URL publiknya
        return "{$this->projectUrl}/storage/v1/object/public/{$bucketName}/{$fileName}";
    }
}