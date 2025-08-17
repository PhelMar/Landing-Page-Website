<template>
    <div>
        <!-- single root wrapper -->

        <!-- Mobile Sidebar Overlay -->
        <transition name="fade">
            <div
                v-if="mobileMenuOpen"
                class="fixed inset-0 bg-black/30 z-40 md:hidden"
                @click="$emit('update:mobileMenuOpen', false)"
            ></div>
        </transition>

        <!-- Mobile Sidebar -->
        <transition name="slide">
            <aside
                v-show="mobileMenuOpen"
                class="fixed inset-y-0 left-0 w-72 bg-yellow-600/90 z-50 p-6 md:hidden shadow-xl flex flex-col rounded-r-2xl"
            >
                <!-- Close Button -->
                <button
                    @click="$emit('update:mobileMenuOpen', false)"
                    class="self-end text-white text-2xl font-bold focus:outline-none p-2 rounded-full hover:bg-black/20 transition"
                >
                    ✕
                </button>

                <!-- Mobile Search -->
                <div class="mt-6 relative">
                    <input
                        type="text"
                        v-model="searchQuery"
                        placeholder="Search News & Career..."
                        class="w-full border border-gray-300 rounded-lg px-10 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                    />
                    <span
                        class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"
                        v-if="!searchQuery"
                    >
                        🔍
                    </span>
                </div>

                <!-- Navigation -->
                <nav class="mt-6 flex flex-col space-y-4">
                    <Link
                        href="/"
                        class="text-white hover:underline text-lg font-medium drop-shadow-md"
                        >Home</Link
                    >
                    <Link
                        href="/posts"
                        class="text-white hover:underline text-lg font-medium drop-shadow-md"
                        >Posts</Link
                    >
                    <Link
                        href="/about"
                        class="text-white hover:underline text-lg font-medium drop-shadow-md"
                        >About</Link
                    >
                    <Link
                        href="/contact"
                        class="text-white hover:underline text-lg font-medium drop-shadow-md"
                        >Contact</Link
                    >
                </nav>
            </aside>
        </transition>
    </div>
</template>

<script>
import { ref, watch } from "vue";
import debounce from "lodash/debounce";
import axios from "axios";
import { Link } from "@inertiajs/vue3";

export default {
    components: { Link },
    props: {
        mobileMenuOpen: { type: Boolean, default: false },
    },
    emits: ["update:mobileMenuOpen", "updateNews", "updateCareer", "search"], // added 'search'
    setup(props, { emit }) {
        const searchQuery = ref("");

        const onSearch = debounce(() => {
            if (!searchQuery.value) {
                // If search is empty, reset to initial data
                emit("updateNews", props.initialNews);
                emit("updateCareer", props.initialCareer);
                return;
            }

            // Otherwise, perform search
            emit("search", searchQuery.value);
            axios
                .get("/home/search", { params: { q: searchQuery.value } })
                .then((res) => {
                    emit("updateNews", res.data.news);
                    emit("updateCareer", res.data.career);
                })
                .catch((err) => console.error("Search error:", err));
        }, 500);

        // Watch the search input
        watch(searchQuery, () => {
            onSearch();
        });

        // Watch sidebar open/close
        watch(
            () => props.mobileMenuOpen,
            (newVal) => {
                if (!newVal) {
                    searchQuery.value = "";
                    emit("updateNews", props.initialNews);
                    emit("updateCareer", props.initialCareer);
                }
            }
        );

        return { searchQuery };
    },
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
.fade-enter-to,
.fade-leave-from {
    opacity: 1;
}

.slide-enter-active,
.slide-leave-active {
    transition: transform 0.4s ease, opacity 0.4s ease;
}
.slide-enter-from,
.slide-leave-to {
    transform: translateX(-100%);
    opacity: 0;
}
.slide-enter-to,
.slide-leave-from {
    transform: translateX(0);
    opacity: 1;
}
</style>
