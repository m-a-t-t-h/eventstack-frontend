<script setup lang="js">

import {Head} from "@inertiajs/vue3";
import {reactive} from "vue";
import {useEcho} from "@laravel/echo-vue";

const props = defineProps({
    hosts: {
        type: Array,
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

    <Head title="Hosts"/>

    <div class="flex flex-col justify-between min-h-full bg-white">
        <div class="grid grid-cols-3 gap-3 max-h-full m-3">

            <div class="border-3 border-neutral-300 shadow-xl col-span-3 rounded-lg  min-h-100">
                <p class=" font-bold text-lg flex gap-3 items-center bg-neutral-300 text-neutral-600 p-3">
                    <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 12H8.00901M12.0045 12H12.0135M15.991 12H16" stroke="#1C274C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="#1C274C" stroke-width="1.5"/>
                    </svg>
                    Drone nodes
                </p>
                <div class="h-120 overflow-y-scroll pt-1" ref="LogListEl">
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
            </div>
            <div class="border-3 rounded "></div>
            <div class="border-3 rounded "></div>

            <div class="border-3 rounded h-100"></div>
            <div class="border-3 rounded "></div>
            <div class="border-3 rounded "></div>

            <div class="border-3 rounded  min-h-100"></div>
            <div class="border-3 col-span-1 rounded "></div>
            <div class="border-3 rounded "></div>



        </div>
    </div>

    <div v-if="0" class="p-3">
        <div class="flex flex-col w-full bg-neutral-50">
            <div class="col-span-4 relative overflow-hidden border shadow-lg bg-white ">
                <div class="flex flex-row justify-between bg-neutral-200 items-center">
                    <p class=" font-bold text-lg flex gap-3 items-center shadow-lg mb-3">
                        <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 12H8.00901M12.0045 12H12.0135M15.991 12H16" stroke="#1C274C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="#1C274C" stroke-width="1.5"/>
                        </svg>
                        Drone hosts
                    </p>
                    <p>kjsahdkaf</p>
                </div>

                <div class="max-h-90 overflow-y-scroll grid mx-3 mb-3" ref="LogListEl">
                    <div v-for="item in hosts_list" class="grid grid-cols-9 rounded-sm  p-3 text-sm mb-1 border-b items-center bg-gray-200">
                        <div>{{ item.hostname }}</div>
                        <div>{{ item.ip_addr }}</div>
                        <div>{{ item.load_1m }}</div>
                        <div>{{ item.load_5m }}</div>
                        <div>{{ item.load_15m }}</div>
                        <div>{{ parseInt(item.mem_free / 1024 / 1024) }}Mb / {{
                                parseInt(item.mem_total / 1024 / 1024)
                            }}Mb
                        </div>
                        <div>{{ parseInt(100 - (item.mem_free / item.mem_total) * 100) }}% used</div>
                        <div>{{ item.uptime_str }}</div>
                        <div>{{ item.last_seen }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div v-if="0" class="grid auto-rows-min gap-4 md:grid-cols-4 m-3">
        <div class="col-span-4 relative overflow-hidden border shadow-lg bg-white ">
            <div class="flex flex-row justify-between bg-neutral-200 items-center">
                <p class=" font-bold text-lg flex gap-3 items-center shadow-lg mb-3">
                    <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 12H8.00901M12.0045 12H12.0135M15.991 12H16" stroke="#1C274C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="#1C274C" stroke-width="1.5"/>
                    </svg>
                    Drone hosts
                </p>
                <p>kjsahdkaf</p>
            </div>

            <div class="max-h-90 overflow-y-scroll grid mx-3 mb-3" ref="LogListEl">
                <div v-for="item in hosts_list" class="grid grid-cols-9 rounded-sm  p-3 text-sm mb-1 border-b items-center bg-gray-200">
                    <div>{{ item.hostname }}</div>
                    <div>{{ item.ip_addr }}</div>
                    <div>{{ item.load_1m }}</div>
                    <div>{{ item.load_5m }}</div>
                    <div>{{ item.load_15m }}</div>
                    <div>{{ parseInt(item.mem_free / 1024 / 1024) }}Mb / {{
                            parseInt(item.mem_total / 1024 / 1024)
                        }}Mb
                    </div>
                    <div>{{ parseInt(100 - (item.mem_free / item.mem_total) * 100) }}% used</div>
                    <div>{{ item.uptime_str }}</div>
                    <div>{{ item.last_seen }}</div>
                </div>
            </div>
        </div>
    </div>


</template>
