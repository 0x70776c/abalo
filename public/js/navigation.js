const NavigationMenu = {
    items: [
        { name: "Home" },
        { name: "Kategorien" },
        { name: "Verkaufen" },
        {
            name: "Unternehmen",
            sub: ["Philosophie", "Karriere"]
        }
    ],

    render: function(targetId) {
        const nav = document.getElementById(targetId);
        if (!nav) return;

        let html = '<ul>';

        this.items.forEach(item => {
            html += `<li class="main-item">${item.name}`;

            if (item.sub) {
                html += '<ul class="sub-menu">';
                item.sub.forEach(subItem => {
                    html += `<li>${subItem}</li>`;
                });
                html += '</ul>';
            }

            html += '</li>';
        });

        html += '</ul>';
        nav.innerHTML = html;
    },

    addItem: function(name, subArray = null) {
        const newItem = { name: name };
        if (subArray) {
            newItem.sub = subArray;
        }
        this.items.push(newItem);
    }
};


window.onload = function() {
    NavigationMenu.addItem("Konto");
    NavigationMenu.addItem("Hilfe", ["FAQ", "Support"]);
    NavigationMenu.render('nav-container');
};
