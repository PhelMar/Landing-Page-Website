<template>
    <header
        class="bg-white shadow px-6 py-4 flex items-center justify-between md:justify-start sticky top-0 z-50"
    >
        <!-- Logo -->
        <div class="flex items-center space-x-3">
            <img :src="School_Logo" alt="School Logo" class="h-10 w-auto" />
            <span class="text-2xl font-bold">DDOSC</span>
        </div>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex ml-6 space-x-4">
            <Link
                href="/"
                class="text-gray-700 hover:text-yellow-600 font-medium transition"
                >Home</Link
            >
            <Link
                href="/posts"
                class="text-gray-700 hover:text-yellow-600 font-medium transition"
                >Posts</Link
            >
            <Link
                href="/about"
                class="text-gray-700 hover:text-yellow-600 font-medium transition"
                >About</Link
            >
            <Link
                href="/contact"
                class="text-gray-700 hover:text-yellow-600 font-medium transition"
                >Contact</Link
            >
        </nav>

        <!-- Desktop Search -->
        <div class="hidden md:flex ml-auto relative">
            <input
                v-model="searchQuery"
                type="text"
                placeholder="Search..."
                class="border border-gray-300 rounded-lg px-10 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                @input="emitSearch"
            />
            <span
                v-if="!searchQuery"
                class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"
                >🔍</span
            >
        </div>

        <!-- Mobile Menu Button -->
        <div class="md:hidden ml-auto">
            <button
                @click="$emit('update:mobileMenuOpen', !mobileMenuOpen)"
                class="text-2xl"
            >
                ☰
            </button>
        </div>
    </header>
</template>

<script>
import School_Logo from "../../assets/ddosc-logo/DDOSC-Logo.png";
import { ref, watch } from "vue";
import debounce from "lodash/debounce";
import { Link } from "@inertiajs/vue3";

export default {
    components: { Link },
    props: {
        mobileMenuOpen: { type: Boolean, default: false },
    },
    emits: ["update:mobileMenuOpen", "search"],
    data() {
        return {
            School_Logo,
        };
    },
    setup(props, { emit }) {
        const searchQuery = ref("");

        const emitSearch = debounce(() => {
            emit("search", searchQuery.value);
        }, 500);

        watch(searchQuery, emitSearch);

        return { searchQuery, emitSearch };
    },
};
</script>
