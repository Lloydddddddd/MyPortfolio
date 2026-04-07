import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Define a global Alpine store for theme
Alpine.store('theme', {
    dark: localStorage.theme === 'dark',

    toggle() {
        this.dark = !this.dark;
        localStorage.theme = this.dark ? 'dark' : 'light';
        document.documentElement.classList.toggle('dark', this.dark);
    }
});

// Ensure correct theme is applied on page load
if (localStorage.theme === 'dark') {
    document.documentElement.classList.add('dark');
} else {
    document.documentElement.classList.remove('dark');
}

Alpine.start();