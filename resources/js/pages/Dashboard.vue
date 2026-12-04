<script setup lang="ts">
import {Head, router, usePage} from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import {dashboard} from '@/routes';
import {onBeforeUnmount, onMounted, ref} from 'vue'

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

onMounted(() => {
    channel = window.Echo
        .channel('dashboard')
        .listen('.message.received', (event) => {
            messages.value.unshift({
                id: crypto.randomUUID(),
                text: event.text,
                receivedAt: new Date().toLocaleTimeString(),
            })

            if (messages.value.length > maxMessages) {
                messages.value.length = maxMessages
            }
        })
})

onBeforeUnmount(() => {
    window.Echo.leave('dashboard')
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

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >


            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern/>
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern/>
            </div>
        </div>
        <div
            class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border"
        >

                <button type="button" @click="runAction" class="border p-3">
                    Run action
                </button>
        </div>
    </div>
</template>
