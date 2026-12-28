<script setup lang="ts">

import Glyph from "@/pages/FolderViewPage/Glyph.vue";
import {computed} from "vue";
import FileIcon from "@/pages/FolderViewPage/FileIcon.vue";

const props = defineProps<{
    glyph?: GlyphName;
    gulps?: Number;
    folder: object;
    isTarget: boolean;
    isUploadTarget: boolean;
}>();

</script>

<template>
    <FileIcon :entry="folder"></FileIcon>

</template>
