<script lang="ts" setup>
import { onMounted } from 'vue';
import useDayJs from '@/composables/useDayJs';

onMounted(() => {
    const timezone = useDayJs.tz.guess() ?? 'Europe/London';
    useDayJs.tz.setDefault(timezone);
});
</script>

<template>
    <main class="h-full w-full">
        <slot />
    </main>
</template>

<style>
#app {
    @apply h-full w-full;
}
</style>
