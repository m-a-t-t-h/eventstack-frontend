<script setup lang="ts">
import {computed} from 'vue';
import {type Entry, extension, KINDS, TRASH} from './files';

const props = defineProps<{ entry: Entry; open?: boolean; gulps?: number }>();

</script>

<template>

    <h1>Service info for {{ props.entry.name }}</h1>

</template>

<style scoped>

</style>
