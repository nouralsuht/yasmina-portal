<script setup>
defineProps({
  messages: {
    type: [Array, String],
    default: null,
  },
})
</script>

<template>
  <p v-if="messages?.length" class="field-error" role="alert">
    {{ Array.isArray(messages) ? messages[0] : messages }}
  </p>
</template>

<style scoped>
.field-error {
  margin: 0.25rem 0 0.75rem;
  color: #a11212;
}
</style>