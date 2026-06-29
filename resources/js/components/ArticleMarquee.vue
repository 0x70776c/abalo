<template>
    <div class="marquee-container" v-if="articles.length > 0">
        <div class="marquee-track">
            <!-- Render the list twice to create a seamless infinite loop -->
            <div class="marquee-items">
                <div v-for="article in articles" :key="article.id" class="card marquee-card">
                    <div class="marquee-card__img-wrapper">
                        <img :src="'/images/articles/' + article.id + '.jpg'" alt="Artikelbild" @error="handleImageError">
                        <img :src="'/images/articles/' + article.id + '.png'" alt="Artikelbild" @error="handleImageError" style="display:none;">
                    </div>
                    <div class="card__body" style="padding: 1rem; text-align: center;">
                        <div style="font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">{{ article.ab_name || article.name }}</div>
                        <div style="color: var(--primary-color); font-weight: bold;">{{ (article.ab_price / 100).toFixed(2).replace('.', ',') }} €</div>
                    </div>
                </div>
            </div>
            <div class="marquee-items">
                <div v-for="article in articles" :key="'dup-'+article.id" class="card marquee-card">
                    <div class="marquee-card__img-wrapper">
                        <img :src="'/images/articles/' + article.id + '.jpg'" alt="Artikelbild" @error="handleImageError">
                        <img :src="'/images/articles/' + article.id + '.png'" alt="Artikelbild" @error="handleImageError" style="display:none;">
                    </div>
                    <div class="card__body" style="padding: 1rem; text-align: center;">
                        <div style="font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">{{ article.ab_name || article.name }}</div>
                        <div style="color: var(--primary-color); font-weight: bold;">{{ (article.ab_price / 100).toFixed(2).replace('.', ',') }} €</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const articles = ref([]);

const fetchArticles = async () => {
    try {
        const response = await fetch('/api/articles?limit=10');
        const data = await response.json();
        if (data.data) {
            articles.value = data.data;
        } else {
            articles.value = data;
        }
    } catch (error) {
        console.error("Fehler beim Laden der Artikel für Marquee", error);
    }
};

const handleImageError = (e) => {
    e.target.style.display = 'none';
    if(e.target.nextElementSibling) {
        e.target.nextElementSibling.style.display = 'block';
    }
};

onMounted(() => {
    fetchArticles();
});
</script>

<style scoped>
.marquee-container {
    width: 100%;
    overflow: hidden;
    padding: 2rem 0;
    position: relative;
    background: transparent;
}

.marquee-container::before,
.marquee-container::after {
    content: "";
    position: absolute;
    top: 0;
    width: 150px;
    height: 100%;
    z-index: 2;
}

.marquee-container::before {
    left: 0;
    background: linear-gradient(to right, var(--bg-color), transparent);
}

.marquee-container::after {
    right: 0;
    background: linear-gradient(to left, var(--bg-color), transparent);
}

.marquee-track {
    display: flex;
    width: max-content;
    animation: scroll 40s linear infinite;
}

.marquee-track:hover {
    animation-play-state: paused;
}

.marquee-items {
    display: flex;
    gap: 2rem;
    padding-right: 2rem;
}

.marquee-card {
    width: 250px;
    flex-shrink: 0;
    margin: 0;
    transition: transform 0.3s ease;
}

.marquee-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.marquee-card__img-wrapper {
    height: 150px; 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    overflow: hidden;
    padding: 1rem;
    background: white;
    border-top-left-radius: var(--border-radius);
    border-top-right-radius: var(--border-radius);
}

.marquee-card__img-wrapper img {
    max-height: 100%;
    object-fit: contain;
}

@keyframes scroll {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}
</style>
