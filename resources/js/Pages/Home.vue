<template>
    <AppLayout
        :initialNews="newsPosts"
        :initialCareer="careerPosts"
        v-slot="{
            newsPostsLocal,
            careerPostsLocal,
            fetchNewsPage,
            fetchCareerPage,
        }"
    >
        <Carousel :images="sampleImages" />

        <!--News Article -->
        <div v-if="newsPostsLocal.data.length > 0">
            <h1 class="text-2xl font-bold mb-6">News</h1>
            <NewsArticle :posts="newsPostsLocal" @page-change="fetchNewsPage" />
        </div>

        <!-- Divider -->
        <hr class="my-10 border-green-800 border-2" />

        <!--Career Article -->
        <div v-if="careerPostsLocal.data.length > 0">
            <h1 class="text-2xl font-bold mt-12 mb-6">Announcement</h1>
            <CareerArticle
                :posts="careerPostsLocal"
                @page-change="fetchCareerPage"
            />
        </div>
    </AppLayout>
</template>

<script>
import AppLayout from "../Layouts/AppLayout.vue";
import NewsArticle from "../Components/NewsArticle.vue";
import CareerArticle from "../Components/CareerArticle.vue";
import Carousel from "../Components/Carousel.vue";

export default {
    props: {
        newsPosts: Object,
        careerPosts: Object,
    },
    components: { AppLayout, NewsArticle, CareerArticle, Carousel },
    data() {
        return {
            sampleImages: [
                "https://images.unsplash.com/photo-1508780709619-79562169bc64?w=800",
                "https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?w=800",
                "https://images.unsplash.com/photo-1541696432-82c6da8ce7bf?w=800",
                "https://images.unsplash.com/photo-1496449903671-47c686dc86a8?w=800",
                "https://images.unsplash.com/photo-1593642532973-d31b6557fa68?w=800",
            ],
        };
    },
};
</script>
