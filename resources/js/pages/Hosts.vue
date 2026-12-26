<script setup lang="js">
import {Head, router} from '@inertiajs/vue3';
import {dashboard, hosts} from '@/routes';
import DroneServices from "@/components/eventstack/DronesList.vue";
import DronesList from "@/components/eventstack/DronesList.vue";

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

    <DronesList :hosts="props.hosts"></DronesList>

</template>
