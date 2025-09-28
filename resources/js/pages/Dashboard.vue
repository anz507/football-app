<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Train',
        href: dashboard().url,
    },
];
</script>

<template>
    <Head title="Train" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border shadow">
                    <div class="flex items-center">
                        <div class="w-2/3 flex flex-col justify-between p-4 gap-4">
                            <h3 class="text-xl font-bold">
                                Technical Drills
                            </h3>
                            <p class="text-sm">
                                Develop your skills with specific drills
                            </p>
                            <div class="border rounded px-6 py-2 w-2/3 text-center text-xs">
                                10 - 30 min
                            </div>
                        </div>
                        <div class="w-1/3 h-full">
                            <div class="bg-cover bg-no-repeat bg-center bg-[url('https://images.unsplash.com/photo-1701721714750-76ab564a858e?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')] h-[200px]"></div>
                        </div>
                    </div>
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border shadow">
                    <div class="flex items-center">
                        <div class="w-2/3 flex flex-col justify-between p-4 gap-4">
                            <h3 class="text-xl font-bold">
                                Fitness Exercises
                            </h3>
                            <p class="text-sm">
                                Improve your fitness with single exercise
                            </p>
                            <div class="border rounded px-6 py-2 w-2/3 text-center text-xs">
                                5 - 15 min
                            </div>
                        </div>
                        <div class="w-1/3 h-full">
                            <div class="bg-cover bg-no-repeat bg-center bg-[url('https://images.unsplash.com/photo-1605720789771-a7fb8ab19d04?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')] h-[200px]"></div>
                        </div>
                    </div>
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border shadow">
                    <div class="flex items-center">
                        <div class="w-2/3 flex flex-col justify-between p-4 gap-4">
                            <h3 class="text-xl font-bold">
                                Super Dribbling
                            </h3>
                            <p class="text-sm">
                                Feints of top footballers, freestyle tricks, etc
                            </p>
                            <div class="border rounded px-6 py-2 w-2/3 text-center text-xs">
                                15 - 30 min
                            </div>
                        </div>
                        <div class="w-1/3 h-full">
                            <div class="bg-cover bg-no-repeat bg-center bg-[url('https://images.unsplash.com/photo-1638127277360-4508050a933a?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')] h-[200px]"></div>
                        </div>
                    </div>
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border shadow">
                    <div class="flex items-center">
                        <div class="w-2/3 flex flex-col justify-between p-4 gap-4">
                            <h3 class="text-xl font-bold">
                                Training Plans
                            </h3>
                            <p class="text-sm">
                                Develop your skills with specific drills
                            </p>
                            <div class="border rounded px-6 py-2 w-2/3 text-center text-xs">
                                10 - 30 min
                            </div>
                        </div>
                        <div class="w-1/3 h-full">
                            <div class="bg-cover bg-no-repeat bg-center bg-[url('https://images.unsplash.com/photo-1618073193718-23a66109f4e6?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')] h-[200px]"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
