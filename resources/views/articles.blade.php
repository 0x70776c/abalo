<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <title>Artikelübersicht</title>
</head>
<body>
<div id="app">
<maintenance-banner></maintenance-banner>

<sitemenu></sitemenu>
<div class="main-container">
    <div class="card cart-card" style="margin-bottom: 2rem;">
        <div class="card__header" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin: 0; font-size: 1.25rem;">Warenkorb</h2>
            <button class="btn btn--primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;" onclick="checkout()">Zur Kasse</button>
        </div>
        <div class="card__body">
            <ul id="cart-list" style="list-style: none; padding: 0; margin: 0;">
                <li style="color: var(--secondary-color);">Der Warenkorb ist noch leer.</li>
            </ul>
        </div>
    </div>

    <style>
        .cart-card ul li {
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-card ul li:last-child {
            border-bottom: none;
        }
        .cart-remove-btn {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.2s;
            font-weight: bold;
        }
        .cart-card ul li:hover .cart-remove-btn {
            opacity: 1;
        }
    </style>
    
    <script>
        function checkout() {
            window.location.href = '/checkout';
        }
        
        // Update the global addToCart function to format the list items correctly
        window.addToCart = function(id) {
            const list = document.getElementById('cart-list');
            if(list.querySelector('li').innerText.includes('leer')) {
                list.innerHTML = '';
            }
            const li = document.createElement('li');
            li.innerHTML = `<span>Artikel #${id}</span> <button class="cart-remove-btn" onclick="this.parentElement.remove(); if(document.getElementById('cart-list').children.length===0) document.getElementById('cart-list').innerHTML='<li style=\\'color: var(--secondary-color);\\'>Der Warenkorb ist noch leer.</li>'">-</button>`;
            list.appendChild(li);
        };
    </script>

    <article-search></article-search>

<br>
{{--
<table class="abalo-table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Bild</th>
        <th>Name</th>
        <th>Preis (in €)</th>
        <th>Beschreibung</th>
        <th>Warenkorb</th>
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
            <td>{{ number_format($article->ab_price / 100, 2, ',', '.') }}€ </td>
            <td>{{ $article->ab_description }}</td>
            <td>
              <!--  <button class="add-btn"
                        data-id="{{ $article->id }}"
                        data-name="{{ $article->ab_name }}">+</button> -->
                <button class="add-btn" onclick="addToCart({{ $article->id }})">+</button>

            </td>
        </tr>
    @endforeach
    </tbody>
</table>
--}}
</div>
</body>
</html>
