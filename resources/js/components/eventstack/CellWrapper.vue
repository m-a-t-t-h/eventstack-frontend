<script setup lang="js">
</script>

<template>

    <div class="absolute inset-0 flex min-h-0 flex-col overflow-hidden ">
        <div class="rounded-lg rounded-b-none w-full p-2 text-xs shadow-2xl border border-b-none border-t-taupe-50 border-l-taupe-50">
            <div class="text-base text-shadow-xs tracking-tighter text-shadow-white text-taupe-600 font-bold">
            <slot  name="title"></slot>
            </div>
        </div>

        <div class="overflow-y-scroll">
        <slot name="content"></slot>
        </div>

    </div>

</template>

<style scoped>
.window {
    background: #f5f5f5;
    border-color: oklch(0.922 0 0);
}
</style>
