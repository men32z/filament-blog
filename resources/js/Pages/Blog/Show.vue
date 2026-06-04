<template>
  <BlogLayout :title="post.title">

    <article class="blog-post">

      <!-- Hero image -->
      <img
        v-if="post.featured_image"
        :src="`/storage/${post.featured_image}`"
        :alt="post.title"
        class="post-hero"
      />

      <!-- Header -->
      <header class="post-header">
        <div class="post-meta">
          <Link
            v-if="post.category"
            :href="route('filament-blog.web.category', post.category.slug)"
            class="post-category"
          >
            {{ post.category.name }}
          </Link>

          <span v-if="showPublishedDate" class="post-date">
            {{ formatDate(post.published_at) }}
          </span>

          <span v-if="showAuthor && post.author" class="post-author">
            by {{ post.author.name }}
          </span>
        </div>

        <h1 class="post-title">{{ post.title }}</h1>

        <p v-if="post.excerpt" class="post-excerpt">{{ post.excerpt }}</p>
      </header>

      <!-- Body -->
      <div class="post-content" v-html="post.content" />

      <!-- Tags -->
      <footer v-if="post.tags?.length" class="post-footer">
        <span class="tags-label">Tags:</span>
        <Link
          v-for="tag in post.tags"
          :key="tag.id"
          :href="route('filament-blog.web.tag', tag.slug)"
          class="tag-pill"
        >
          #{{ tag.name }}
        </Link>
      </footer>
    </article>

    <!-- Related posts -->
    <section v-if="related.length" class="related-posts">
      <h2>More Posts</h2>
      <div class="posts-grid">
        <PostCard
          v-for="p in related"
          :key="p.id"
          :post="p"
          :show-author="showAuthor"
          :show-published-date="showPublishedDate"
        />
      </div>
    </section>

  </BlogLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import BlogLayout from '@/Layouts/BlogLayout.vue'
import PostCard from '@/Components/Blog/PostCard.vue'

const props = defineProps({
  post:              Object,
  related:           Array,
  blogTitle:         String,
  showAuthor:        Boolean,
  showPublishedDate: Boolean,
})

function formatDate(dateStr) {
  if (!dateStr) return ''
  return new Date(dateStr).toLocaleDateString(undefined, {
    year: 'month', month: 'long', day: 'numeric',
  })
}
</script>
