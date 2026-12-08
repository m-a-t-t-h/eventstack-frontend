<script setup lang="ts">
import {Head, router} from '@inertiajs/vue3';
import {dashboard} from '@/routes';
import {reactive, watch, ref} from 'vue'
import {configureEcho, useEcho} from '@laravel/echo-vue'
import {toast} from 'vue-sonner';

let items = reactive([]);
let log_messages = reactive([]);

const LogListEl=ref(null);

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

watch(
    () => log_messages.length,
    () => {
        const el = LogListEl.value;
        if (el) el.scrollTop = el.scrollHeight;
    },
    { flush: 'post' }
);

useEcho("dashboard", "EventstackLogMessageEvent", (event) => {
    log_messages.push({name: event.text});
});

useEcho('dashboard', 'JobCompletedEvent', (event) => {
    switch (event.status) {
        case 0: // Success
            items.push({name: "Success!"});
            toast.success(event.text);
            break;
        case -1: // Failure
            toast.warning(event.text);
            break;
        case -2: // No-op
            toast.info(event.text);
            break;
        default:
            toast.warning("Received unknown completion status for job [" + event.text + "]");
            break;
    }
})

async function runAction1() {
    items.push({"name": "Job 1 dispatched"})
    router.post('/dashboard/run-action1')
}

function runAction2() {
    items.push({"name": "Job 2 dispatched"})
    router.post('/dashboard/run-action2')
}


</script>

<template>
    <Head title="Dashboard"/>

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            <div class="col-span-1 h-100 relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <div class="p-3">
                    <p>Summary</p>
                    <div class="max-h-90 min-h-90 overflow-y-scroll">
                    <div v-for="item in items">
                        {{ item.name }}
                    </div>
                    </div>
                </div>
            </div>

            <div class="col-span-3 relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <div class="p-3">
                    <p>Events</p>
                    <div class="max-h-90 min-h-90 overflow-y-scroll" ref="LogListEl">
                    <div v-for="item in log_messages">
                        {{ item.name }}
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border">

            <button type="button" @click="runAction1" class="
                border-2 p-3 px-6 m-3 rounded
                border-r-gray-500 border-b-gray-500
                 hover:bg-gray-100 hover:cursor-pointer
                 active:border-gray-600 active:border-r-gray-200 active:border-b-gray-200 active:cursor-none">
                Run action 1
            </button>
            <button type="button" @click="runAction2" class="
                border-2 p-3 px-6 m-3 rounded
                border-r-gray-500 border-b-gray-500
                 hover:bg-gray-100 hover:cursor-pointer
                 active:border-gray-600 active:border-r-gray-200 active:border-b-gray-200 active:cursor-none">
                Run action 2
            </button>
        </div>
    </div>
</template>
