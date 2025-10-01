<script setup lang="ts">
import { training_categories_index, login, register } from '@/routes';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 dark:text-[#f7f7c6] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
        <div class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0">
            <main class="relative flex w-full max-w-[335px] flex-col overflow-hidden rounded-lg lg:max-w-4xl gap-6 before:absolute before:w-full before:h-full before:bg-cover before:bg-no-repeat before:bg-center before:bg-[url('https://images.unsplash.com/photo-1618073193718-23a66109f4e6?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')] h-[100vh]">
                <div class="p-10 z-10">
                    <h1 class="text-5xl">Welcome</h1>
                    <p class="">Start Your Daily Football Trainings</p>
                </div>

                <nav class="flex items-center justify-around gap-4 z-10 bg-white/20">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="training_categories_index()"
                        class="inline-block rounded-sm border border-transparent px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
                    >
                        To the app
                    </Link>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="inline-block rounded-sm border border-transparent px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#19140035] dark:text-[#EDEDEC]"
                        >
                            Log in
                        </Link>
                        <Link
                            :href="register()"
                            class="inline-block rounded-sm border border-transparent px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
                        >
                            Register
                        </Link>
                    </template>
                </nav>
            </main>
        </div>
        <div class="hidden h-14.5 lg:block"></div>
    </div>
</template>
