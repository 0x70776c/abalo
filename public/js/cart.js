let cart = [];

function updateView() {
    const list = document.getElementById('cart-list');
    list.innerHTML = '';

    cart.forEach(item => {
        const li = document.createElement('li');
        li.innerText = item.name + ' ';

        const btn = document.createElement('button');
        btn.innerText = '-';
        btn.onclick = () => {
            cart = cart.filter(i => i.id !== item.id); //keepen alle artikel ausser den wir entfernen wollen
            updateView();
        };

        li.appendChild(btn);
        list.appendChild(li);
    });
}

document.querySelectorAll('.add-btn').forEach(btn => {
    btn.onclick = () => {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');

        if (!cart.find(i => i.id === id)) {
            cart.push({id, name});
            updateView();
        }
    };
});
