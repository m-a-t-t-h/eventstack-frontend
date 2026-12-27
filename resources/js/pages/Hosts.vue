<script setup lang="js">
import {Head} from '@inertiajs/vue3';
import {hosts} from '@/routes';
import DronesList from "@/components/eventstack/DronesList.vue";
import {DnDProvider} from "@vue-dnd-kit/core";

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Hosts',
                href: hosts(),
            },
        ],
    },
});

const props = defineProps({
    hosts: {
        type: Object,
        required: true,
    },
});

</script>

<template>
    <Head title="Hosts"/>

        <div class="p-3">
        <DronesList :hosts="props.hosts"></DronesList>
        </div>
</template>
