<template>
  <div class="blog-wrapper">
    <Head>
      <title>{{ title ? `${title} — ${appName}` : appName }}</title>
      <meta v-if="description" name="description" :content="description" />
    </Head>

    <nav class="blog-nav">
      <div class="blog-nav-inner">
        <Link :href="route('filament-blog.web.index')" class="blog-nav-brand">
          {{ appName }}
        </Link>
        <Link :href="route('filament-blog.web.index')" class="blog-nav-link">
          Blog
        </Link>
      </div>
    </nav>

    <main class="blog-main">
      <slot />
    </main>

    <footer class="blog-footer">
      <p>&copy; {{ currentYear }} {{ appName }}</p>
    </footer>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'

defineProps({
  title:       { type: String, default: '' },
  description: { type: String, default: '' },
})

const page        = usePage()
const appName     = computed(() => page.props.appName ?? document.title)
const currentYear = new Date().getFullYear()
</script>

<style scoped>
.blog-wrapper {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  font-family: ui-sans-serif, system-ui, sans-serif;
}

.blog-nav {
  border-bottom: 1px solid #e5e7eb;
  background: #fff;
  padding: 0 1.5rem;
}

.blog-nav-inner {
  max-width: 900px;
  margin: 0 auto;
  height: 56px;
  display: flex;
  align-items: center;
  gap: 2rem;
}

.blog-nav-brand {
  font-weight: 700;
  font-size: 1.1rem;
  color: #111827;
  text-decoration: none;
}

.blog-nav-link {
  color: #6b7280;
  text-decoration: none;
  font-size: 0.95rem;
}

.blog-nav-link:hover {
  color: #111827;
}

.blog-main {
  flex: 1;
  max-width: 900px;
  width: 100%;
  margin: 0 auto;
  padding: 2rem 1.5rem;
}

.blog-footer {
  text-align: center;
  padding: 1.5rem;
  color: #9ca3af;
  font-size: 0.875rem;
  border-top: 1px solid #e5e7eb;
}
</style>
