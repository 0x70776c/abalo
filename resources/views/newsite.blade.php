<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Abalo - Neue Einstiegsseite</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

</head>
</head>
<body>

<div id="app">

    <maintenance-banner></maintenance-banner>

    <siteheader></siteheader>

    <sitebody></sitebody>

    <sitefooter></sitefooter>

</div>

</body>
</html>
