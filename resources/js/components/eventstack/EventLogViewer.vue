<script setup lang="js">

import {useEcho} from "@laravel/echo-vue";
import {reactive, ref, watch} from "vue";
import CellWrapper from "@/components/eventstack/CellWrapper.vue";

let log_messages = reactive([]);
const LogListEl1 = ref(null);

watch(
    () => log_messages.length,
    () => {
        const el = LogListEl1.value;
        if (el) {
            console.log(el.scrollTop, el.scrollHeight)
            el.scrollTop = el.scrollHeight;
        }
    },
    {flush: 'post'}
);

useEcho("dashboard", ".ServiceStatusUpdateEvent", (event) => {
    let status_class = "";
    if (event.dto.status === "exit") {
        status_class = "text-red-500";
    }

    log_messages.push({
        timestamp: event.dto.timestamp,
        hostname: event.dto.drone,
        text: `<div class="text-xs grid grid-cols-6 gap-0 justify-between w-full">
                                <div class="flex-1">Service status</div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">service</span><span>${event.dto.service}</span></div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">drone</span><span>${event.dto.drone}</span></div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">status</span><span class="${status_class}">${event.dto.status}</span></div>
                           </div>`
    })
});

useEcho("dashboard", ".RabbitMqLogMessageEvent", (event) => {

    let timestamp = event.headers.timestamp_str;
    let hostname = event.headers.hostname;
    let body = event.payload;
    let cls;

    if (body.hasOwnProperty("event")) {
        switch (body.event.toLowerCase()) {
            case "heartbeat":
                cls = "text-green-500";
                if (body.payload.load_1m > 1) cls = "text-amber-500";
                if (body.payload.load_1m > 2) cls = "text-red-500";

                let mem_free = parseInt(body.payload.mem_free / 1024 / 1024);
                let mem_total = parseInt(body.payload.mem_total / 1024 / 1024 / 1024);

                let load_class = body.payload.load_1m > 2 ? "p-1 bg-red-300 text-neutral-900" : body.payload.load_1m > 1 ? "p-1 bg-amber-300" : "text-neutral-800";

                log_messages.push({
                    timestamp: timestamp,
                    hostname: hostname,
                    text: `<div class="text-xs grid grid-cols-6 gap-0 justify-between w-full">
                                <div class="col-span-1">Heartbeat</div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">load</span><span class="${load_class}">${body.payload.load_1m} / ${body.payload.load_5m} / ${body.payload.load_15m}</span></div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">mem</span>${mem_free}Mb free, ${mem_total} Gb total</div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">uptime</span>${body.payload.uptime_str}</div>
                            </div>`
                });
                return;

            case "startup":
                cls = "";
                switch (body.status) {
                    case "initialising":
                        break;
                    case "started":
                        break;
                    default:
                        cls = "text-red-500";
                        break;
                }
                log_messages.push({
                    timestamp: timestamp,
                    hostname: hostname,
                    text: `<div class="text-xs grid grid-cols-6 gap-0 justify-between w-full">
                                <div class="flex-1">Service status</div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">service</span><span>${body.service}</span></div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">drone</span><span>${body.drone}</span></div>
                                <div class="col-span-1"><span class="text-gray-400 pr-1">status</span><span>${body.status}</span></div>
                           </div>`
                });
                return;

        }
    }

    // ---- Ignore anything specifically JSON
    //
    if (event.headers.hasOwnProperty("content_type") && event.headers["content_type"] === "application/json") return;
    if (event.payload.hasOwnProperty("event")) return;

    log_messages.push({
        timestamp: timestamp,
        hostname: hostname,
        text: "<div class='text-xs w-full'>" + body + "</div>"
    });

    switch (event.payload.event) {
        case "Heartbeat":
            log_messages.push({timestamp: event.timestamp, hostname: event.host.hostname, text: "Heartbeat"});
            break;

    }
});

</script>

<template>
    <CellWrapper>
        <template #title>Event Viewer</template>
        <template #content>

            <div ref="LogListEl1" class="overflow-y-auto h-full" v-if="1">
                <div class="grid grid-cols-[0.7fr_0.7fr_10fr] border-t border-dotted p-2 " v-for="item in log_messages" :key="item.id" >
                    <div class="text-xs">{{ item.timestamp.split(" ")[1] }}</div>
                    <div class="text-xs">{{ item.hostname }}</div>
                    <div v-html="item.text"></div>
                </div>
            </div>
        </template>
    </CellWrapper>
</template>
