<script setup lang="ts">
import { trainings_list } from '@/routes';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Train',
        href: trainings_list().url,
    },
];

const page = usePage();
const trainings = page.props.trainings;

</script>

<template>
    <Head title="Train" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <template v-for="training in trainings">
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
                                <div class="bg-cover bg-no-repeat bg-center bg-[url('https://images.unsplash.com/photo-1701721714750-76ab564a858e?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')] h-[200px]"></div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </AppLayout>
</template>
