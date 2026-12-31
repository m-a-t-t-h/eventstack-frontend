<script setup lang="js">
import {reactive, watch} from "vue";
import {LogAccumulator} from "@/lib/LogAccumulator.js";

//const drive = inject(DRIVE);
const props = defineProps({
    entry: Object,
    drone: String,
    service: String
});
const logs = reactive([]);
const cols = [
    {key: 'timestamp', name: 'Timestamp'},
    {key: 'hostname', name: 'Drone'},
    {key: 'service', name: 'Service'},
    {key: 'status', name: 'Status'},
]

const process_event = (event) => {

    if (event.detail) event = event.detail;

    if (props.drone && event.hostname !== props.drone) return;
    if (props.service && event.service !== props.service) return;

    let renderer = null;
    if (event.service === "heartbeat") {
        let vitals = JSON.parse(event.status);
        renderer = () =>
            /* @bug Class references for elements defined here don't work. Probably tree-shaking removing the CSS. */
            `<div class="flex flex-row justify-between w-full">
                        <div class="">${vitals.load_1m} / ${vitals.load_5m} / ${vitals.load_15m}</div>
                        <div class="">${vitals.mem_free}</div>
                        <div class="">${vitals.uptime_str}</div>
                     </div>`
    }

    logs.push({
        timestamp: event.timestamp,
        hostname: event.hostname,
        service: event.service,
        status: event.status,
        renderer
    })
}

const backfill = () => {
    console.log("Backfilling ...");
    let dd = LogAccumulator().backfill();
    for (let i = 0; i < dd.length; i++) {
        console.log(dd[i]);
        process_event(dd[i]);
    }
    console.log("Loaded " + logs.length + " logs");
};

backfill();

document.addEventListener("log", (event) => {
    process_event(event);
});

watch(() => LogAccumulator().EventLogMessages.length, () => {
        const el = LogAccumulator().EventLogListRef.value;
        if (el) el.scrollTop = el.scrollHeight;
    }, {flush: 'post'}
);
</script>

<template>
    <div ref="EventLogListRef" class="relative max-h-full overflow-y-scroll">
        <div class="columns w-full ggrid fixed">
            <button v-for="column in cols" :key="column.key" type="button" class="column">
                {{ column.name }}
            </button>
        </div>

        <div v-if="logs.length" v-for="item in logs" :key="item.timestamp" class="ggrid contents w-full min-h-0">
            <div class="cell">{{ item.timestamp }}</div>
            <div class="cell">{{ item.hostname }}</div>
            <div class="cell" :class="item.service">{{ item.service }}</div>
            <div v-if="item.renderer" class="cell" :class="item.service" v-html="item.renderer()"/>
            <div v-else class="cell" :class="['item.service', 'item.status']">{{ item.status }}</div>
        </div>
    </div>
    <div class="hbr">
        <div class="l"></div>
        <div class="u"></div>
        <div class="m"></div>
    </div>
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
