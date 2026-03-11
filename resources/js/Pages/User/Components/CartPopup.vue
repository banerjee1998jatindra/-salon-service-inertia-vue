<script setup>

    import { Link, router } from '@inertiajs/vue3';
</script>
<template>
<div id="cart-popup"
     class="fixed bottom-4 right-4 w-80 bg-white rounded-xl shadow-lg p-4 z-50 border border-gray-200 hidden md:block mb-55">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Cart</h3>

    <!-- Item Row -->
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="font-medium text-gray-800 leading-tight">Aroma Magic</p>
            <p class="text-sm text-gray-500">instant glow facial</p>
        </div>
        <div class="flex items-center gap-2">
            <button class="w-8 h-8 rounded border text-purple-500 border-purple-300 hover:bg-purple-100">−</button>
            <span class="w-6 text-center">1</span>
            <button class="w-8 h-8 rounded border text-purple-500 border-purple-300 hover:bg-purple-100">+</button>
        </div>
        <p class="font-medium text-gray-800">₹999</p>
    </div>

    <!-- Footer Button -->
    <div class="flex justify-between items-center border-t pt-3">
        <p class="text-lg font-semibold text-gray-900">₹999</p>
        <Link :href="route('cart.view')">
            <button class="bg-purple-600 hover:bg-purple-700 text-white text-sm px-5 py-2 rounded-lg shadow-sm font-semibold transition">
                View Cart
            </button>
        </Link>
    </div>
</div>


</template>

<style scoped>
.mb-55{
    margin-bottom: 55px;
}
</style>