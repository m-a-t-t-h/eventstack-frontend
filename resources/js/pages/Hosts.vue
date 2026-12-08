<script setup lang="ts">
import {Head, router} from '@inertiajs/vue3';
import {dashboard, hosts} from '@/routes';
import {reactive, ref, watch} from 'vue'
import {configureEcho, useEcho} from '@laravel/echo-vue'
import {toast} from 'vue-sonner';
import { Dropdown, DropdownContent, DropdownTrigger } from 'v-dropdown'
import {
    SelectMenuDropdown,
    SelectMenuTrigger,
    SelectMenuBody,
    SelectMenuHeader,
    SelectMenuItem
} from 'v-selectmenu';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Hosts',
                href: hosts(),
            },
        ],
    },
});

let hosts_list = reactive([
    {hostname: "elfin", ip_address: "192.168.2.3", selected: false, last_seen: "Today"},
    {hostname: "athena", ip_address: "192.168.2.251", selected: false, last_seen: "This morning"},
    {hostname: "webserver01", ip_address: "10.0.3.1", selected: false, last_seen: "Yesterday afternoon"},
    {hostname: "traefik", ip_address: "10.0.3.2", selected: false, last_seen: "Never"},
]);

let selectedHost;

let log_messages = reactive([]);

const LogListEl = ref(null);

configureEcho({
    broadcaster: 'reverb',
})


watch(
    () => log_messages.length,
    () => {
        const el = LogListEl.value;
        if (el) el.scrollTop = el.scrollHeight;
    },
    {flush: 'post'}
);

useEcho("dashboard", "EventstackLogMessageEvent", (event) => {
    log_messages.push({name: event.text});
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

const selectHost = function (item) {

    if (selectedHost) {
        selectedHost.selected = false;
    }

    selectedHost = item;
    selectedHost.selected = true;

    console.log("Host selected: ", item.hostname);
}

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
    <Head title="Hosts"/>

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            <div class="col-span-1 h-100 relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <div class="p-3">
                    <p class="font-bold border-b mb-3">Hosts</p>
                    <div class="max-h-90 min-h-90 overflow-y-scroll">
                        <div v-for="item in hosts_list" @click="selectHost(item)" class="flex flex-row py-1 border-b border-b-gray-200 border-dotted hover:bg-gray-100 hover:cursor-pointer" :class="{  'bg-blue-300/50': item.selected, 'font-bold': item.selected }">
                            <div class="flex-2 p-1">
                                {{ item.hostname }}
                            </div>
                            <div class="flex-1 p-1 text-right">
                                {{ item.ip_address }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-3  h-100 relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">

                <div class="grid grid-cols-3" v-if="selectedHost">

                    <div class="flex w-full justify-between">
                        <div>Last seen</div>
                        <div>{{ selectedHost.last_seen }}</div>
                    </div>

                </div>

            </div>

            <div class="col-span-4  relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border flex min-h-full h-full">
                <SelectMenuDropdown>
                    <template #trigger>
                        <SelectMenuTrigger rounded="pill">Restart service</SelectMenuTrigger>
                    </template>

                    <SelectMenuBody @action="handleAction">
                        <SelectMenuHeader>Select service to restart:</SelectMenuHeader>

                        <SelectMenuItem action="item1">nginx</SelectMenuItem>
                        <SelectMenuItem action="item2">apache</SelectMenuItem>
                        <SelectMenuItem action="item3">traefik</SelectMenuItem>
                        <SelectMenuItem action="item3">fail2ban</SelectMenuItem>
                        <SelectMenuItem action="item3">sshd</SelectMenuItem>
                    </SelectMenuBody>
                </SelectMenuDropdown>
            </div>


        </div>

    </div>
</template>
