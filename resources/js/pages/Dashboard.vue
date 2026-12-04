<script setup lang="ts">
import {Head, router, usePage} from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import {dashboard} from '@/routes';
import {onBeforeUnmount, ref} from 'vue'
import {configureEcho, useEcho} from '@laravel/echo-vue'

configureEcho({
    broadcaster: 'reverb',
})

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
const page = usePage()

const messages = ref([])
const maxMessages = 100
let channel

useEcho('dashboard', 'MessageReceived', (event) => {
    console.log('received', event)
})

onBeforeUnmount(() => {
})

function runAction() {
    router.post('/dashboard/run-action')
}
</script>

<template>
    <Head title="Dashboard"/>

    <p v-if="page.props.flash?.success">
        {{ page.props.flash.success }}
    </p>

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <PlaceholderPattern/>
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <PlaceholderPattern/>
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <PlaceholderPattern/>
            </div>
        </div>
        <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border">

            <button type="button" @click="runAction" class="
                border-2 p-3 px-6 m-3 rounded
                border-r-gray-500 border-b-gray-500
                 hover:bg-gray-100 hover:cursor-pointer
                 active:border-gray-600 active:border-r-gray-200 active:border-b-gray-200 active:cursor-none">
                Run action
            </button>
        </div>
    </div>
</template>
