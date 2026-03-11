<template>
  <transition name="fade">
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
      <div
        class="bg-white w-full max-w-5xl h-[90vh] overflow-y-auto rounded-xl relative p-6"
        @click.self="emitClose"
      >
        <button
          @click="emitClose"
          class="absolute top-4 right-4 text-gray-600 hover:text-black"
        >
          &times;
        </button>
        <slot />
      </div>
    </div>
  </transition>
</template>

<script setup>
defineProps({ show: Boolean })
const emit = defineEmits(['close'])
const emitClose = () => emit('close')
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
