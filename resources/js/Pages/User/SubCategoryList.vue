<script setup>
import { ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import UserLayouts from './Layouts/UserLayouts.vue';
import Hero from './Layouts/Hero.vue';
import Products from '../User/Components/Products.vue'
import Modal from '../User/Components/ProductViewModal.vue';
import CartPopup from '../User/Components/CartPopup.vue';
import { computed } from 'vue'
const cart = computed(() => usePage().props.cart);

const modalProductDetails = ref(false);
const openProductDetailsModal = () => {
    modalProductDetails.value = true;
};
const closeModal = () => {
    modalProductDetails.value = false;
};

//products list 
defineProps({
    products: Array,
    show: Boolean
})
defineEmits(['close'])

const ingredients = [
  { title: 'Yuzu', description: 'Evens out skin tone' },
  { title: 'Birch Juice', description: 'Restores natural glow' },
  { title: 'Ginseng', description: 'Promotes collagen' },
  { title: 'Licorice Root', description: 'Reduces pigmentation' },
]

const benefits = [
  'Brightens & lightens skin tone',
  'Improves skin texture',
  'Gives smooth, clear & glowing skin',
  'Promotes hydrated and healthy skin',
]

</script>
<template>
    <UserLayouts>
        <div class="bg-white">
            <div class="mx-auto max-w-2xl px-4 pb-16 sm:px-6 lg:max-w-7xl lg:px-8">
                <!-- start main content -->
                <div class="relative flex size-full min-h-screen flex-col bg-gray-50 group/design-root overflow-x-hidden" style='font-family: "Plus Jakarta Sans", "Noto Sans", sans-serif;'>
                    <div class="layout-container flex h-full grow flex-col">
                        <div class="flex flex-1 justify-center">
                            <div class="layout-content-container flex flex-col flex-1">
                                <div class="flex flex-wrap justify-between gap-3 p-4">
                                    <p class="text-[#101518] tracking-light text-[32px] font-bold leading-tight min-w-72">Facial</p>
                                </div>
                                <div class=" grid gap-4 p-4 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">

                                    <!-- loop will be start -->
                                    <div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div @click="openProductDetailsModal"
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer" @click="openProductDetailsModal">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div>
                                    <!-- loop end -->
                                     <div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div><div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div><div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div><div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div><div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div><div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div><div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div><div class="bg-white shadow-lg rounded-2xl overflow-hidden p-4 cursor-pointer transition duration-300 hover:shadow-xl max-w-sm mx-auto">
                                        <!-- Image -->
                                        <div
                                            class="rounded-xl overflow-hidden bg-center bg-cover aspect-video"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDDNsoY2b0Lo5tj-a9fYmFuRGuJqyoQ-nZQkc8XoYpdErTuhFb5AijnsqNEY6dBnhAoNBjonx0OER_WSlIB_OyO_0QU3qLxG6etKNXyPU8irfeB6iIv3iBr-LGWCJA9lxBVYLBIT8pxF1VoRInjsC3g4SRg32z2wPRh9DigdaOQQlHcZGI_C8z3gyRJ6vnjrlUdzAzXc8oG9cpp22ZO9emGSjCEoTMeJ5IT6P57BkpSCQonphjFsHIQTUaiHweocNDRKFNvYu-GNsdA");'>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="px-2 pt-4 cursor-pointer">
                                            <h3 class="text-lg font-semibold text-gray-800">✨ Gold Facial</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong class="text-gray-700">Steps:</strong> Cleansing, Scrub, Massage, Pack, Mask
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <strong class="text-gray-700">Duration:</strong> 60 mins
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-800">
                                                    <span class="line-through text-gray-400">$50</span>
                                                    <span class="text-lg font-bold text-green-600 ml-2">$40</span>
                                                    <span class="text-sm text-red-500 font-semibold ml-2">20% OFF</span>
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <strong class="text-gray-700">Key Ingredients:</strong> Gold Dust, Honey
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <button
                                            class="mt-4 w-full border border-black text-black font-semibold py-2 px-4 rounded-lg transition duration-300 hover:bg-gray-100 cursor-pointer">
                                            🛒 Add to Cart
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end -->

                <CartPopup v-if="cart.data.count > 0" :count="cart.data.count" ></CartPopup>

                <Modal :show="modalProductDetails" @close="closeModal">
                    <div class="text-center">
                        <h2 class="text-2xl font-semibold">Korean Glow Facial</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            9 Steps Facial | Includes FREE Silicone Facial Brush
                        </p>

                        <div class="mt-2 text-lg">
                            <span class="text-pink-600 font-bold">₹1249</span>
                            <span class="line-through text-gray-400 ml-2">₹2499</span>
                            <span class="text-green-600 font-bold ml-2">50% OFF</span>
                        </div>
                    </div>

                    <!-- Key Ingredients -->
                    <section class="mt-6">
                        <h3 class="text-lg font-bold text-blue-600">Key Ingredients</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                            <div v-for="item in ingredients" :key="item.title">
                                <h4 class="font-semibold">{{ item.title }}</h4>
                                <p class="text-sm text-gray-500">{{ item.description }}</p>
                            </div>
                        </div>
                    </section>

                    <!-- Benefits -->
                    <section class="mt-6">
                        <h3 class="text-lg font-bold text-blue-600">Benefits</h3>
                        <ul class="list-disc pl-5 mt-2 space-y-1 text-sm text-gray-700">
                            <li v-for="(benefit, index) in benefits" :key="index">{{ benefit }}</li>
                        </ul>
                    </section>

                    <!-- Procedure -->
                    <section class="mt-6">
                        <h3 class="text-lg font-bold text-blue-600">Procedure</h3>
                        <div class="mt-2">
                            <strong>Cleansing</strong>
                            <p class="text-sm text-gray-600">Face is cleansed to remove dirt & oil.</p>
                        </div>
                    </section>

                    <!-- Precautions & Aftercare -->
                    <section class="mt-6 mb-12">
                        <h3 class="text-lg font-bold text-blue-600">Precautions & Aftercare</h3>
                        <ul class="list-disc pl-5 mt-2 text-sm text-gray-700">
                            <li>Do not get bleach/detan with this facial.</li>
                            <li>Avoid sun exposure for 24 hours post-facial.</li>
                        </ul>
                    </section>

                    <!-- Step Counter -->
                    <div class="fixed bottom-4 right-4 bg-black text-white text-xs px-2 py-1 rounded">
                        1/10
                    </div>
                </Modal>

                <h2 class="text-2xl font-bold tracking-tight text-gray-900">List of products</h2>

                <!-- product list component -->
                <!-- end -->
                <div class="flex justify-center mt-5">
                    <Link :href="route('products.index')"
                        class="text-gray-900 bg-gradient-to-r from-teal-200 to-lime-200 hover:bg-gradient-to-l hover:from-teal-200 hover:to-lime-200 focus:ring-4 focus:outline-none focus:ring-lime-200 dark:focus:ring-teal-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center mr-2 mb-2">
                    View All Products</Link>
                </div>




            </div>
        </div>
    </UserLayouts>
</template>


