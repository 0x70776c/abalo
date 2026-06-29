<template>
    <div v-if="isVisible" class="maintenance-banner maintenance-banner--active">
        <div class="maintenance-banner__content">
            In Kürze verbessern wir Abalo für Sie!<br>
            Nach einer kurzen Pause sind wir wieder für Sie da! Versprochen.
        </div>
        <button @click="isVisible = false" class="maintenance-banner__close">X</button>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const isVisible = ref(false);

onMounted(() => {
    if (window.Echo) {
        window.Echo.channel('maintenance')
            .listen('.MaintenanceEvent', (e) => {
                isVisible.value = true;
            });
    } else {
        console.error("Laravel Echo ist nicht geladen!");
    }
});
</script>

<style scoped lang="scss">
.maintenance-banner {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background-color: #ff9800;
    color: white;
    z-index: 9999;
    padding: 15px 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    display: flex;
    justify-content: center;
    align-items: center;

    &__content {
        font-weight: bold;
        text-align: center;
        font-size: 16px;
        line-height: 1.5;
        flex-grow: 1;
    }

    &__close {
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        padding: 0 15px;

        &:hover {
            color: #333;
        }
    }
}
</style>
