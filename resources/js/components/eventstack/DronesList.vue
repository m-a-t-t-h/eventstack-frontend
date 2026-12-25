<script setup lang="js">

import {Head} from "@inertiajs/vue3";
import {reactive} from "vue";
import {useEcho} from "@laravel/echo-vue";
import CellWrapper from "@/components/eventstack/CellWrapper.vue";

const props = defineProps({
    hosts: {
        type: Object,
        required: true,
    },
});

let hosts_list = reactive(props.hosts);

useEcho("dashboard", ".RabbitMqLogMessageEvent", (event) => {
    let timestamp = event.headers.timestamp_str;
    let hostname = event.headers.hostname;
    let body = event.payload;
    let i;

    if (body.hasOwnProperty("event") && body.event.toLowerCase() === "heartbeat") {
        for (i in hosts_list) {
            if (hosts_list[i].hostname === hostname) {
                hosts_list[i].last_seen = body.payload.last_seen;
                hosts_list[i].load_1m = body.payload.load_1m;
                hosts_list[i].load_5m = body.payload.load_5m;
                hosts_list[i].load_15m = body.payload.load_15m;
                hosts_list[i].mem_free = body.payload.mem_free;
                hosts_list[i].mem_total = body.payload.mem_total;
                hosts_list[i].uptime_str = body.payload.uptime_str;
                return;
            }
        }
        console.log("Hostname [" + hostname + "] not found");
    }
});

</script>

<template>

    <CellWrapper>
        <template #title>DronesList</template>
        <template #content>
            <div class="h-full min-h-full pt-1" ref="LogListEl">
                <div v-for="item in hosts_list" class="grid grid-cols-6 rounded-sm  p-2 text-sm mb-1 border-b bg-neutral-100 mx-1 shadow h-fit">
                    <div>{{ item.hostname }}<br /><span class="text-xs text-neutral-500">{{ item.ip_addr}}</span></div>
                    <div>{{ item.load_1m }} / {{ item.load_5m }} / {{ item.load_15m }}
                        <br /><span class="text-xs text-neutral-500">load 1m/5m/15m</span>
                    </div>
                    <div>{{ parseInt(item.mem_free / 1024 / 1024) }}Mb / {{ parseInt(item.mem_total / 1024 / 1024)}}Mb
                        <br /><span class="text-xs text-neutral-500">mem free/mem total</span>
                    </div>
                    <div>{{ parseInt(100 - (item.mem_free / item.mem_total) * 100) }}%
                        <br /><span class="text-xs text-neutral-500">mem used</span>
                    </div>
                    <div>{{ item.last_seen }}<br /><span class="text-xs text-neutral-500">last seen</span></div>
                    <div>{{ item.uptime_str }}<br /><span class="text-xs text-neutral-500">uptime</span></div>
                </div>
            </div>
        </template>
    </CellWrapper>

</template>
