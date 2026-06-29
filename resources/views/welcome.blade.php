<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Willkommen bei Abalo</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
<div id="app">
    <maintenance-banner></maintenance-banner>
    <sitemenu></sitemenu>
    
    <div class="main-container" style="text-align: center; margin-top: 4rem;">
        <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-weight: 800;">Abalo.</h1>
        <p style="color: var(--secondary-color); font-size: 1.25rem; max-width: 600px; margin: 0 auto 3rem auto;">
            Ihr Premium-Marktplatz für exklusive Artikel. Entdecken Sie jetzt unsere neuesten Angebote oder verkaufen Sie Ihre eigenen Produkte schnell und einfach.
        </p>
        
        <div style="display: flex; gap: 1rem; justify-content: center; margin-bottom: 4rem;">
            <a href="/articles" class="btn btn--primary">Artikel durchstöbern</a>
            <a href="/newarticle" class="btn btn--secondary" style="background: transparent; border: 2px solid var(--primary-color); color: var(--text-color); text-decoration: none;">Artikel verkaufen</a>
        </div>
    </div>

    <!-- Infinite Article Marquee -->
    <article-marquee></article-marquee>
</div>
</body>
</html>
