<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

</head>
<body>
<div id="app">
    <maintenance-banner></maintenance-banner>
    <sitemenu></sitemenu>
    <article-input></article-input>

    <!--<div id="main"></div>-->

</div> </body>
