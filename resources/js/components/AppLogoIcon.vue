<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { TrafficCone } from 'lucide-vue-next';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    className?: HTMLAttributes['class'];
}

defineProps<Props>();
</script>

<template>
    <TrafficCone class="text-black"></TrafficCone>
</template>
