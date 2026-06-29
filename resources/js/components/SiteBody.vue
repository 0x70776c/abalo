<template>
    <main class="site-body">

        <div v-if="!store.showImpressum">
            <h2>Willkommen auf der neuen Einstiegsseite</h2>



            <hr style="margin: 30px 0;">

            <div class="cart-section">
                <h3>Ihr Warenkorb</h3>
                <ul id="cart-list">
                </ul>
            </div>

            <div class="search-wrapper">
                <article-search></article-search>
            </div>
        </div>

        <div v-else>
            <site-impressum></site-impressum>
        </div>

    </main>
</template>

<script setup>
import { store } from '../store.js';
import SiteImpressum from './SiteImpressum.vue';

</script>

<style scoped>
.site-body {
    flex: 1;
    padding: 20px;
    max-width: 900px;
    margin: 0 auto;
    width: 100%;
}
.search-wrapper {
    margin-top: 20px;
    margin-bottom: 20px;
}
.cart-section {
    background-color: #f8f9fa;
    padding: 15px;
    border: 1px solid #dee2e6;
    border-radius: 5px;
}
#cart-list {
    list-style-type: none;
    padding-left: 0;
}
</style>
