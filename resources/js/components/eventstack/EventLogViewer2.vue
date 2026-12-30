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

    console.log("filter_drone: [%s] filter_service: [%s]", filter_drone, filter_service)

    if (filter_drone && event.hostname !== filter_drone) return;
    if (filter_service && event.payload.service !== filter_service) return;

    let status = event.payload.status;
    if (event.payload.service === "heartbeat") {
        let vitals = JSON.parse(event.payload.status);
        status = `<div class="flex flex-row"><div>${vitals.uptime_str}</div><div>${vitals.load_1m}/${vitals.load_5m}/${vitals.load_15m}</div></div>`;
    }

    log_messages.push({
        timestamp: event.headers.timestamp_str.split(" ")[1],
        hostname: event.headers.hostname,
        service: event.payload.service,
        status
    })
}

useEcho("dashboard", ".ServiceStatusUpdateEvent", (event) => {
    process_message(event, "ServiceStatusUpdateEvent");
});

window.setInterval(function () {
    log_messages.push({
        timestamp: "1-2-3-4",
        hostname: "Hostname",
        service: "Service",
        status: "status"
    }, 1500);
})

</script>

<template>

   <div class="bg-red-500/50 flex flex-1 w-full h-full min-h-0">sdfsdssssf</div>

</template>

<style scoped>

.ggrid {
    display:               grid;
    grid-template-columns: 160px 160px 160px minmax(0, 1fr);
}

.area {
    position:   relative;
    flex:       1;
    min-height: 0;
    overflow:   auto;
    animation:  show 0.2s ease-out;
}

.columns {
    position:      sticky;
    z-index:       1;
    padding:       0;
    border-bottom: 1px solid color-mix(in srgb, currentColor 9%, transparent);
    background:    color-mix(in srgb, currentColor 2%, Canvas);
}

.column {
    display:     flex;
    align-items: center;
    height:      30px;
    padding:     0;
    border:      0;
    background:  none;
    color:       inherit;
    font:        600 11.5px/1 system-ui, sans-serif;
    white-space: nowrap;
    opacity:     0.55;
}


</style>
