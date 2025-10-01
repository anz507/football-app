<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { training_categories_index, training_categories_show, training_show } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage, Link } from '@inertiajs/vue3';

const page = usePage();
const training_category = page.props.trainingCategory;
const trainings = page.props.trainings;

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Train',
        href: training_categories_index().url,
    },
    {
        title: training_category.name,
        href: training_categories_show(training_category.id).url,
    },
];

</script>

<template>
    <Head title="Train" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="relative">
                <div class="bg-cover bg-no-repeat bg-center h-[230px] rounded-lg" :style="`background-image: url('${training_category.img}')`"></div>
                <div class="text-shadow-lg text-shadow-gray-50/50 font-bold absolute top-10 left-0 w-full p-6 text-black">
                    <h1 class="text-2xl">{{ training_category.name }}</h1>
                    <p>{{ training_category.description }}</p>
                </div>
            </div>
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <template v-for="training in trainings">
                    <Link :href="training_show(training.id)">
                        <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border shadow">
                            <div class="flex items-center">
                                <div class="w-2/3 flex flex-col justify-between p-4 gap-4">
                                    <h3 class="text-xl font-bold">
                                        {{ training.name }}
                                    </h3>
                                    <p class="text-sm">
                                        {{ training.description }}
                                    </p>
                                    <div class="border rounded px-6 py-2 w-2/3 text-center text-xs">
                                        {{ training.duration }}                                    
                                    </div>
                                </div>
                                <div class="w-1/3 h-full">
                                    <div :class="`bg-cover bg-no-repeat bg-center h-[230px]`" :style="`background-image: url('${training.img}')`"></div>
                                </div>
                            </div>
                        </div>
                    </Link>
                </template>
            </div>
        </div>
    </AppLayout>
</template>
