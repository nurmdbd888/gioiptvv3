<button type="button"
    x-data="{ dark: document.documentElement.dataset.theme !== 'light' }"
    x-on:click="dark = !dark; document.documentElement.dataset.theme = dark ? 'dark' : 'light'; localStorage.setItem('gio-theme', dark ? 'dark' : 'light')"
    class="theme-toggle"
    :aria-label="dark ? 'Switch to light mode' : 'Switch to night mode'"
    :title="dark ? 'Switch to light mode' : 'Switch to night mode'">
    <span class="theme-toggle-track"><span class="theme-toggle-thumb"><span x-text="dark ? 'N' : 'L'"></span></span></span>
    <span class="hidden sm:inline" x-text="dark ? 'Night' : 'Light'"></span>
</button>
