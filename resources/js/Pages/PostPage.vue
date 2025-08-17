<template>
    <AppLayout>
        <template #default>
            <div class="max-w-5xl mx-auto px-4 py-6 space-y-6">
                <!-- Title -->
                <h1
                    class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 animate-fadeIn"
                >
                    {{ post.post_title }}
                </h1>

                <!-- Date -->
                <p class="text-gray-400 text-sm sm:text-base">
                    {{
                        new Date(post.created_at).toLocaleDateString("en-US", {
                            year: "numeric",
                            month: "long",
                            day: "numeric",
                        })
                    }}
                </p>

                <!-- Featured Image -->
                <div
                    v-if="post.post_img.length"
                    class="overflow-hidden rounded-lg shadow-lg"
                >
                    <img
                        :src="`/storage/post_folder/${post.post_img[0]}`"
                        class="w-full h-auto max-h-96 object-cover hover:scale-105 transition-transform duration-500"
                        alt="Featured Image"
                    />
                </div>

                <!-- Description -->
                <div
                    class="text-gray-700 text-base sm:text-lg leading-relaxed animate-fadeIn delay-200"
                >
                    {{ post.post_desc }}
                </div>

                <!-- Image Gallery -->
                <div
                    v-if="post.post_img.length > 1"
                    class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4"
                >
                    <div
                        v-for="(img, index) in post.post_img.slice(1)"
                        :key="index"
                        class="overflow-hidden rounded-lg shadow hover:scale-105 transition-transform duration-500"
                    >
                        <img
                            :src="`/storage/post_folder/${img}`"
                            class="w-full h-48 sm:h-60 md:h-48 object-cover"
                            alt="Gallery Image"
                        />
                    </div>
                </div>
            </div>
        </template>
    </AppLayout>
</template>

<script>
import AppLayout from "../Layouts/AppLayout.vue";

export default {
    props: {
        post: Object,
    },
    components: { AppLayout },
};
</script>

<style>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fadeIn {
    animation: fadeIn 0.5s ease forwards;
}

.animate-fadeIn.delay-200 {
    animation-delay: 0.2s;
}
</style>
