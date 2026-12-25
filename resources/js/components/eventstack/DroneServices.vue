<script setup lang="js">
import {reactive} from "vue";
import {useEcho} from "@laravel/echo-vue";
import {refsByName} from "@/lib/libs.js";
import CellWrapper from "@/components/eventstack/CellWrapper.vue";
import SvgHeartDead from "@/components/svg/SvgHeartDead.vue";
import SvgHeartPulse from "@/components/svg/SvgHeartPulse.vue";
const props = defineProps({
    hosts: {type: Object, required: true},
});

let hosts = reactive(props.hosts);

useEcho("dashboard", ".ServiceStatusUpdateEvent", (event) => {
    //console.log(refsByName); debugger;

    let drone = event.dto.drone;
    let service = event.dto.service;
    let status = event.dto.status;
    let hinterval;

    if (hosts[drone].services[service]) {
        hosts[drone].services[service].status = status;
        hosts[drone].services[service].updated_at = event.dto.timestamp;

        // ---- Give a beat to the heart icon in the drone's cell titlebar
        //
        console.log("Setting pulse for " + drone);
        refsByName[drone].pulse = 'Y';
        setTimeout(function () {
            console.log("Clearing pulse for " + drone);
            refsByName[drone].pulse = 'x';
        }, 250);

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
</script>

<template>

    <CellWrapper>
        <template #title>DronesServices</template>
        <template #content>


            <div class="grid grid-cols-2 gap-2 m-2">

                <div v-for="host in hosts" :key="host.hostname" class="border p-0">
                    <div class="bg-blue-500/50 p-0 px-2 flex gap-2 flex-row w-full items-center">
                        <div>
                            <SvgHeartDead v-if="refsByName[host.hostname]?.pulse !== 'Y'" :drone="host.hostname"/>
                            <SvgHeartPulse v-if="refsByName[host.hostname]?.pulse === 'Y'" :drone="host.hostname"/>
                        </div>
                        <div>{{ host.hostname }} </div>
                    </div>

                    <div class="grid grid-cols-3 p-1 gap-0.5 bg-gray-100">
                        <div v-for="service in host.services" :key="service.service" class="text-xs border border-b-gray-200 p-1 rounded bg-white">
                            <div class="font-bold">{{ service.service }}</div>
                            <div class="">{{ service.status }}</div>
                            <div :class="{ 'animate-bg-flash': service.just_updated===true }">
                                {{ service.updated_at.split(" ")[1] }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </template>
    </CellWrapper>

</template>
