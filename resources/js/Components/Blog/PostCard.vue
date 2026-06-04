<template>
  <article class="post-card">
    <Link :href="route('filament-blog.web.show', post.slug)">
      <img
        v-if="post.featured_image"
        :src="`/storage/${post.featured_image}`"
        :alt="post.title"
        class="post-card-image"
        loading="lazy"
      />
      <div class="post-card-body">
        <div class="post-card-meta">
          <span v-if="post.category" class="post-card-category">{{ post.category.name }}</span>
          <span v-if="showPublishedDate && post.published_at" class="post-card-date">
            {{ formatDate(post.published_at) }}
          </span>
        </div>
        <h2 class="post-card-title">{{ post.title }}</h2>
        <p v-if="post.excerpt" class="post-card-excerpt">{{ post.excerpt }}</p>
        <span v-if="showAuthor && post.author" class="post-card-author">
          {{ post.author.name }}
        </span>
      </div>
    </Link>
  </article>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  post:              Object,
  showAuthor:        { type: Boolean, default: true },
  showPublishedDate: { type: Boolean, default: true },
})

function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString(undefined, {
    year: 'numeric', month: 'short', day: 'numeric',
  })
}
</script>
