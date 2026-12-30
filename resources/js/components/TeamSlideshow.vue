<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({ photos: { type: Array, required: true } });

const index = ref(0);
const paused = ref(false);
const photo = computed(() => props.photos[index.value]);
let timer;

const move = (step) => {
    index.value = (index.value + step + props.photos.length) % props.photos.length;
};

onMounted(() => {
    if (props.photos.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    timer = setInterval(() => {
        if (!paused.value) {
            move(1);
        }
    }, 5000);
});

onBeforeUnmount(() => clearInterval(timer));
</script>

<template>
    <figure
        class="team-slideshow"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        @focusin="paused = true"
        @focusout="paused = false"
    >
        <div class="team-slide">
            <img :src="$url(photo.image)" :alt="photo.caption" />
            <template v-if="photos.length > 1">
                <span class="team-slide-count">{{ index + 1 }} / {{ photos.length }}</span>
                <button type="button" class="team-slide-prev" aria-label="Previous photo" @click="move(-1)">&lsaquo;</button>
                <button type="button" class="team-slide-next" aria-label="Next photo" @click="move(1)">&rsaquo;</button>
            </template>
        </div>
        <figcaption>{{ photo.caption }} ({{ photo.year }})</figcaption>
    </figure>
</template>
