<?php

class Flasher {
    public static function setFlash($pesan, $aksi, $tipe)
    {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'aksi' => $aksi,
            'tipe' => $tipe
        ];
    }

    public static function flash()
    {
        if(isset($_SESSION['flash'])) :
?>

<div class="mb-4 p-4 rounded-lg text-white
<?= $_SESSION['flash']['tipe'] == 'success'
    ? 'bg-green-500'
    : 'bg-red-500'; ?>">

    Data <strong><?= $_SESSION['flash']['pesan']; ?></strong>
    <?= $_SESSION['flash']['aksi']; ?>

</div>

<?php
        unset($_SESSION['flash']);
        endif;
    }
}