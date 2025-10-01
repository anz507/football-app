<script setup lang="ts">
import { training_categories_index, training_categories_show } from '@/routes';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage, Link } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Train',
        href: training_categories_index().url,
    },
];

const page = usePage();
const training_categories = page.props.trainingCategories;

</script>

<template>
    <Head title="Train" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <template v-for="training_category in training_categories">
                    <Link :href="training_categories_show(training_category.id)">
                        <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border shadow">
                            <div class="flex items-center">
                                <div class="w-2/3 flex flex-col justify-between p-4 gap-4 min-h-32">
                                    <h3 class="text-xl font-bold">
                                        {{ training_category.name }}
                                    </h3>
                                    <p class="text-sm text-ellipsis">
                                        {{ training_category.description }}
                                    </p>
                                    <div class="border rounded px-6 py-2 w-2/3 text-center text-xs">
                                        {{ training_category.duration }}                                    
                                    </div>
                                </div>
                                <div class="w-1/3 h-full">
                                    <div :class="`bg-cover bg-no-repeat bg-center h-[200px]`" :style="`background-image: url('${training_category.img}')`"></div>
                                </div>
                            </div>
                        </div>
                    </Link>
                </template>
            </div>
        </div>
    </AppLayout>
</template>
