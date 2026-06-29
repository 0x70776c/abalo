<template>
    <Toast />
    <nav class="site-nav">
        <div class="site-nav__container">
            <div class="site-nav__brand">
                <a href="/" class="site-nav__logo" style="font-family: 'Varela Round', 'Nunito', sans-serif; text-transform: lowercase; font-size: 2.5rem; letter-spacing: -1px; font-weight: 700;">abalo</a>
            </div>
            <ul class="site-nav__menu" :class="{ 'site-nav__menu--open': isMobileMenuOpen }">
                <li v-for="item in menuItems" :key="item.name" class="site-nav__item">
                    <a v-if="item.url" :href="item.url" class="site-nav__link">
                        {{ item.name }}
                    </a>
                    <span v-else class="site-nav__link">
                        {{ item.name }}
                    </span>
                    <ul v-if="item.sub" class="site-nav__sub-menu" style="display: none;">
                        <li v-for="subItem in item.sub" :key="subItem">
                            {{ subItem }}
                        </li>
                    </ul>
                </li>
                
                <!-- Auth Buttons -->
                <li class="site-nav__item" v-if="!isLoggedIn">
                    <a href="/login" class="site-nav__link">Login</a>
                </li>
                <li class="site-nav__item" v-else>
                    <form action="/logout" method="POST" style="display:inline;">
                        <input type="hidden" name="_token" :value="csrfToken">
                        <button type="submit" class="site-nav__link" style="background:none; border:none; padding:0; font:inherit; cursor:pointer; color:var(--text-color);">Logout</button>
                    </form>
                </li>

                <!-- Theme Toggle -->
                <li class="site-nav__item" style="display: flex; align-items: center; margin-left: 1rem;">
                    <button @click="toggleTheme" class="btn" style="background: var(--glass-bg); border: 1px solid var(--glass-border); padding: 0.5rem; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <Sun v-if="isDark" style="color: var(--text-color);" :size="20" />
                        <Moon v-else style="color: var(--text-color);" :size="20" />
                    </button>
                </li>
                <!-- Mobile Menu Button -->
                <li class="site-nav__item site-nav__mobile-toggle">
                    <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="btn" style="background: var(--glass-bg); border: 1px solid var(--glass-border); padding: 0.5rem; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <Menu style="color: var(--text-color);" :size="20" />
                    </button>
                </li>
            </ul>
        </div>
    </nav>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useToast } from 'primevue/usetoast';
import Toast from 'primevue/toast';
import { Sun, Moon, Menu } from '@lucide/vue';

const isDark = ref(false);
const isMobileMenuOpen = ref(false);

const toggleTheme = () => {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
    }
};

const menuItems = ref([
    { name: "Home", url: "/" },
    { name: "Artikel", url: "/articles" },
    { name: "Verkaufen", url: "/newarticle" },
]);

const isLoggedIn = ref(false);
const csrfToken = ref('');
const toast = useToast();

onMounted(async () => {
    csrfToken.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    // Initialize theme
    if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDark.value = true;
        document.documentElement.classList.add('dark');
    }
    
    try {
        const response = await fetch('/isloggedin');
        const userData = await response.json();

        if (userData && userData.auth === "true" && userData.user) {
            isLoggedIn.value = true;
            
            if (userData.user === 'admin') {
                menuItems.value.push({ name: "Dashboard", url: "/dashboard" });
            }
            
            if (window.Echo) {
                window.Echo.channel(`seller.${userData.user}`)
                    .listen('ArticleSold', (e) => {
                        toast.add({
                            severity: 'success',
                            summary: 'Artikel verkauft!',
                            detail: `Großartig! Ihr Artikel ${e.articleName} wurde erfolgreich verkauft!`,
                            life: 8000
                        });
                    });
            }
        }
    } catch (error) {
        console.error("Konnte Login-Status nicht prüfen.", error);
    }
});
</script>
