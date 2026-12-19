<script setup lang="js">
import {Head, router} from '@inertiajs/vue3';
import {dashboard} from '@/routes';
import {reactive, ref, watch} from 'vue'
import {configureEcho, useEcho} from '@laravel/echo-vue'
import {toast} from 'vue-sonner';

let items = reactive([]);
let log_messages = reactive([]);

const LogListEl = ref(null);

configureEcho({
    broadcaster: 'reverb',
})
defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

watch(
    () => log_messages.length,
    () => {
        const el = LogListEl.value;
        if (el) el.scrollTop = el.scrollHeight;
    },
    {flush: 'post'}
);

useEcho("dashboard", "HeartbeatEvent", (event) => {
    //log_messages.push({timestamp: event.timestamp, hostname: event.host.hostname, text: "Heartbeat"});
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
                console.log(body);
                cls = "";
                switch (body.status) {
                    case "initialising":
                        cls = "text-amber-500";
                        break;
                    case "started":
                        cls = "text-green-500";
                        break;
                    default:
                        cls = "text-red-500";
                        break;
                }
                log_messages.push({
                    timestamp: timestamp,
                    hostname: hostname,
                    text: "<div class='" + cls + " flex flex-row gap-6 justify-betweeb w-full'><div class='flex-1'>Service startup</div><div class='flex-1'>" + body.service + "</div><div class='flex-1'>" + body.status + "</div></div>"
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

        <div class="flex flex-row gap-9">
            <div class="relative min-h-[100vh] flex-1 rounded-xl border md:min-h-min">
                <p class="p-3 bg-gray-100 text-black font-bold text-lg flex gap-3 items-center">
                    <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 12H8.00901M12.0045 12H12.0135M15.991 12H16" stroke="#1C274C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="#1C274C" stroke-width="1.5"/>
                    </svg>
                    Drone nodes / Eventstack services
                </p>

                <div class="flex flex-row gap-3 p-3 flex-wrap">

                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-2">athena</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border">queue-runner</div>
                    </div>
                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-11</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                    </div>

                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-12</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border">queue-runner</div>
                    </div>
                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-13</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                    </div>

                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-14</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border">queue-runner</div>
                    </div>
                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-15</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                    </div>

                </div>
            </div>
            <div class="relative min-h-[100vh] flex-1 rounded-xl border md:min-h-min">
                <p class="p-3 bg-gray-100 text-black font-bold text-lg flex gap-3 items-center">
                    <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 12H8.00901M12.0045 12H12.0135M15.991 12H16" stroke="#1C274C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="#1C274C" stroke-width="1.5"/>
                    </svg>
                    Drone nodes
                </p>

                <div class="flex flex-row gap-3 p-3 flex-wrap">

                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-2">athena</div>
                        <div class="m-1 p-3 border">192.168.2.251</div>
                        <div class="m-1 p-3 border">0.37 / 0.83 / 1.20</div>
                        <div class="m-1 p-3 border flex flex-row justify-between"><div>cpu 54%</div><div>mem 80%</div></div>
                    </div>
                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-11</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                    </div>

                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-12</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border">queue-runner</div>
                    </div>
                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-13</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                    </div>

                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-14</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border">queue-runner</div>
                    </div>
                    <div class="border rounded min-w-50">
                        <div class="bg-gray-200 p-3">worker-15</div>
                        <div class="m-1 p-3 border">supervisor</div>
                        <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                    </div>

                </div>
            </div>
        </div>

        <div class="relative min-h-[100vh] flex-1 rounded-xl border md:min-h-min">
            <p class="p-3 bg-gray-100 text-black font-bold text-lg flex gap-3 items-center">
                <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 12H8.00901M12.0045 12H12.0135M15.991 12H16" stroke="#1C274C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="#1C274C" stroke-width="1.5"/>
                </svg>
                Eventstack services / Drone nodes
            </p>

            <div class="flex flex-row gap-3 p-3 flex-wrap">

                <div class="border rounded min-w-50">
                    <div class="bg-gray-200 p-2">supervisor</div>
                    <div class="m-1 p-3 border">athena</div>
                    <div class="m-1 p-3 border">worker-11</div>
                    <div class="m-1 p-3 border">worker-12</div>
                    <div class="m-1 p-3 border">worker-13</div>
                    <div class="m-1 p-3 border">worker-14</div>
                    <div class="m-1 p-3 border">worker-15</div>
                </div>
                <div class="border rounded min-w-50">
                    <div class="bg-gray-200 p-3">queue-runner</div>
                    <div class="m-1 p-3 border">worker-11</div>
                    <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                </div>

                <div class="border rounded min-w-50">
                    <div class="bg-gray-200 p-3">worker-12</div>
                    <div class="m-1 p-3 border">supervisor</div>
                    <div class="m-1 p-3 border">queue-runner</div>
                </div>
                <div class="border rounded min-w-50">
                    <div class="bg-gray-200 p-3">worker-13</div>
                    <div class="m-1 p-3 border">supervisor</div>
                    <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                </div>

                <div class="border rounded min-w-50">
                    <div class="bg-gray-200 p-3">worker-14</div>
                    <div class="m-1 p-3 border">supervisor</div>
                    <div class="m-1 p-3 border">queue-runner</div>
                </div>
                <div class="border rounded min-w-50">
                    <div class="bg-gray-200 p-3">worker-15</div>
                    <div class="m-1 p-3 border">supervisor</div>
                    <div class="m-1 p-3 border-gray-200 border-dashed border-3 rounded bg-gray-50">&nbsp;</div>
                </div>

            </div>
        </div>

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
