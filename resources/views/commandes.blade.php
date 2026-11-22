<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mes Commandes - ShopStore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0b0f0e] text-gray-100 antialiased">
    <div id="app">
        <commandes-page
            :orders="{{ json_encode($orders) }}"
            :routes="{{ json_encode([
                'home' => url('/'),
                'dashboard' => route('dashboard'),
            ]) }}"
        ></commandes-page>
    </div>
</body>
</html>
