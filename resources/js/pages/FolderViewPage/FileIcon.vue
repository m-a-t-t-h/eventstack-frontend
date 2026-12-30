<script setup lang="ts">
import {computed} from "vue";
import {type Entry, extension, KINDS, TRASH} from "./files";

const props = defineProps<{ entry: Entry; open?: boolean; gulps?: number }>();
//const kind = computed(() => kindOf(props.entry));
const kind = computed(() => props.entry.type);
const badge = computed(() => extension(props.entry.name).slice(0, 4).toUpperCase() || "FILE");
const hue = computed(() => ([...props.entry.name].reduce((sum, char) => sum + char.charCodeAt(0), 0) * 47) % 360);
</script>

<template>
  <span class="icon">
    <svg v-if="entry.id === TRASH" :key="gulps" class="art" :class="{ gulp: gulps }" viewBox="0 0 48 48" aria-hidden="true">
      <path class="can" d="M11 15h26l-2.2 25.2a3 3 0 0 1-3 2.8H16.2a3 3 0 0 1-3-2.8z"/>
      <path class="ribs" d="M19 20v17M24 20v17M29 20v17"/>
      <rect class="lid" x="8" y="10" width="32" height="5" rx="2.5"/>
    </svg>

<svg v-else-if="kind==='instances'" fill="#000000" viewBox="-3.2 -3.2 38.4 38.4" id="icon" xmlns="http://www.w3.org/2000/svg">
        <rect x="-3.2" y="-3.2" width="38.4" height="38.4" rx="19.2" fill="#7ed0ec" strokewidth="0"></rect>
        <path d="M20,13H12a2.0025,2.0025,0,0,0-2,2V28a2.0025,2.0025,0,0,0,2,2h8a2.0025,2.0025,0,0,0,2-2V15A2.0025,2.0025,0,0,0,20,13Zm0,2,0,3H12V15Zm0,5,0,3H12V20Zm-8,8V25h8v3Z"></path>
        <path d="M25.91,10.13a.121.121,0,0,1-.0967-.0952A10.0061,10.0061,0,0,0,17.89,2.1816,10.0025,10.0025,0,0,0,6.1858,10.0347a.1212.1212,0,0,1-.0964.0957A7.5019,7.5019,0,0,0,7.4912,25H8V23H7.4954a5.5108,5.5108,0,0,1-5.4387-6.3,5.6992,5.6992,0,0,1,4.7138-4.6606l1.0166-.1836a.1306.1306,0,0,0,.1045-.1035l.18-.9351a8.28,8.28,0,0,1,6.8469-6.7427,7.957,7.957,0,0,1,2.8471.1245,8.22,8.22,0,0,1,6.1475,6.545l.1941,1.0083a.13.13,0,0,0,.1045.1035l1.0576.1914a5.7819,5.7819,0,0,1,3.1011,1.539A5.5052,5.5052,0,0,1,24.5076,23H24v2h.5076A7.5019,7.5019,0,0,0,25.91,10.13Z"></path>
</svg>


      <svg v-else-if="kind==='buckets'" fill="#000000" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="-40.1769 -40.1769 482.1228 482.1228" xml:space="preserve">
          <g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-40.1769" y="-40.1769" width="482.1228" height="482.1228" rx="241.0614" fill="#7ed0ec" strokewidth="0"></rect></g>
          <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
          <path d="M200.884,156.658c66.744,0,120.85-22.378,120.85-49.982V49.981C321.734,22.377,267.628,0,200.884,0 S80.034,22.377,80.034,49.981v56.695C80.034,134.28,134.141,156.658,200.884,156.658z"></path>
          <path d="M200.884,244.961c66.744,0,120.85-22.378,120.85-49.981v-56.695c0-1.254-0.115-2.498-0.335-3.729 c-4.614,25.861-56.805,46.251-120.516,46.251S84.982,160.417,80.369,134.556c-0.219,1.231-0.335,2.475-0.335,3.729v56.695 C80.034,222.583,134.141,244.961,200.884,244.961z"></path>
          <path d="M315.938,371.596h-75.265v-0.331c0-5.484-4.462-9.947-9.947-9.947h-19.894v-27.285 c62.09-2.093,110.903-23.593,110.903-49.812v-56.695c0-1.255-0.115-2.498-0.335-3.73c-4.614,25.862-56.805,46.251-120.516,46.251 s-115.902-20.39-120.516-46.251c-0.219,1.232-0.335,2.475-0.335,3.73v56.695c0,26.218,48.813,47.719,110.903,49.812v27.285h-19.894 c-5.485,0-9.947,4.462-9.947,9.947v0.331H85.831c-5.485,0-9.947,4.462-9.947,9.947c0,5.485,4.462,9.948,9.947,9.948h75.265v0.331 c0,5.485,4.462,9.947,9.947,9.947h59.682c5.485,0,9.947-4.462,9.947-9.947v-0.331h75.265c5.485,0,9.947-4.462,9.947-9.948 C325.884,376.059,321.422,371.596,315.938,371.596z"></path>
          </svg>



    <svg v-else-if="kind === 'folder'" class="art" :class="{ open, gulp: gulps }" viewBox="0 0 48 48" aria-hidden="true">
      <path class="back" d="M4 11a3 3 0 0 1 3-3h10.6a3 3 0 0 1 2.1.9L22.8 12H41a3 3 0 0 1 3 3v22a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3z"/>
      <path class="paper" d="M8 14h32v20H8z"/>
      <path class="front" d="M4 18a3 3 0 0 1 3-3h34a3 3 0 0 1 3 3v19a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3z"/>
    </svg>

    <svg v-else-if="kind === 'drones'" class="art" :class="{ open, gulp: gulps }" viewBox="0 0 24 24" aria-hidden="true">
    <path class="front" d="M24,24H14V14h3.6l-4-4h-3.2l-4,4H10v4h4v2h-4v4H0V14h3.6l4-4H7V0h10v10h-0.6l4,4H24V24z M16,22h6v-6h-6V22z M2,22h6v-6H2 V22z M9,8h6V2H9V8z"></path>
    </svg>

    <svg v-else-if="kind === 'drone' " class="art" :class="{ open, gulp: gulps }" viewBox="0 0 36 36" aria-hidden="true">
        <rect class="front" x="6" y="9" width="2" height="2"></rect>
        <rect class="front" x="10" y="9" width="14" height="2"></rect>
        <rect class="front" x="6" y="17" width="2" height="2"></rect>
        <rect class="front" x="10" y="17" width="14" height="2"></rect>
        <path class="front" d="M32,5H4A2,2,0,0,0,2,7V29a2,2,0,0,0,2,2H32a2,2,0,0,0,2-2V7A2,2,0,0,0,32,5ZM4,7H32v6H4Zm0,8H32v6H4ZM4,29V23H32v6Z"></path>
        <rect class="front" x="6" y="25" width="2" height="2"></rect>
        <rect class="front" x="10" y="25" width="14" height="2"></rect>
        <rect x="0" y="0" width="36" height="36" fill-opacity="0"></rect>
    </svg>

    <svg v-else-if="kind === 'logs'" :key="gulps" class="art" :class="{ open, gulp: gulps }" viewBox="0 0 16 16" aria-hidden="true">
        <path class="front" d="M5.314 1.256a.75.75 0 01-.07 1.058L3.889 3.5l1.355 1.186a.75.75 0 11-.988 1.128l-2-1.75a.75.75 0 010-1.128l2-1.75a.75.75 0 011.058.07zM7.186 1.256a.75.75 0 00.07 1.058L8.611 3.5 7.256 4.686a.75.75 0 10.988 1.128l2-1.75a.75.75 0 000-1.128l-2-1.75a.75.75 0 00-1.058.07zM2.75 7.5a.75.75 0 000 1.5h10.5a.75.75 0 000-1.5H2.75zM2 11.25a.75.75 0 01.75-.75h10.5a.75.75 0 010 1.5H2.75a.75.75 0 01-.75-.75zM2.75 13.5a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5z"></path>
    </svg>

    <svg v-else-if="kind === 'services'" :key="gulps" class="art" :class="{ open, gulp: gulps }" viewBox="0 -64 640 640" aria-hidden="true">
        <path class="front" d="M512.1 191l-8.2 14.3c-3 5.3-9.4 7.5-15.1 5.4-11.8-4.4-22.6-10.7-32.1-18.6-4.6-3.8-5.8-10.5-2.8-15.7l8.2-14.3c-6.9-8-12.3-17.3-15.9-27.4h-16.5c-6 0-11.2-4.3-12.2-10.3-2-12-2.1-24.6 0-37.1 1-6 6.2-10.4 12.2-10.4h16.5c3.6-10.1 9-19.4 15.9-27.4l-8.2-14.3c-3-5.2-1.9-11.9 2.8-15.7 9.5-7.9 20.4-14.2 32.1-18.6 5.7-2.1 12.1.1 15.1 5.4l8.2 14.3c10.5-1.9 21.2-1.9 31.7 0L552 6.3c3-5.3 9.4-7.5 15.1-5.4 11.8 4.4 22.6 10.7 32.1 18.6 4.6 3.8 5.8 10.5 2.8 15.7l-8.2 14.3c6.9 8 12.3 17.3 15.9 27.4h16.5c6 0 11.2 4.3 12.2 10.3 2 12 2.1 24.6 0 37.1-1 6-6.2 10.4-12.2 10.4h-16.5c-3.6 10.1-9 19.4-15.9 27.4l8.2 14.3c3 5.2 1.9 11.9-2.8 15.7-9.5 7.9-20.4 14.2-32.1 18.6-5.7 2.1-12.1-.1-15.1-5.4l-8.2-14.3c-10.4 1.9-21.2 1.9-31.7 0zm-10.5-58.8c38.5 29.6 82.4-14.3 52.8-52.8-38.5-29.7-82.4 14.3-52.8 52.8zM386.3 286.1l33.7 16.8c10.1 5.8 14.5 18.1 10.5 29.1-8.9 24.2-26.4 46.4-42.6 65.8-7.4 8.9-20.2 11.1-30.3 5.3l-29.1-16.8c-16 13.7-34.6 24.6-54.9 31.7v33.6c0 11.6-8.3 21.6-19.7 23.6-24.6 4.2-50.4 4.4-75.9 0-11.5-2-20-11.9-20-23.6V418c-20.3-7.2-38.9-18-54.9-31.7L74 403c-10 5.8-22.9 3.6-30.3-5.3-16.2-19.4-33.3-41.6-42.2-65.7-4-10.9.4-23.2 10.5-29.1l33.3-16.8c-3.9-20.9-3.9-42.4 0-63.4L12 205.8c-10.1-5.8-14.6-18.1-10.5-29 8.9-24.2 26-46.4 42.2-65.8 7.4-8.9 20.2-11.1 30.3-5.3l29.1 16.8c16-13.7 34.6-24.6 54.9-31.7V57.1c0-11.5 8.2-21.5 19.6-23.5 24.6-4.2 50.5-4.4 76-.1 11.5 2 20 11.9 20 23.6v33.6c20.3 7.2 38.9 18 54.9 31.7l29.1-16.8c10-5.8 22.9-3.6 30.3 5.3 16.2 19.4 33.2 41.6 42.1 65.8 4 10.9.1 23.2-10 29.1l-33.7 16.8c3.9 21 3.9 42.5 0 63.5zm-117.6 21.1c59.2-77-28.7-164.9-105.7-105.7-59.2 77 28.7 164.9 105.7 105.7zm243.4 182.7l-8.2 14.3c-3 5.3-9.4 7.5-15.1 5.4-11.8-4.4-22.6-10.7-32.1-18.6-4.6-3.8-5.8-10.5-2.8-15.7l8.2-14.3c-6.9-8-12.3-17.3-15.9-27.4h-16.5c-6 0-11.2-4.3-12.2-10.3-2-12-2.1-24.6 0-37.1 1-6 6.2-10.4 12.2-10.4h16.5c3.6-10.1 9-19.4 15.9-27.4l-8.2-14.3c-3-5.2-1.9-11.9 2.8-15.7 9.5-7.9 20.4-14.2 32.1-18.6 5.7-2.1 12.1.1 15.1 5.4l8.2 14.3c10.5-1.9 21.2-1.9 31.7 0l8.2-14.3c3-5.3 9.4-7.5 15.1-5.4 11.8 4.4 22.6 10.7 32.1 18.6 4.6 3.8 5.8 10.5 2.8 15.7l-8.2 14.3c6.9 8 12.3 17.3 15.9 27.4h16.5c6 0 11.2 4.3 12.2 10.3 2 12 2.1 24.6 0 37.1-1 6-6.2 10.4-12.2 10.4h-16.5c-3.6 10.1-9 19.4-15.9 27.4l8.2 14.3c3 5.2 1.9 11.9-2.8 15.7-9.5 7.9-20.4 14.2-32.1 18.6-5.7 2.1-12.1-.1-15.1-5.4l-8.2-14.3c-10.4 1.9-21.2 1.9-31.7 0zM501.6 431c38.5 29.6 82.4-14.3 52.8-52.8-38.5-29.6-82.4 14.3-52.8 52.8z"></path>
    </svg>

    <svg v-else-if="kind === 'service'" :key="gulps" class="art" :class="{ open, gulp: gulps }" viewBox="0 0 48 48" aria-hidden="true">
        <path class="front" d="M29.054,19.871h-1.319c-0.228-0.736-0.522-1.441-0.881-2.109l0.938-0.938c1.09-1.09,1.09-2.859,0-3.951l-1.005-1.002 c-0.522-0.525-1.233-0.818-1.975-0.818l0,0c-0.742,0-1.451,0.293-1.978,0.818l-0.938,0.938c-0.668-0.357-1.373-0.654-2.109-0.881 v-1.32c0-1.543-1.25-2.793-2.793-2.793h-1.42c-1.543,0-2.793,1.25-2.793,2.793v1.32c-0.736,0.227-1.441,0.523-2.109,0.881 l-0.938-0.938c-1.092-1.092-2.861-1.092-3.951,0l-1.004,1.002c-1.09,1.09-1.09,2.859,0,3.949l0.938,0.938 c-0.354,0.67-0.651,1.375-0.879,2.111H3.521c-1.543,0-2.793,1.251-2.793,2.792v1.42c0,1.541,1.25,2.793,2.793,2.793h1.319 c0.228,0.735,0.523,1.44,0.879,2.108L4.78,29.923c-1.09,1.092-1.09,2.858,0,3.951l1.004,1.004c0.523,0.522,1.234,0.817,1.975,0.817 l0,0c0.74,0,1.451-0.295,1.976-0.817l0.938-0.938c0.668,0.355,1.373,0.652,2.109,0.879v1.32c0,1.543,1.25,2.793,2.793,2.793h1.42 c1.543,0,2.793-1.25,2.793-2.793v-1.32c0.736-0.227,1.441-0.522,2.109-0.879l0.939,0.938c0.521,0.522,1.232,0.817,1.975,0.817 c0.74,0,1.451-0.295,1.975-0.817l1.004-1.004c1.09-1.091,1.09-2.859-0.002-3.949l-0.938-0.938c0.357-0.67,0.654-1.375,0.881-2.11 h1.32c1.543,0,2.793-1.252,2.793-2.793v-1.42C31.847,21.122,30.597,19.871,29.054,19.871z M16.286,29.757 c-3.52,0-6.383-2.863-6.383-6.383c0-3.521,2.863-6.384,6.383-6.384c3.521,0,6.385,2.864,6.385,6.384 C22.671,26.894,19.808,29.757,16.286,29.757z M37.124,4.648h-0.508c-0.088-0.281-0.203-0.555-0.34-0.812l0.361-0.361 c0.42-0.422,0.42-1.102,0-1.523l-0.387-0.387c-0.203-0.203-0.479-0.315-0.764-0.315l0,0c-0.285,0-0.561,0.112-0.762,0.315 l-0.363,0.359c-0.256-0.137-0.525-0.25-0.812-0.338v-0.51C33.55,0.48,33.068,0,32.472,0h-0.547c-0.596,0-1.076,0.48-1.076,1.076 v0.51c-0.283,0.088-0.557,0.201-0.813,0.338l-0.36-0.359c-0.422-0.422-1.104-0.422-1.524,0l-0.386,0.384 c-0.422,0.422-0.422,1.104,0,1.525l0.361,0.361c-0.14,0.258-0.255,0.531-0.341,0.812h-0.51c-0.597,0-1.076,0.484-1.076,1.078v0.547 c0,0.596,0.479,1.078,1.076,1.078h0.51c0.086,0.283,0.201,0.557,0.341,0.814l-0.363,0.361c-0.42,0.42-0.42,1.102,0,1.522 l0.388,0.388c0.203,0.202,0.478,0.315,0.765,0.315l0,0c0.284,0,0.559-0.113,0.762-0.315l0.36-0.361 c0.259,0.139,0.529,0.252,0.814,0.34v0.508c0,0.596,0.479,1.078,1.075,1.078h0.547c0.597,0,1.078-0.482,1.078-1.078v-0.506 c0.283-0.088,0.558-0.201,0.812-0.34l0.363,0.361c0.203,0.202,0.477,0.315,0.762,0.315s0.559-0.113,0.762-0.315l0.387-0.388 c0.42-0.42,0.42-1.104,0-1.522l-0.359-0.361c0.139-0.258,0.252-0.531,0.34-0.814h0.51c0.596,0,1.076-0.482,1.076-1.078V5.726 C38.202,5.133,37.72,4.648,37.124,4.648z M32.2,8.463c-1.357,0-2.461-1.104-2.461-2.463c0-1.357,1.104-2.461,2.461-2.461 S34.663,4.643,34.663,6C34.663,7.359,33.558,8.463,32.2,8.463z"></path>
    </svg>

    <svg v-else-if="kind === 'eventlog'" :key="gulps" class="art" :class="{ open, gulp: gulps }" viewBox="0 0 16 16" aria-hidden="true">
    <path d="M5.314 1.256a.75.75 0 01-.07 1.058L3.889 3.5l1.355 1.186a.75.75 0 11-.988 1.128l-2-1.75a.75.75 0 010-1.128l2-1.75a.75.75 0 011.058.07zM7.186 1.256a.75.75 0 00.07 1.058L8.611 3.5 7.256 4.686a.75.75 0 10.988 1.128l2-1.75a.75.75 0 000-1.128l-2-1.75a.75.75 0 00-1.058.07zM2.75 7.5a.75.75 0 000 1.5h10.5a.75.75 0 000-1.5H2.75zM2 11.25a.75.75 0 01.75-.75h10.5a.75.75 0 010 1.5H2.75a.75.75 0 01-.75-.75zM2.75 13.5a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5z"></path>
    </svg>



    <span v-else-if="kind === 'image'" class="photo" :style="{ '--hue': hue }">
      <img v-if="entry.kind === 'file' && entry.url" :src="entry.url" alt="" draggable="false"/>
      <svg v-else viewBox="0 0 40 30" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <circle cx="29" cy="9" r="4" fill="rgb(255 255 255 / 0.8)"/>
        <path d="M0 30V20l10-8 8 6 9-8 13 11v9z" fill="rgb(0 0 0 / 0.25)"/>
        <path d="M0 30v-4l12-6 10 5 8-3 10 5v3z" fill="rgb(0 0 0 / 0.2)"/>
      </svg>
    </span>

    <svg v-else class="art" viewBox="0 0 48 48" aria-hidden="true">
      <path class="page" d="M12 4h17l9 9v29a2 2 0 0 1-2 2H12a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
      <path class="page" d="M29 4v7a2 2 0 0 0 2 2h7"/>
      <path v-if="kind === 'spreadsheet'" class="mark" d="M15 16h18v10H15zM15 21h18M21 16v10M27 16v10"/>
      <path v-else-if="kind === 'audio'" class="mark" d="M22 25V15l7-2v10M22 25a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM29 23a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
      <path v-else-if="kind === 'video'" class="mark filled" d="M20 14.5v10l8.5-5z"/>
      <path v-else-if="kind === 'archive'" class="mark" d="M24 4v3M24 10v3M24 16v3M22 22h4v4h-4z"/>
      <path v-else class="mark" d="M15 16h9M15 20h16M15 24h12"/>
      <rect x="6" y="29" width="28" height="11" rx="3" :fill="KINDS[kind].color"/>
      <text x="20" y="37.1" text-anchor="middle">{{ badge }}</text>
    </svg>
  </span>
</template>

<style scoped>
.icon {
    display:     grid;
    place-items: center;
    width:       100%;
    height:      100%;
}

.art {
    width:    100%;
    height:   100%;
    overflow: visible;
}

/* Folders: a darker back, a sheet that shows when it opens, a front flap that tips forward. */
.back {
    fill: #4a8fe7;
}

.paper {
    fill:       #fff;
    opacity:    0;
    transition: opacity 0.15s;
}

.front {
    fill:             #5c7599;
    stroke:           rgb(255 255 255 / 0);
    stroke-width:     0.3;
    transform-box:    fill-box;
    transform-origin: 50% 100%;
    transition:       transform 0.22s cubic-bezier(0.3, 1.4, 0.5, 1);
}

.open .front {
    transform: perspective(60px) rotateX(-26deg);
}

.open .paper {
    opacity: 0.95;
}

.can {
    fill:         color-mix(in srgb, currentColor 14%, Canvas);
    stroke:       color-mix(in srgb, currentColor 40%, transparent);
    stroke-width: 1.4;
}

.ribs {
    stroke:         color-mix(in srgb, currentColor 30%, transparent);
    stroke-width:   1.4;
    stroke-linecap: round;
}

.lid {
    fill: color-mix(in srgb, currentColor 45%, Canvas);
}

/* It took something: a gulp. */
.gulp {
    animation: gulp 0.42s cubic-bezier(0.3, 1.6, 0.5, 1);
}

@keyframes gulp {
    40% {
        scale: 1.14;
    }
}

/* Pages: paper that follows the theme, a mark of the kind, a coloured badge. */
.page {
    fill:            color-mix(in srgb, currentColor 3%, Canvas);
    stroke:          color-mix(in srgb, currentColor 28%, transparent);
    stroke-width:    1.2;
    stroke-linejoin: round;
}

.mark {
    fill:            none;
    stroke:          color-mix(in srgb, currentColor 26%, transparent);
    stroke-width:    1.6;
    stroke-linecap:  round;
    stroke-linejoin: round;
}

.mark.filled {
    fill: color-mix(in srgb, currentColor 26%, transparent);
}

text {
    fill:           #fff;
    font:           700 6.6px system-ui, sans-serif;
    letter-spacing: 0.03em;
}

/* A photo shows itself: a 4:3 print with a white border. */
.photo {
    overflow:      hidden;
    width:         92%;
    aspect-ratio:  4 / 3;
    box-sizing:    border-box;
    border:        max(1.5px, 0.06em) solid #fff;
    border-radius: 4px;
    background:    linear-gradient(170deg, hsl(var(--hue) 80% 74%), hsl(calc(var(--hue) + 40) 60% 42%));
    box-shadow:    0 1px 3px rgb(0 0 0 / 0.3);
}

.photo img,
.photo svg {
    display:    block;
    width:      100%;
    height:     100%;
    object-fit: cover;
}

@media (prefers-reduced-motion: reduce) {
    .front,
    .paper {
        transition: none;
    }

    .gulp {
        animation: none;
    }
}
</style>
