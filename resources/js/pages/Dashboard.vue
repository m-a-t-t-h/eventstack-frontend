<script setup lang="js">
import {Head, router} from '@inertiajs/vue3';
import {dashboard} from '@/routes';
import {reactive} from 'vue'
import {configureEcho, useEcho} from '@laravel/echo-vue'
import {toast} from 'vue-sonner';
import EventLogViewer from "@/components/eventstack/EventLogViewer.vue";
import DroneServices from "@/components/eventstack/DroneServices.vue";
import DronesList from "@/components/eventstack/DronesList.vue";
import Cell from "@/components/eventstack/Cell.vue";

let items = reactive([]);

configureEcho({broadcaster: 'reverb',})
defineOptions({layout: {breadcrumbs: [{title: 'Dashboard', href: dashboard()}]}});

const props = defineProps({
    services: {type: Array, required: true},
    placements: {type: Array, required: true},
    hosts: {type: Object, required: true},
});
useEcho("dashboard", "NewDroneJoinedCollectiveEvent", (event) => {
    EventLogMessages.push({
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

async function runAction1() {
    items.push({"name": "Job 1 dispatched"})
    router.post('/dashboard/run-action1')
}

async function runAction2() {
    items.push({"name": "Job 2 dispatched"})
    router.post('/dashboard/run-action2')
}
</script>

<template>
    <Head title="Dashboard"/>

    <div class="flex min-h-0 h-full flex-2 flex-col gap-3 m-3">

        <EventLogViewer/>

        <div v-if="0" class="grid auto-rows-min gap-3 md:grid-cols-12 max-h-[50%] min-h-[50%]">
            <Cell class="col-span-8">
                <DroneServices :hosts="props.hosts"/>
            </Cell>
            <Cell class="col-span-4">
                <DronesList :hosts="props.hosts"/>
            </Cell>
        </div>

    </div>

</template>
