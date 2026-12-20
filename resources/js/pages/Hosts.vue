<script setup lang="js">
import {Head, router} from '@inertiajs/vue3';
import {dashboard, hosts} from '@/routes';
import {reactive, ref, watch} from 'vue'
import {configureEcho, useEcho} from '@laravel/echo-vue'
import {toast} from 'vue-sonner';
import HostsList from "@/components/eventstack/Hosts/HostsList.vue";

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
        type: Array,
        required: true,
    },
});

</script>

<template>
    <Head title="Hosts!!"/>

    <HostsList :hosts="props.hosts"></HostsList>

</template>
