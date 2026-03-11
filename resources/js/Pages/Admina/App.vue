<!-- App.vue -->
<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { SidebarProvider } from '@/composables/useSidebar' // adjust path if needed
</script>

<template>
  <SidebarProvider>
    <AdminLayout>
      <router-view />
    </AdminLayout>
  </SidebarProvider>
</template>
