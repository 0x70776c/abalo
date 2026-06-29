<template>
    <footer class="site-footer">
        <p>&copy; 2026 Abalo Marketplace. Alle Rechte vorbehalten.</p>

        <p>
            <a href="#" @click.prevent="store.showImpressum = !store.showImpressum" class="impressum-link">
                {{ store.showImpressum ? 'Zurück zur Startseite' : 'Impressum' }}
            </a>
        </p>
    </footer>
</template>

<script setup>
import { store } from '../store.js';
</script>

<style scoped>
.site-footer {
    background-color: #343a40;
    color: white;
    padding: 15px;
    text-align: center;
    margin-top: 20px;
}
.impressum-link {
    color: #17a2b8;
    text-decoration: none;
}
.impressum-link:hover {
    text-decoration: underline;
}
</style>
