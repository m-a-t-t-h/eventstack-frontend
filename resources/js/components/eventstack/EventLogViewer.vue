<script setup lang="js">

import {useEcho} from "@laravel/echo-vue";
import {reactive, ref, watch} from "vue";

let log_messages = reactive([]);
const LogListEl = ref(null);

watch(
    () => log_messages.length,
    () => {
        const el = LogListEl.value;
        if (el) el.scrollTop = el.scrollHeight;
    },
    {flush: 'post'}
);

useEcho("dashboard", ".ServiceStatusUpdateEvent", (event) => {
    let status_class = "";
    if (event.dto.status === "exit") {
        status_class = "text-red-500";
    }

    log_messages.push({
        timestamp:event.dto.timestamp,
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
                    text: `<div class='text-xs grid grid-cols-6 gap-0 justify-between w-full'>
                                <div class='col-span-1'>Heartbeat</div>
                                <div class='col-span-1'><span class='text-gray-400 pr-1'>load</span><span class="${load_class}">${body.payload.load_1m} / ${body.payload.load_5m} / ${body.payload.load_15m}</span></div>
                                <div class='col-span-1'><span class='text-gray-400 pr-1'>mem</span>${mem_free}Mb free, ${mem_total} Gb total</div>
                                <div class='col-span-1'><span class='text-gray-400 pr-1'>uptime</span>${body.payload.uptime_str}</div>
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
                    text: `<div class='text-xs grid grid-cols-6 gap-0 justify-between w-full'>
                                <div class='flex-1'>Service status</div>
                                <div class='col-span-1'><span class='text-gray-400 pr-1'>service</span><span>${body.service}</span></div>
                                <div class='col-span-1'><span class='text-gray-400 pr-1'>drone</span><span>${body.drone}</span></div>
                                <div class='col-span-1'><span class='text-gray-400 pr-1'>status</span><span>${body.status}</span></div>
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

    <div class="grid auto-rows-min gap-4 md:grid-cols-4">
        <div class="col-span-4 relative overflow-hidden rounded-xl border shadow-lg bg-white">
            <p class="p-3 bg-gray-100 text-black font-bold text-lg flex gap-3 items-center shadow-lg mb-3">
                <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 12H8.00901M12.0045 12H12.0135M15.991 12H16" stroke="#1C274C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="#1C274C" stroke-width="1.5"/>
                </svg>
                Event log
            </p>

            <div class="max-h-90 min-h-90 overflow-y-scroll grid mx-3 mb-3" ref="LogListEl">
                <div v-for="item in log_messages" class="grid grid-cols-[1.2fr_1fr_10fr] border-b gap-0 mb-1 p-0">
                    <div class="text-xs">{{ item.timestamp }}</div>
                    <div class="text-xs">{{ item.hostname }}</div>
                    <div v-html="item.text"></div>
                </div>
            </div>
        </div>
    </div>


</template>
