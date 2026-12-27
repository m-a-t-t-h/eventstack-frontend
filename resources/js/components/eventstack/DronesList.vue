<script setup lang="js">

import {reactive, ref} from "vue";
import {useEcho} from "@laravel/echo-vue";
import CellWrapper from "@/components/eventstack/CellWrapper.vue";
import Sidebar from "@/pages/FolderViewPage/Sidebar.vue";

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
const drawer = ref(false);
const zoom = ref(1);

</script>

<template>

    <div class="files">
        <div ref="root" class="window" :class="{ drawer }" :style="{ '--zoom': zoom }">

        </div>
    </div>

    <div v-if="0" class="relative">
        <CellWrapper>
            <template #title>DronesList</template>
            <template #content>
                <div class="h-full min-h-full pt-1" ref="LogListEl">
                    <div v-for="item in hosts_list" class="grid grid-cols-6 rounded-sm  p-2 text-sm mb-1 border-b bg-neutral-100 mx-1 shadow h-fit">
                        <div>{{ item.hostname }}<br/><span class="text-xs text-neutral-500">{{ item.ip_addr }}</span>
                        </div>
                        <div>{{ item.load_1m }} / {{ item.load_5m }} / {{ item.load_15m }}
                            <br/><span class="text-xs text-neutral-500">load 1m/5m/15m</span>
                        </div>
                        <div>{{ parseInt(item.mem_free / 1024 / 1024) }}Mb /
                            {{ parseInt(item.mem_total / 1024 / 1024) }}Mb
                            <br/><span class="text-xs text-neutral-500">mem free/mem total</span>
                        </div>
                        <div>{{ parseInt(100 - (item.mem_free / item.mem_total) * 100) }}%
                            <br/><span class="text-xs text-neutral-500">mem used</span>
                        </div>
                        <div>{{ item.last_seen }}<br/><span class="text-xs text-neutral-500">last seen</span></div>
                        <div>{{ item.uptime_str }}<br/><span class="text-xs text-neutral-500">uptime</span></div>
                    </div>
                </div>
            </template>
        </CellWrapper>
    </div>

</template>

<style scoped>
/* Fills the stage when it is expanded (`flex: 1`), else takes its own height. */
.files {
    display:        flex;
    flex:           1;
    flex-direction: column;
    width:          100%;
    min-height:     0;
    container:      window / inline-size;
}
.window {
    position:      relative;
    display:       flex;
    flex:          1 1 30rem;
    box-sizing:    border-box;
    width:         100%;
    max-width:     1800px;
    min-height:    24rem;
    margin:        0 auto;
    overflow:      hidden;
    border:        1px solid color-mix(in srgb, currentColor 13%, transparent);
    border-radius: 14px;
    background:    Canvas;
    box-shadow:    0 1px 2px rgb(0 0 0 / 0.06),
                   0 28px 60px -30px rgb(0 0 0 / 0.55);
    font-size:     13px;
    line-height:   1.4;
}

.side {
    flex:         none;
    width:        clamp(196px, 19%, 244px);
    box-sizing:   border-box;
    border-right: 1px solid color-mix(in srgb, currentColor 9%, transparent);
    background:   color-mix(in srgb, currentColor 3.5%, Canvas);
}

.main {
    display:        flex;
    flex:           1;
    flex-direction: column;
    min-width:      0;
}
</style>
