<script setup lang="js">
import {Head, router} from '@inertiajs/vue3';
import {dashboard} from '@/routes';
import {reactive} from 'vue'
import {configureEcho, useEcho} from '@laravel/echo-vue'
import {toast} from 'vue-sonner';
import EventLogViewer from "@/components/eventstack/EventLogViewer/EventLogViewer.vue";
import DroneServices from "@/components/eventstack/DroneServices.vue";

let items = reactive([]);


configureEcho({broadcaster: 'reverb',})
defineOptions({layout: {breadcrumbs: [{title: 'Dashboard', href: dashboard()}]}});

const props = defineProps({
    services: {type: Array, required: true},
    placements: {type: Array, required: true},
    hosts: {type: Object, required: true},
});

useEcho("dashboard", "NewDroneJoinedCollectiveEvent", (event) => {
    log_messages.push({
        timestamp: event.timestamp,
        hostname: event.host.hostname,
        text: "New drone joined the collective"
    });
    toast.info("New drone joined the collective" + event.host.hostname + " (" + event.host.ip_addr + ")");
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

let hosts = reactive(props.hosts);
let services = reactive(props.services);
let placements = reactive(props.placements);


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

    <div class="flex h-full flex-1 flex-col gap-9 overflow-x-auto rounded-xl p-3">

        <EventLogViewer></EventLogViewer>
        <DroneServices :hosts :placements></DroneServices>

        <div v-if="0" class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border">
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
