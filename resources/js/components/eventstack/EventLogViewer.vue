<script setup lang="js">
import {useEcho} from "@laravel/echo-vue";
import {reactive, ref, watch} from "vue";

//const drive = inject(DRIVE);
const props = defineProps({
    entry: Object,
    drone: String,
    service: String
});

console.log("EventLog: drone [" + props.drone + "] service [" + props.service + "]");

let log_messages = reactive([]);
const EventLogListRef = ref(null);

const cols = [
    {key: 'timestamp', name: 'Timestamp'},
    {key: 'hostname', name: 'Drone'},
    {key: 'service', name: 'Service'},
    {key: 'status', name: 'Status'},
]

watch(
    () => log_messages.length,
    () => {
        const el = EventLogListRef.value;
        if (el) el.scrollTop = el.scrollHeight;
    },
    {flush: 'post'}
);

const process_message = (event, source) => {

    let filter_drone = props.drone;
    let filter_service = props.service;
    let event_drone = event.hostname;
    let event_service = event.payload.service;

    console.log("drone: [%s][%s] service: [%s][%s]", filter_drone, event_drone, filter_service, event_service)

    if (filter_drone && event.hostname !== filter_drone) return;
    if (filter_service && event.payload.service !== filter_service) return;

    let status = event.payload.status;
    let renderer = null;
    if (event.payload.service === "heartbeat") {
        let vitals = JSON.parse(event.payload.status);
        renderer = () =>
            /* @bug Class references for elements defined here don't work. Probably tree-shaking removing the CSS. */
            `<div class="flex flex-row justify-between w-full">
                        <div class="">${vitals.load_1m} / ${vitals.load_5m} / ${vitals.load_15m}</div>
                        <div class="">${vitals.mem_free}</div>
                        <div class="">${vitals.uptime_str}</div>
                     </div>`
    }

    log_messages.push({
        timestamp: event.headers.timestamp_str.split(" ")[1],
        hostname: event.headers.hostname,
        service: event.payload.service,
        status: event.payload.status,
        renderer,
    });
}

useEcho("dashboard", ".ServiceStatusUpdateEvent", (event) => {
    process_message(event, "ServiceStatusUpdateEvent");
});

window.setInterval(function () {
    log_messages.push({
        timestamp: new Date().toLocaleTimeString("en-GB", {hour12: false}),
        hostname: "-- Mark --",
        service: "",
        status: ""
    });
}, 5000)

</script>

<template>

    <div ref="EventLogListRef" class="relative max-h-full overflow-y-scroll">
        <div class="columns w-full ggrid fixed">
            <button v-for="column in cols" :key="column.key" type="button" class="column">
                {{ column.name }}
            </button>
        </div>

        <div v-for="item in log_messages" :key="item.id" class="ggrid contents w-full min-h-0">
            <div class="cell">{{ item.timestamp }}</div>
            <div class="cell">{{ item.hostname }}</div>
            <div class="cell" :class="item.service">{{ item.service }}</div>
            <div v-if="item.renderer" class="cell" :class="item.service" v-html="item.renderer()"/>
            <div v-else class="cell" :class="['item.service', 'item.status']">{{ item.status }}</div>
        </div>
    </div>
    <div class="hbr"><div class="l"></div><div class="u"></div><div class="m"></div></div>
</template>

<style scoped>
@reference "../../../css/app.css";

.ggrid {
    display:               grid;
    grid-template-columns: 100px 100px 200px minmax(0, 1fr);

    font-family:           "DM Mono", monospace;
    font-weight:           200;
    font-style:            normal;
}

.columns {
    position:      fixed;
    z-index:       0;
    padding:       0;
    border-bottom: 1px solid color-mix(in srgb, currentColor 9%, transparent);
    background:    color-mix(in srgb, currentColor 20%, Canvas);
}

.column {
    display:      flex;
    align-items:  center;
    height:       30px;
    padding:      0;
    padding-left: 12px;
    border:       0;
    background:   none;
    color:        inherit;
    font:         600 11.5px/1 system-ui, sans-serif;
    white-space:  nowrap;
    opacity:      0.55;
}

.cell {
    @apply px-3 py-1 border-b border-dotted;
    font-size: 10px;
}


</style>
