<template>
    <div class="min-h-screen flex flex-col md:flex-row">
        <div class="flex-1 flex flex-col">
            <Header
                :mobileMenuOpen="mobileMenuOpen"
                @update:mobileMenuOpen="mobileMenuOpen = $event"
                @search="onSearch"
            />

            <main class="flex-1 p-6">
                <slot
                    :newsPostsLocal="newsPostsLocal"
                    :careerPostsLocal="careerPostsLocal"
                    :fetchNewsPage="fetchNewsPage"
                    :fetchCareerPage="fetchCareerPage"
                />
            </main>

            <Footer />

            <Sidebar
                :mobileMenuOpen="mobileMenuOpen"
                @update:mobileMenuOpen="mobileMenuOpen = $event"
                @search="onSearch"
            />
        </div>
    </div>
</template>

<script>
import { ref } from "vue";
import Header from "./Header.vue";
import Footer from "./Footer.vue";
import Sidebar from "./Sidebar.vue";
import axios from "axios";

export default {
    props: {
        initialNews: { type: Object, required: true },
        initialCareer: { type: Object, required: true },
    },
    components: { Header, Footer, Sidebar },
    setup(props) {
        const mobileMenuOpen = ref(false);

        // Reactive local states
        const newsPostsLocal = ref(props.initialNews || { data: [] });
        const careerPostsLocal = ref(props.initialCareer || { data: [] });

        // Fetch page for News
        const fetchNewsPage = (page = 1) => {
            axios.get(`/home/news-page/${page}`).then((res) => {
                newsPostsLocal.value = res.data;
            });
        };

        // Fetch page for Career
        const fetchCareerPage = (page = 1) => {
            axios.get(`/home/career-page/${page}`).then((res) => {
                careerPostsLocal.value = res.data;
            });
        };

        // Global search
        const onSearch = (query) => {
            axios.get("/home/search", { params: { q: query } }).then((res) => {
                newsPostsLocal.value = res.data.news;
                careerPostsLocal.value = res.data.career;
            });
        };

        return {
            mobileMenuOpen,
            newsPostsLocal,
            careerPostsLocal,
            fetchNewsPage,
            fetchCareerPage,
            onSearch,
        };
    },
};
</script>
