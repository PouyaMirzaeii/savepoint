import '@fontsource-variable/inter';
import '@fontsource-variable/space-grotesk';
import '@fontsource-variable/vazirmatn';

import Alpine from 'alpinejs';
import {
    createIcons,
    ArrowUp,
    Bookmark,
    Camera,
    Check,
    ChevronDown,
    CodeXml,
    Gamepad2,
    Languages,
    LayoutDashboard,
    LogOut,
    Menu,
    MessageCircle,
    Moon,
    Newspaper,
    Search,
    Send,
    Settings,
    Sun,
    User,
    X,
} from 'lucide';

window.Alpine = Alpine;

/* ---------------------------------------------------------------------------
 * Lucide icons: any <i data-lucide="name"> is replaced by an inline SVG.
 * To use a new icon, import it above (PascalCase) and add it to `icons`.
 * ------------------------------------------------------------------------ */
const icons = {
    ArrowUp, Bookmark, Camera, Check, ChevronDown, CodeXml, Gamepad2, Languages,
    LayoutDashboard, LogOut, Menu, MessageCircle, Moon, Newspaper, Search, Send,
    Settings, Sun, User, X,
};

const renderIcons = () => createIcons({ icons });

/* ---------------------------------------------------------------------------
 * Theme store: dark by default, preference kept in localStorage.
 * The <head> inline script applies the saved class before first paint.
 * ------------------------------------------------------------------------ */
const THEME_KEY = 'savepoint-theme';

Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),

    toggle() {
        this.set(!this.dark);
    },

    set(dark) {
        const root = document.documentElement;
        root.classList.add('theme-transition');
        root.classList.toggle('dark', dark);
        this.dark = dark;

        try {
            localStorage.setItem(THEME_KEY, dark ? 'dark' : 'light');
        } catch (e) {
            /* storage unavailable (private mode): theme still applies this visit */
        }

        window.setTimeout(() => root.classList.remove('theme-transition'), 400);
    },
});

/* ---------------------------------------------------------------------------
 * Toast notifications.
 *   Server:  return back()->with('toast', ['type' => 'success', 'message' => '...']);
 *   Client:  window.toast('Saved', 'success');   // types: success | error | info
 * ------------------------------------------------------------------------ */
Alpine.data('toastHost', (initial = null) => ({
    items: [],
    seq: 0,

    init() {
        if (initial && initial.message) {
            this.add(initial);
        }
    },

    add({ type = 'info', message = '', timeout = 4500 }) {
        const id = ++this.seq;
        this.items.push({ id, type, message });
        window.setTimeout(() => this.remove(id), timeout);
    },

    remove(id) {
        this.items = this.items.filter((item) => item.id !== id);
    },
}));

window.toast = (message, type = 'success') => {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
};

Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderIcons);
} else {
    renderIcons();
}
