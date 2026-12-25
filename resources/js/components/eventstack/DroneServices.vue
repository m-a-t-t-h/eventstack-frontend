<script setup lang="js">

import {reactive} from "vue";
import {useEcho} from "@laravel/echo-vue";
import CellWrapper from "@/components/eventstack/CellWrapper.vue";

const props = defineProps({
    hosts: {type: Object, required: true},
});

let hosts = reactive(props.hosts);

useEcho("dashboard", ".ServiceStatusUpdateEvent", (event) => {

    let drone = event.dto.drone;
    let service = event.dto.service;
    let status = event.dto.status;
    let hinterval;

    if (hosts[drone].services[service]) {
        hosts[drone].services[service].status = status;
        hosts[drone].services[service].updated_at = event.dto.timestamp;

        if (hinterval) {
            window.clearTimeout(hinterval)
            hinterval = null;
        }
        requestAnimationFrame(() => {
            hosts[drone].services[service].just_updated = false;
            hosts[drone].services[service].just_updated = true;
        })

        hinterval = window.setTimeout(function () {
            requestAnimationFrame(() => {
                hosts[drone].services[service].just_updated = false;
            })
        }, 2950);
    } else {
        console.warn("Service %s not registered on drone %s", service, drone);
    }
});

function formatTimestamp(timestamp) {
    const date = new Date(timestamp);
    const pad = (n) => String(n).padStart(2, '0');

    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ` +
        `${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
}
</script>

<template>

    <CellWrapper>
        <template #title>DronesServices</template>
        <template #content>
            <div v-for="host in hosts" class="border rounded min-w-50 ">
                <div class="bg-neutral-500 text-white rounded p-2">{{ host.hostname }}</div>
                <div class="m-1 p-0 border flex flex-row" v-for="service in host.services">
                    <div class="text-sm  p-1">{{ service.service }}</div>
                    <div class="flex flex-row justify-between">
                        <div class="text-xs p-1">{{ service.status }}</div>
                        <div class="text-xs p-1 rounded-lg " :class="{ 'animate-bg-flash': service.just_updated===true }">
                            {{ service.updated_at }}
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </CellWrapper>

</template>
