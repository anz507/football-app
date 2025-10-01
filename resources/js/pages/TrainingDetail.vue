<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { training_categories_index, training_categories_show, training_show } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage, Link } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';
import { Clock9 } from 'lucide-vue-next';


const page = usePage();
const training = page.props.training;

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Train',
        href: training_categories_index().url,
    },
    {
        title: training.training_category.name,
        href: training_categories_show(training.training_category.id).url,
    },
    {
        title: training.name,
        href: training_show(training.id).url,
    },
]; 
</script>

<template>
    <Head :title="training.name" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl py-4 px-8">
            <div>
                <h1 class="text-lg font-bold mb-4">{{ training.name }}</h1>
                <p class="my-4">{{ training.description }}</p>
                <p class="my-4" v-html="training.step_by_steps"></p>
                <div class="mb-4 flex items-center gap-4">
                    <span class="font-bold">Duration</span><span class="my-4 rounded border py-2 px-6">{{ training.duration }}</span>
                </div>
                <div class="relative h-0 overflow-hidden max-w-full w-full" style="padding-bottom: 56.25%">
                    <iframe class="absolute top-0 left-0 w-full h-full" width="560" height="315" :src="`https://www.youtube.com/embed/${training.youtube_id}?si=4YhMBt2r5TsDYmUY&amp;start=1`" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <button class="rounded shadow text-white bg-amber-600 py-2 px-4 w-full mt-6 flex items-center justify-center gap-4">
                    <Clock9 />
                    Schedule Training
                </button>
            </div>
        </div>
    </AppLayout>
</template>
