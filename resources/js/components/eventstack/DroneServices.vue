<script setup lang="js">

import {reactive} from "vue";
import {useEcho} from "@laravel/echo-vue";

const props = defineProps({
    hosts: {type: Object, required: true},
    placements: {type: Object, required: true},
});

let hosts = reactive(props.hosts);

useEcho("dashboard", ".ServiceStatusUpdateEvent", (event) => {

    let drone = event.dto.drone;
    let service = event.dto.service;
    let status = event.dto.status;
    let hinterval;

    console.log(event.dto.timestamp + ":" + drone + ":" + service + ":" + status);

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

    <div class="grid auto-rows-min gap-4 md:grid-cols-4">
        <div class="col-span-4 relative overflow-hidden rounded-xl border shadow-lg bg-white">
            <p class="p-3 bg-gray-100 text-black font-bold text-lg flex gap-3 items-center shadow-lg mb-3">
                <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 12H8.00901M12.0045 12H12.0135M15.991 12H16" stroke="#1C274C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="#1C274C" stroke-width="1.5"/>
                </svg>
                Drones / Services
            </p>

            <div class="flex flex-row gap-3 p-3 flex-wrap">
                <div v-for="host in hosts" class="border rounded min-w-50">
                    <div class="bg-neutral-500 text-white rounded p-2">{{ host.hostname }}</div>
                    <div class="m-1 p-0 border flex flex-col" v-for="service in host.services">
                        <div class="text-sm  p-1">{{ service.service }}</div>
                        <div class="flex flex-row justify-between">
                            <div class="text-xs p-1">{{ service.status }}</div>
                            <div class="text-xs p-1 rounded-lg " :class="{ 'animate-bg-flash': service.just_updated===true }">
                                {{ service.updated_at }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


</template>
