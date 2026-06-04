<template>
  <nav v-if="links.length > 3" class="pagination" aria-label="Pagination">
    <Link
      v-for="link in links"
      :key="link.label"
      :href="link.url ?? '#'"
      v-html="link.label"
      class="pagination-link"
      :class="{
        'is-active':   link.active,
        'is-disabled': !link.url,
      }"
      :aria-current="link.active ? 'page' : undefined"
      preserve-scroll
    />
  </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  /** The `links` array from a Laravel LengthAwarePaginator JSON response. */
  links: {
    type: Array,
    default: () => [],
  },
})
</script>
