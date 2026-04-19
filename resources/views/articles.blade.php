<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Artikelübersicht</title>
</head>
<body>
<h1>Angebotene Artikel</h1>

<form action="/articles" method="GET">
    <input type="text" name="search" placeholder="Suche nach Artikeln..." value="{{ $search }}">
    <button type="submit">Suchen</button>
</form>

<br>

<table border="1">
    <thead>
    <tr>
        <th>ID</th>
        <th>Bild</th>
        <th>Name</th>
        <th>Preis (in €)</th>
        <th>Beschreibung</th>
    </tr>
    </thead>
    <tbody>
    @foreach($articles as $article)
        <tr>
            <td>{{ $article->id }}</td>
            <td>
                @php
                     $jpgPath = "images/articles/{$article->id}.jpg";
                     $pngPath = "images/articles/{$article->id}.png";
                @endphp

                @if(file_exists(public_path($pngPath)))
                    <img src="{{ asset($pngPath) }}" alt="{{ $article->ab_name }}" width="100">
                @elseif(file_exists(public_path($jpgPath)))
                    <img src="{{ asset($jpgPath) }}" alt="{{ $article->ab_name }}" width="100">
                @else
                    Kein Bild
                @endif
            </td>
            <td>{{ $article->ab_name }}</td>
            <td>{{ number_format($article->ab_price / 100, 2, ',', '.') }} €</td>
            <td>{{ $article->ab_description }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
