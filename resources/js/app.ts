import { createInertiaApp } from '@inertiajs/vue3';
import { configureEcho } from '@laravel/echo-vue';
import { createSSRApp, DefineComponent, h } from 'vue';

import Layout from '@/layouts/default.vue';
import EmbedLayout from '@/layouts/embed.vue';

import '../css/app.css';

configureEcho({
    broadcaster: 'reverb',
});

void createInertiaApp({
    progress: {
        color: '#4B5563',
    },
    title: (title) => {
        return title
            ? `${title} - Senshudo`
            : 'Senshudo - Video Game News, Game Reviews, Game Rankings';
    },
    layout: (name) => {
        switch (true) {
            case name.startsWith('embed/'):
                return EmbedLayout;
            default:
                return Layout;
        }
    },
    resolve: (name) => {
        const pages = import.meta.glob<DefineComponent>('./pages/**/*.vue');
        return pages[`./pages/${name}.vue`]();
    },
    setup({ el, App, props, plugin }) {
        return createSSRApp({ render: () => h(App, props) })
            .use(plugin)
            .directive('focus', {
                mounted: (el: HTMLElement, shouldFocus) => {
                    if (shouldFocus.value !== false) {
                        el.focus();
                    }
                },
            })
            .mount(el);
    },
});
