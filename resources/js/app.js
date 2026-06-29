import './bootstrap';
import { sum, multiply, add } from 'mathjs';
import { createApp } from 'vue';
import ArticleSearch from './components/ArticleSearch.vue';
import ArticleInput from './components/ArticleInput.vue';
import ArticleMarquee from './components/ArticleMarquee.vue';
import AdminDashboard from './components/AdminDashboard.vue';
import CheckoutPage from './components/CheckoutPage.vue';

import SiteHeader from './components/SiteHeader.vue';
import SiteBody from './components/SiteBody.vue';
import SiteFooter from './components/SiteFooter.vue';
import SiteMenu from './components/SiteMenu.vue';
import MaintenanceBanner from './components/MaintenanceBanner.vue';

//popup
import PrimeVue from 'primevue/config';
import ToastService from 'primevue/toastservice';
import Aura from '@primeuix/themes/aura';

const app = createApp({});

app.use(PrimeVue, { theme: { preset: Aura } });
app.use(ToastService);

app.component('article-search', ArticleSearch);
app.component('article-input', ArticleInput);
app.component('article-marquee', ArticleMarquee);
app.component('admin-dashboard', AdminDashboard);
app.component('checkout-page', CheckoutPage);
app.component('siteheader', SiteHeader);
app.component('sitebody', SiteBody);
app.component('sitefooter', SiteFooter);
app.component('sitemenu', SiteMenu);
app.component('maintenance-banner', MaintenanceBanner);

if (document.getElementById('app')) {
    app.mount('#app');
}
// ==========================================
// 1. WARENKORB LOGIK
// ==========================================
document.addEventListener("DOMContentLoaded", () => {
    if (document.getElementById('cart-list')) {
        window.loadCart();
    }
});

window.loadCart = function() {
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
};

window.addToCart = function(articleId) {
    fetch('/api/shoppingcart', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `articleid=${articleId}`
    }).then(() => window.loadCart());
};

window.removeFromCart = function(cartId, articleId) {
    fetch(`/api/shoppingcart/${cartId}/articles/${articleId}`, {
        method: 'DELETE'
    }).then(() => window.loadCart());
};




// ==========================================
// 4. PRODUKTDATEN & STATISTIK-FUNKTIONEN
// ==========================================
window.data = {
    'produkte': [
        { name: 'Ritterburg', preis: 59.99, kategorie: 1, anzahl: 3 },
        { name: 'Gartenschlau 10m', preis: 6.50, kategorie: 2, anzahl: 5 },
        { name: 'Robomaster' ,preis: 199.99, kategorie: 1, anzahl: 2 },
        { name: 'Pool 250x400', preis: 250, kategorie: 2, anzahl: 8 },
        { name: 'Rasenmähroboter', preis: 380.95, kategorie: 2, anzahl: 4 },
        { name: 'Prinzessinnenschloss', preis: 59.99, kategorie: 1, anzahl: 5 }
    ],
    'kategorien': [
        { id: 1, name: 'Spielzeug' },
        { id: 2, name: 'Garten' }
    ]
};

window.getMaxPreis = function(dta) {
    let temp = Number.MIN_SAFE_INTEGER;
    let name ="";
    dta.forEach(item => {
        if(item.preis > temp) { temp = item.preis; name = item.name; }
    });
    return name;
};

window.getMinPreisProdukt = function(dta) {
    let temp = Number.MAX_SAFE_INTEGER;
    let obj;
    dta.forEach(item => {
        if(item.preis < temp) { temp = item.preis; obj = item; }
    });
    return obj;
};

window.getPreisSum = function(dta) {
    // let sum = 0;
    // dta.forEach(item => sum += item.preis);
    //return sum;
    //  Einsatz: Wir nutzen math.sum(), um ein Array an Werten zu addieren
    const preise = dta.map(item => item.preis);
    return sum(preise);
};

window.getGesamtWert = function(dta) {
   // let sum = 0;
   // dta.forEach(item => sum += item.preis * item.anzahl);
   // return sum;
    // Einsatz: Präzise Multiplikation und Addition mit math.js
    let gesamt = 0;
    dta.forEach(item => {
        let wert = multiply(item.preis, item.anzahl);
        gesamt = add(gesamt, wert);
    });
    return gesamt;
};

window.getAnzahlProdukteOfKategorie = function(dta, cat) {
    let id = cat === "Garten" ? 2 : 1;
    let sum = 0;
    dta.forEach(item => {
        if(item.kategorie === id) sum += item.anzahl;
    });
    return sum;
};


// ==========================================
// 5. COOKIE BANNER
// ==========================================
(function() {
    const COOKIE_NAME = "abalo_cookie_consent";
    const COOKIE_VALUE = "accepted";
    const DAYS_VALID = 30;

    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Lax";
    }

    function getCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i].trim();
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    function showBanner() {
        const banner = document.createElement('div');
        banner.id = 'cookie-banner';
        banner.innerHTML = `
            <div class="cookie-content" style="position:fixed; bottom:0; left:0; width:100%; background:var(--glass-bg); backdrop-filter:blur(15px); padding:1.5rem; text-align:center; border-top:1px solid var(--glass-border); z-index:9999; display:flex; flex-direction:column; gap:1rem; align-items:center;">
                <p style="margin:0; font-weight:500;">Wir verwenden Cookies, um Abalo noch besser zu machen.</p>
                <div style="display:flex; gap:1rem;">
                    <button id="decline-cookie" class="btn" style="background:transparent; border:1px solid var(--glass-border); color:var(--text-color);">Ablehnen</button>
                    <button id="accept-cookie" class="btn btn--primary">Einverstanden</button>
                </div>
            </div>
        `;
        document.body.appendChild(banner);

        document.getElementById('accept-cookie').addEventListener('click', function() {
            setCookie(COOKIE_NAME, COOKIE_VALUE, DAYS_VALID);
            banner.remove();
        });

        document.getElementById('decline-cookie').addEventListener('click', function() {
            setCookie(COOKIE_NAME, "declined", DAYS_VALID);
            banner.remove();
        });
    }

    window.addEventListener('load', function() {
        if (!getCookie(COOKIE_NAME)) {
            showBanner();
        }
    });
})();
