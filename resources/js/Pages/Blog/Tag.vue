<template>
  <BlogLayout :title="`#${tag.name} — ${blogTitle}`">
    <div class="blog-index">

      <header class="blog-header">
        <nav class="breadcrumb">
          <Link :href="route('filament-blog.web.index')">{{ blogTitle }}</Link>
          <span>&rsaquo;</span>
          <span>#{{ tag.name }}</span>
        </nav>
        <h1>#{{ tag.name }}</h1>
      </header>

      <div v-if="posts.data.length" class="posts-grid">
        <PostCard
          v-for="post in posts.data"
          :key="post.id"
          :post="post"
          :show-author="showAuthor"
          :show-published-date="showPublishedDate"
        />
      </div>
      <p v-else class="empty-state">No posts with this tag yet.</p>

      <Pagination :links="posts.links" />
    </div>
  </BlogLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import BlogLayout from '@/Layouts/BlogLayout.vue'
import PostCard from '@/Components/Blog/PostCard.vue'
import Pagination from '@/Components/Blog/Pagination.vue'

defineProps({
  tag:               Object,
  posts:             Object,
  categories:        Array,
  tags:              Array,
  blogTitle:         String,
  showAuthor:        Boolean,
  showPublishedDate: Boolean,
})
</script>
