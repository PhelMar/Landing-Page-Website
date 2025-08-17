<template>
    <div>
        <div class="grid md:grid-cols-3 gap-3 justify-center">
            <div
                v-for="post in posts.data"
                :key="post.id"
                class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col max-w-md mx-auto"
            >
                <img
                    v-if="post.post_img[0]"
                    :src="`/storage/post_folder/${post.post_img[0]}`"
                    class="w-full h-48 object-cover hover:scale-105 transition-transform"
                />
                <div class="p-4 flex flex-col flex-1">
                    <h2 class="font-bold text-xl mb-2">
                        {{ post.post_title }}
                    </h2>
                    <p class="text-gray-400 text-sm mb-2">
                        {{
                            new Date(post.created_at).toLocaleDateString(
                                "en-US",
                                {
                                    year: "numeric",
                                    month: "long",
                                    day: "numeric",
                                }
                            )
                        }}
                    </p>
                    <p class="text-gray-700 mb-4 flex-1">
                        {{ post.post_desc.substring(0, 120) }}...
                    </p>
                    <Link
                        :href="`/posts/${post.id}`"
                        class="mt-auto text-yellow-500 hover:text-yellow-600 font-semibold"
                    >
                        Read More →
                    </Link>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div
            v-if="posts.last_page > 1"
            class="mt-6 flex justify-center items-center space-x-2 flex-wrap"
        >
            <!-- First Page -->
            <button
                :disabled="posts.current_page === 1"
                @click="$emit('page-change', 1)"
                class="px-3 py-1 border rounded hover:bg-yellow-100 disabled:opacity-50"
            >
                First
            </button>

            <!-- Prev Page -->
            <button
                :disabled="posts.current_page === 1"
                @click="$emit('page-change', posts.current_page - 1)"
                class="px-3 py-1 border rounded hover:bg-yellow-100 disabled:opacity-50"
            >
                Prev
            </button>

            <!-- Page Numbers -->
            <button
                v-for="page in posts.last_page"
                :key="page"
                @click="$emit('page-change', page)"
                :class="
                    page === posts.current_page
                        ? 'px-3 py-1 border rounded bg-yellow-500 text-white'
                        : 'px-3 py-1 border rounded hover:bg-yellow-100'
                "
            >
                {{ page }}
            </button>

            <!-- Next Page -->
            <button
                :disabled="posts.current_page === posts.last_page"
                @click="$emit('page-change', posts.current_page + 1)"
                class="px-3 py-1 border rounded hover:bg-yellow-100 disabled:opacity-50"
            >
                Next
            </button>

            <!-- Last Page -->
            <button
                :disabled="posts.current_page === posts.last_page"
                @click="$emit('page-change', posts.last_page)"
                class="px-3 py-1 border rounded hover:bg-yellow-100 disabled:opacity-50"
            >
                Last
            </button>
        </div>
    </div>
</template>

<script>
import { Link } from "@inertiajs/vue3";
export default {
    components: { Link },
    props: {
        posts: Object,
    },
};
</script>
