<template>
    <div class="main-container" style="margin-top: 2rem;">
        <h1 style="margin-bottom: 2rem;">Kasse</h1>

        <div v-if="!isLoggedIn && !guestMode" class="card" style="max-width: 600px; margin: 0 auto; text-align: center;">
            <div class="card__header">
                <h3>Wie möchten Sie fortfahren?</h3>
            </div>
            <div class="card__body" style="display: flex; gap: 1rem; justify-content: center; padding: 2rem;">
                <button class="btn btn--primary" @click="goToLogin">Einloggen</button>
                <button class="btn" style="background: var(--glass-bg); border: 1px solid var(--primary-color); color: var(--text-color);" @click="guestMode = true">Als Gast bestellen</button>
            </div>
        </div>

        <div v-else style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            
            <div class="card">
                <div class="card__header">
                    <h3>Lieferadresse</h3>
                </div>
                <div class="card__body">
                    <form class="form" @submit.prevent="showPaymentModal = true">
                        <div class="form__group">
                            <label class="form__label">Vor- und Nachname</label>
                            <input class="form__input" type="text" required>
                        </div>
                        <div class="form__group">
                            <label class="form__label">Straße und Hausnummer</label>
                            <input class="form__input" type="text" required>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;">
                            <div class="form__group">
                                <label class="form__label">PLZ</label>
                                <input class="form__input" type="text" required>
                            </div>
                            <div class="form__group">
                                <label class="form__label">Ort</label>
                                <input class="form__input" type="text" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn--primary" style="margin-top: 1rem; width: 100%;">Weiter zur Zahlung</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card__header">
                    <h3>Zusammenfassung</h3>
                </div>
                <div class="card__body">
                    <div v-if="cartItems.length === 0" style="color: var(--secondary-color);">Ihre Artikel werden gleich geladen... oder der Warenkorb ist leer.</div>
                    
                    <ul style="list-style: none; padding: 0; margin: 0; margin-bottom: 1rem;">
                        <li v-for="item in cartItems" :key="item.article_id" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--glass-border);">
                            <span>{{ item.name }}</span>
                            <span style="font-weight: bold;">{{ formatPrice(item.price) }}</span>
                        </li>
                    </ul>
                    
                    <hr style="border: none; border-top: 1px solid var(--glass-border); margin: 1rem 0;">
                    <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.25rem;">
                        <span>Gesamt:</span>
                        <span style="color: var(--primary-color);">{{ formatPrice(totalPrice) }}</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Checkout Modal Overlay -->
        <div v-if="showPaymentModal" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; display:flex; justify-content:center; align-items:center;">
            <div class="modal">
                <form class="payment-form" @submit.prevent="completePurchase">
                    <h3 style="text-align: center; color: #111; margin: 0;">Bezahlung abschließen</h3>
                    <div class="payment--options">
                        <button type="button">Apple</button>
                        <button type="button">Google</button>
                        <button type="button">PayPal</button>
                    </div>
                    <div class="separator">
                        <hr class="line">
                        <p>oder Kreditkarte</p>
                        <hr class="line">
                    </div>
                    <div class="credit-card-info--form">
                        <div class="input_container">
                            <label class="input_label">Name auf Karte</label>
                            <input class="input_field" type="text" placeholder="Max Mustermann">
                        </div>
                        <div class="input_container">
                            <label class="input_label">Kartennummer</label>
                            <input class="input_field" type="number" placeholder="0000 0000 0000 0000">
                        </div>
                        <div class="split">
                            <div class="input_container">
                                <label class="input_label">Gültig bis</label>
                                <input class="input_field" type="text" placeholder="MM/YY">
                            </div>
                            <div class="input_container">
                                <label class="input_label">CVC</label>
                                <input class="input_field" type="number" placeholder="123">
                            </div>
                        </div>
                        <button class="purchase--btn" type="submit">Bezahlen</button>
                        <button type="button" style="background:transparent; border:none; text-align:center; color: #888; cursor:pointer;" @click="showPaymentModal = false">Abbrechen</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const isLoggedIn = ref(false);
const guestMode = ref(false);
const showPaymentModal = ref(false);
const cartItems = ref([]);

const totalPrice = computed(() => {
    return cartItems.value.reduce((sum, item) => sum + item.price, 0);
});

const formatPrice = (priceInCents) => {
    return (priceInCents / 100).toFixed(2).replace('.', ',') + ' €';
};

const checkLoginStatus = async () => {
    try {
        const response = await fetch('/isloggedin');
        const userData = await response.json();
        if (userData && userData.auth === "true" && userData.user) {
            isLoggedIn.value = true;
        }
    } catch (error) {
        console.error("Konnte User-Status nicht prüfen", error);
    }
};

const fetchCartItems = async () => {
    try {
        const response = await axios.get('/api/shoppingcart');
        cartItems.value = response.data;
    } catch (error) {
        console.error("Konnte Warenkorb nicht laden", error);
    }
};

const goToLogin = () => {
    window.location.href = '/login';
};

const completePurchase = () => {
    showPaymentModal.value = false;
    alert('Kauf erfolgreich abgeschlossen!');
    window.location.href = '/articles';
};

onMounted(() => {
    checkLoginStatus();
    fetchCartItems();
});
</script>

<style scoped>
/* Modal Styles from User */
.modal {
    width: fit-content;
    height: fit-content;
    background: #FFFFFF;
    box-shadow: 0px 187px 75px rgba(0, 0, 0, 0.01), 0px 105px 63px rgba(0, 0, 0, 0.05), 0px 47px 47px rgba(0, 0, 0, 0.09), 0px 12px 26px rgba(0, 0, 0, 0.1), 0px 0px 0px rgba(0, 0, 0, 0.1);
    border-radius: 26px;
    max-width: 450px;
}

.payment-form { display: flex; flex-direction: column; gap: 20px; padding: 20px; }

.payment--options { width: calc(100% - 40px); display: grid; grid-template-columns: 33% 34% 33%; gap: 20px; padding: 10px; }
.payment--options button { height: 55px; background: #F2F2F2; border-radius: 11px; padding: 0; border: 0; outline: none; cursor: pointer; color: black;}
.payment--options button svg { height: 18px; }
.payment--options button:last-child svg { height: 22px; }

.separator { width: calc(100% - 20px); display: grid; grid-template-columns: 1fr 2fr 1fr; gap: 10px; color: #8B8E98; margin: 0 10px; }
.separator > p { word-break: keep-all; display: block; text-align: center; font-weight: 600; font-size: 11px; margin: auto; }
.separator .line { display: inline-block; width: 100%; height: 1px; border: 0; background-color: #e8e8e8; margin: auto; }

.credit-card-info--form { display: flex; flex-direction: column; gap: 15px; }
.input_container { width: 100%; height: fit-content; display: flex; flex-direction: column; gap: 5px; }
.split { display: grid; grid-template-columns: 4fr 2fr; gap: 15px; }
.split input { width: 100%; }
.input_label { font-size: 10px; color: #8B8E98; font-weight: 600; text-align: left;}
.input_field { width: auto; height: 40px; padding: 0 0 0 16px; border-radius: 9px; outline: none; background-color: #F2F2F2; border: 1px solid transparent; transition: all 0.3s cubic-bezier(0.15, 0.83, 0.66, 1); color: black;}
.input_field:focus { border: 1px solid transparent; box-shadow: 0px 0px 0px 2px #242424; background-color: transparent; }

.purchase--btn { height: 55px; background: #F2F2F2; border-radius: 11px; border: 0; outline: none; color: #ffffff; font-size: 13px; font-weight: 700; background: linear-gradient(180deg, #363636 0%, #1B1B1B 50%, #000000 100%); box-shadow: 0px 0px 0px 0px #FFFFFF, 0px 0px 0px 0px #000000; transition: all 0.3s cubic-bezier(0.15, 0.83, 0.66, 1); cursor: pointer; }
.purchase--btn:hover { box-shadow: 0px 0px 0px 2px #FFFFFF, 0px 0px 0px 4px #0000003a; }

.input_field::-webkit-outer-spin-button, .input_field::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
.input_field[type=number] { -moz-appearance: textfield; }
</style>
