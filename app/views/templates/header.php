<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']?> </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">   
    <script>
        tailwind.config = {
        theme: {
            extend: {
            fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
            colors: {
                brand: {
                50: '#f0f4ff',
                100: '#dde8ff',
                200: '#c7d9ff',
                600: '#1d4ed8',
                700: '#1e40af',
                },
            },
            },
        },
        };
    </script>
    <style>
        .page{ display:none; }
        .page.active{ display:block; }
        .nav-item.active{ color:#1D4ED8; background:#EFF6FF; }
        [data-modal]{ display:none; }
        [data-modal].open{ display:flex; }
        #sidebar{ transition:transform .25s ease; }
        @media (max-width: 1023px){
            #sidebar{ transform:translateX(-100%); position:fixed; }
            #sidebar.open{ transform:translateX(0); }
        }
    </style>
</head>
