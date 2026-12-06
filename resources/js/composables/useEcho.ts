import { configureEcho, echo, echoIsConfigured } from '@laravel/echo-vue';
import Pusher from 'pusher-js';
import { usePage } from '@inertiajs/vue3';

export default () => {
    if (typeof window === 'undefined') {
        return null;
    }

    if (!import.meta.env.VITE_REVERB_APP_KEY) {
        return null;
    }

    if (['local', 'staging'].includes(usePage().props.env)) {
        Pusher.logToConsole = true;
    }

    if (!echoIsConfigured()) {
        configureEcho({
            broadcaster: 'reverb',
        });
    }

    return echo();
};
