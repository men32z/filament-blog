<template>
  <BlogLayout :title="blogTitle" :description="blogDescription">
    <div class="blog-index">

      <!-- Header -->
      <header class="blog-header">
        <h1>{{ blogTitle }}</h1>
        <p v-if="blogDescription">{{ blogDescription }}</p>
      </header>

      <!-- Filters bar -->
      <div class="blog-filters">
        <input
          v-model="search"
          type="search"
          placeholder="Search posts…"
          @keyup.enter="applyFilters"
        />
        <select v-if="categoriesEnabled" v-model="selectedCategory" @change="applyFilters">
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.slug">
            {{ cat.name }} ({{ cat.posts_count }})
          </option>
        </select>
      </div>

      <!-- Tag cloud -->
      <div v-if="tagsEnabled && tags.length" class="blog-tags">
        <Link
          v-for="tag in tags"
          :key="tag.id"
          :href="route('filament-blog.web.tag', tag.slug)"
          class="tag-pill"
          :class="{ active: filters.tag === tag.slug }"
        >
          #{{ tag.name }}
        </Link>
      </div>

      <!-- Posts grid -->
      <div v-if="posts.data.length" class="posts-grid">
        <PostCard
          v-for="post in posts.data"
          :key="post.id"
          :post="post"
          :show-author="showAuthor"
          :show-published-date="showPublishedDate"
        />
      </div>
      <p v-else class="empty-state">No posts found.</p>

      <!-- Pagination -->
      <Pagination :links="posts.links" />
    </div>
  </BlogLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import BlogLayout from '@/Layouts/BlogLayout.vue'
import PostCard from '@/Components/Blog/PostCard.vue'
import Pagination from '@/Components/Blog/Pagination.vue'

const props = defineProps({
  posts:              Object,
  categories:         Array,
  tags:               Array,
  filters:            Object,
  blogTitle:          String,
  blogDescription:    String,
  categoriesEnabled:  Boolean,
  tagsEnabled:        Boolean,
  showAuthor:         Boolean,
  showPublishedDate:  Boolean,
})

const search          = ref(props.filters?.search ?? '')
const selectedCategory = ref(props.filters?.category ?? '')

function applyFilters() {
  router.get(
    route('filament-blog.web.index'),
    {
      search:   search.value || undefined,
      category: selectedCategory.value || undefined,
    },
    { preserveState: true, replace: true }
  )
}
</script>
