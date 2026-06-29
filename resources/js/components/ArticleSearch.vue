<template>
    <div class="article-search main-container">
        <Toast />

        <form class="form" style="margin-bottom: 2rem;" @submit.prevent="submitNormalSearch">
            <div class="form__group">
                <input
                    class="form__input"
                    v-model="searchQuery"
                    @input="handleSearch"
                    type="text"
                    name="search"
                    placeholder="Suchen Sie in unseren Artikeln..."
                    autocomplete="off"
                >
            </div>
        </form>

        <div v-if="results.length > 0" class="article-grid">
            <div v-for="article in results" :key="article.id" class="card">
                <div class="card__header" style="text-align: center; border-bottom: none;">
                    <span style="font-size: 1.1rem;">{{ article.ab_name || article.name }}</span>
                </div>
                
                <div style="height: 150px; display: flex; justify-content: center; align-items: center; overflow: hidden; margin-bottom: 1rem;">
                    <img :src="'/images/articles/' + article.id + '.jpg'" alt="Artikelbild" style="max-height: 100%; object-fit: contain;" @error="handleImageError">
                    <img :src="'/images/articles/' + article.id + '.png'" alt="Artikelbild" style="max-height: 100%; object-fit: contain;" @error="handleImageError">
                </div>

                <div class="card__body" style="text-align: center;">
                    <span style="font-size: 1.25rem; font-weight: bold; color: var(--primary-color);" v-if="article.ab_price">{{ (article.ab_price / 100).toFixed(2).replace('.', ',') }} €</span>
                </div>

                <div class="card__footer" style="flex-direction: column;">
                    <button @click="addToCart(article.id)" class="btn btn--primary" style="width: 100%;">
                        In den Warenkorb
                    </button>
                    
                    <button v-if="currentUser === article.creator_name" @click="promoteArticle(article.id)" class="btn btn--secondary" style="width: 100%; margin-top: 0.5rem; background: var(--secondary-color); color: white;">
                         Als Angebot anbieten
                    </button>
                </div>
            </div>
        </div>

        <div v-if="results.length > 0" style="display: flex; justify-content: center; align-items: center; gap: 1rem; margin-top: 2rem;">
            <button
                @click="prevPage"
                :disabled="currentPage === 1"
                class="btn btn--primary"
                :style="currentPage === 1 ? 'opacity: 0.5; cursor: not-allowed;' : ''">
                &laquo; Zurück
            </button>

            <span style="font-weight: bold;">Seite {{ currentPage }} von {{ Math.ceil(totalResults / 5) || 1 }}</span>

            <button
                @click="nextPage"
                :disabled="(currentPage * 5) >= totalResults"
                class="btn btn--primary"
                :style="(currentPage * 5) >= totalResults ? 'opacity: 0.5; cursor: not-allowed;' : ''">
                Weiter &raquo;
            </button>
        </div>

        <div v-else-if="!isSearching" style="text-align: center; padding: 2rem; background: var(--glass-bg); border-radius: var(--border-radius);">
            Keine Artikel gefunden.
        </div>

        <div v-if="isSearching" style="text-align: center; padding: 2rem; color: var(--secondary-color);">
            Suche läuft...
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';

const toast = useToast();
const searchQuery = ref('');
const results = ref([]);
const isSearching = ref(false);
let timeout = null;

const currentPage = ref(1);
const totalResults = ref(0);
const currentUser = ref('');

const checkLoginStatus = async () => {
    try {
        const response = await fetch('/isloggedin');
        const userData = await response.json();
        if (userData && userData.user) {
            currentUser.value = userData.user;
        }
    } catch (error) {
        console.error("Konnte User-Status nicht prüfen");
    }
};

const fetchArticles = async (page = 1) => {
    isSearching.value = true;
    try {
        const response = await fetch(`/api/articles?search=${encodeURIComponent(searchQuery.value)}&page=${page}`);
        const data = await response.json();

        results.value = (data.data || []).map(article => ({ ...article, isSpecialOffer: false }));

        totalResults.value = data.total || 0;
        currentPage.value = page;
    } catch (error) {
        console.error("Fehler beim Laden:", error);
    } finally {
        isSearching.value = false;
    }
};


const promoteArticle = async (articleId) => {
    try {
        await axios.post(`/api/articles/${articleId}/promote`);
        toast.add({ severity: 'success', summary: 'Erfolg', detail: 'Angebot wurde versendet!', life: 3000 });
    } catch (error) {
        console.error("Fehler beim Bewerben des Artikels", error);
        toast.add({ severity: 'error', summary: 'Fehler', detail: 'Konnte Angebot nicht senden.', life: 3000 });
    }
};

onMounted(() => {
    checkLoginStatus();
    fetchArticles(1);

    if (window.Echo) {
        window.Echo.channel('angebote')
            .listen('ArticlePromoted', (e) => {
                const matchedArticle = results.value.find(art => art.id === e.articleId);
                const isNotSeller = (currentUser.value !== e.sellerName);

                if (matchedArticle && isNotSeller) {
                    toast.add({
                        severity: 'info',
                        summary: 'Angebot!',
                        detail: `Der Artikel ${e.articleName} wird nun günstiger angeboten! Greifen Sie schnell zu.`,
                        life: 8000
                    });
                    matchedArticle.isSpecialOffer = true;
                }
            });
    }
});

const handleSearch = () => {
    if (searchQuery.value.trim() === '') {
        fetchArticles(1);
        return;
    }
    if (searchQuery.value.length < 3) return;

    clearTimeout(timeout);
    timeout = setTimeout(() => {
        fetchArticles(1);
    }, 300);
};

const nextPage = () => {
    if ((currentPage.value * 5) < totalResults.value) fetchArticles(currentPage.value + 1);
};

const prevPage = () => {
    if (currentPage.value > 1) fetchArticles(currentPage.value - 1);
};

const submitNormalSearch = () => {
    handleSearch();
};

const addToCart = (id) => {
    if(window.addToCart) window.addToCart(id);
    toast.add({ severity: 'success', summary: 'Warenkorb', detail: 'Artikel wurde hinzugefügt!', life: 3000 });
};

const handleImageError = (e) => {
    e.target.style.display = 'none';
};
</script>

<style scoped>
.article-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
}
</style>
