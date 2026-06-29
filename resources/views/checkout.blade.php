<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasse</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
<div id="app">
    <maintenance-banner></maintenance-banner>
    <sitemenu></sitemenu>
    
    <checkout-page></checkout-page>
</div>
</body>
</html>
