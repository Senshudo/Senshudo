import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { configureEcho } from '@laravel/echo-vue';
import { createSSRApp, DefineComponent, h } from 'vue';
import { renderToString } from '@vue/server-renderer';
import Layout from '@/layouts/default.vue';
import EmbedLayout from '@/layouts/embed.vue';

configureEcho({
    broadcaster: 'null',
});

createServer(
    (page) =>
        createInertiaApp({
            page,
            render: renderToString,
            title: (title) => {
                return title
                    ? `${title} - Senshudo`
                    : 'Senshudo - Video Game News, Game Reviews, Game Rankings';
            },
            resolve: (name) => {
                const pages = import.meta.glob<DefineComponent>(
                    './pages/**/*.vue',
                );
                return pages[`./pages/${name}.vue`]();
            },
            layout: (name) => {
                switch (true) {
                    case name.startsWith('embed/'):
                        return EmbedLayout;
                    default:
                        return Layout;
                }
            },
            setup({ App, props, plugin }) {
                return createSSRApp({
                    render: () => h(App, props),
                }).use(plugin);
            },
        }),
    { cluster: true, port: 13716 },
);
