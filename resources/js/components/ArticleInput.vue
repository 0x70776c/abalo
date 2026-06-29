<template>
    <div class="main-container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <div class="card__header">
                <h3>Artikel neu anlegen</h3>
            </div>

            <div class="card__body">
                <form class="form" @submit.prevent="submitArticle">

                    <div class="form__group">
                        <label class="form__label">Name des Artikels</label>
                        <input
                            class="form__input"
                            v-model="form.name"
                            type="text"
                            placeholder="Z.B. Schreibtischstuhl"
                            required
                        >
                    </div>

                    <div class="form__group">
                        <label class="form__label">Preis (€)</label>
                        <input
                            class="form__input"
                            v-model="form.price"
                            type="number"
                            step="0.01"
                            placeholder="z.B. 10.50"
                            required
                        >
                    </div>

                    <div class="form__group">
                        <label class="form__label">Beschreibung</label>
                        <textarea
                            class="form__textarea"
                            v-model="form.description"
                            placeholder="Beschreibe den Artikel...">
                        </textarea>
                    </div>

                    <button
                        class="btn btn--primary"
                        style="width: 100%; margin-top: 1rem;"
                        :style="{ opacity: isSending ? '0.7' : '1' }"
                        type="submit"
                        :disabled="isSending"
                    >
                        {{ isSending ? 'Wird gespeichert...' : 'Speichern' }}
                    </button>
                </form>

                <div
                    v-if="message"
                    style="margin-top: 1.5rem; padding: 1rem; border-radius: var(--border-radius); text-align: center; font-weight: bold;"
                    :style="{ 
                        backgroundColor: status === 'success' ? 'rgba(40, 167, 69, 0.1)' : 'rgba(220, 53, 69, 0.1)',
                        color: status === 'success' ? '#28a745' : '#dc3545',
                        border: status === 'success' ? '1px solid #28a745' : '1px solid #dc3545'
                    }"
                >
                    {{ message }}
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';

const form = reactive({ name: '', price: '', description: '' });
const isSending = ref(false);
const message = ref('');
const status = ref('');

const submitArticle = async () => {
    isSending.value = true;
    message.value = '';

    try {
        const response = await fetch('/api/articles', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                name: form.name,
                price: parseFloat(form.price),
                description: form.description
            })
        });

        const data = await response.json();

        if (response.ok) {
            message.value = 'Erfolgreich gespeichert!';
            status.value = 'success';
            form.name = ''; form.price = ''; form.description = '';
        } else {
            message.value = data.error || 'Fehler beim Speichern.';
            status.value = 'error';
        }
    } catch (e) {
        message.value = 'Netzwerkfehler: Konnte Server nicht erreichen.';
        status.value = 'error';
    } finally {
        isSending.value = false;
    }
};
</script>

<style scoped>
/* Local styles removed in favor of global BEM classes */
</style>
