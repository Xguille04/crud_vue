import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy'; // O la ruta que use tu versión de Ziggy

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            // 💡 Aquí registramos la función global $t para toda la app
            .mixin({
                methods: {
                    $t(key) {
                        // Protegemos la lectura por si 'translations' llega vacío un instante
                        return this.$page.props.translations ? (this.$page.props.translations[key] || key) : key;
                    }
                }
            })
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
