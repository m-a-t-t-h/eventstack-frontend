<script setup lang="ts">
import {type AnnouncedPosition, type Announcements, type DnDEvent, DnDProvider} from '@vue-dnd-kit/core';
import FileManager from './FolderViewPage/FileManager.vue';
import type {DropPlace} from './FolderViewPage/drive';
import type {Entry} from './FolderViewPage/files';
import {Head} from "@inertiajs/vue3";
import {dashboard} from "@/routes";

defineOptions({layout: {breadcrumbs: [{title: 'Folder view (WiP)', href: dashboard()}]}});


/**
 * Heavily modified from the vue-dnd-kit example at https://github.com/ZiZIGY/vue-dnd-kit/tree/master/docs/examples/file-manager
 *
 * I presume from just the comments that this package is the product of an LLM. However, it's surprisingly well written
 * and rather useful.
 */

const keyboard = {keys: {start: ['Space'], drop: ['Space', 'Enter']}};
const what = ({active}: DnDEvent) => (active.items.length === 1 ? (active.items[0]!.item as Entry).name : `${active.items.length} items`);
const at = (position?: AnnouncedPosition) => (position ? `, ${position.index + 1} of ${position.length}` : '');
const announcements: Partial<Announcements> = {
    onDragStart: (event, {position}) => `Picked up ${what(event)}${at(position)}.`,
    onDragOver: (event, {position}) => {
        const place = event.over?.data as DropPlace | undefined;
        if (place) return place.why ?? `Over ${place.name}. Drop to ${event.mode === 'copy' ? 'copy' : 'move'} ${what(event)} there.`;
        return position ? `${what(event)}${at(position)}.` : undefined;
    },
    onDragEnd: (event, {position}) => (event.over?.data ? '' : `Dropped ${what(event)}${at(position)}.`),
    onDragCancel: (event) => `Cancelled: ${what(event)} went back.`,
};
</script>

<template>
    <Head title="Folder view (WiP)"/>

    <DnDProvider :keyboard="keyboard" :announcements="announcements">
        <FileManager class="p-3"/>
    </DnDProvider>

</template>
