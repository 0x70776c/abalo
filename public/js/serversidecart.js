document.addEventListener("DOMContentLoaded", loadCart);

function loadCart() {
    fetch('/api/shoppingcart')
        .then(res => res.json())
        .then(items => {
            const list = document.getElementById('cart-list');
            if (!list) return;

            list.innerHTML = items.length ? '' : '<li>Der Warenkorb ist noch leer.</li>';

            items.forEach(item => {
                list.innerHTML += `<li>${item.name || item.ab_name}
                    <button onclick="removeFromCart(${item.cart_id}, ${item.article_id})" style="color:red; background:none; border:none; cursor:pointer;">[ - ]</button>
                </li>`;
            });
        });
}

function addToCart(articleId) {
    fetch('/api/shoppingcart', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `articleid=${articleId}`
    }).then(loadCart);
}

function removeFromCart(cartId, articleId) {
    fetch(`/api/shoppingcart/${cartId}/articles/${articleId}`, {
        method: 'DELETE'
    }).then(loadCart);
}
