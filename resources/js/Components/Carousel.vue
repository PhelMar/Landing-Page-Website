<template>
    <div
        class="relative max-w-4xl mx-auto overflow-hidden mb-3"
        @mouseenter="isPaused = true"
        @mouseleave="isPaused = false"
    >
        <transition :name="direction" mode="out-in">
            <img
                :key="images[current]"
                :src="images[current]"
                class="w-full aspect-video object-cover rounded-xl shadow-lg"
            />
        </transition>

        <!-- arrows -->
        <button
            @click="prev"
            class="absolute left-3 top-1/2 -translate-y-1/2 bg-white/70 hover:bg-white text-gray-800 p-2 rounded-full shadow z-10"
        >
            ‹
        </button>
        <button
            @click="next"
            class="absolute right-3 top-1/2 -translate-y-1/2 bg-white/70 hover:bg-white text-gray-800 p-2 rounded-full shadow z-10"
        >
            ›
        </button>

        <!-- dots -->
        <div class="flex justify-center mt-3 space-x-2">
            <span
                v-for="(img, i) in images"
                :key="i"
                @click="goTo(i)"
                :class="[
                    current === i
                        ? 'bg-yellow-500 w-3 h-3'
                        : 'bg-gray-300 w-2 h-2 hover:bg-gray-400',
                    'rounded-full cursor-pointer transition',
                ]"
            ></span>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from "vue";

const props = defineProps({ images: Array });
const current = ref(0);
const direction = ref("slide-left");
const isPaused = ref(false);
let interval = null;

function next() {
    direction.value = "slide-left";
    current.value = (current.value + 1) % props.images.length;
}
function prev() {
    direction.value = "slide-right";
    current.value =
        (current.value - 1 + props.images.length) % props.images.length;
}
function goTo(i) {
    direction.value = i > current.value ? "slide-left" : "slide-right";
    current.value = i;
}

onMounted(() => {
    interval = setInterval(() => {
        if (!isPaused.value) {
            next();
        }
    }, 4000); // autoplay speed
});

onBeforeUnmount(() => {
    clearInterval(interval);
});
</script>

<style>
.slide-left-enter-active,
.slide-right-enter-active,
.slide-left-leave-active,
.slide-right-leave-active {
    transition: transform 0.4s ease, opacity 0.4s ease;
}
.slide-left-enter-from {
    transform: translateX(100%);
    opacity: 0;
}
.slide-left-leave-to {
    transform: translateX(-100%);
    opacity: 0;
}
.slide-right-enter-from {
    transform: translateX(-100%);
    opacity: 0;
}
.slide-right-leave-to {
    transform: translateX(100%);
    opacity: 0;
}
</style>
