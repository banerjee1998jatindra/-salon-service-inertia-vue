<script setup>
import { Link, router } from '@inertiajs/vue3';
import UserLayouts from './Layouts/UserLayouts.vue';
import Hero from './Layouts/Hero.vue';
import Products from '../User/Components/Products.vue'
//products list 
defineProps({
    products: Array
})


</script>
<template>
    <UserLayouts>
        <div class="bg-white">
            <div class="mx-auto max-w-2xl px-4 pb-16 sm:px-6 lg:max-w-7xl lg:px-8">
                <!-- start main content -->
                <div class="relative flex size-full min-h-screen flex-col bg-slate-50 group/design-root overflow-x-hidden" style='font-family: "Plus Jakarta Sans", "Noto Sans", sans-serif;'>
                    <div class="layout-container flex h-full grow flex-col">
                        <div class="flex flex-1 justify-center">
                            <div class="layout-content-container flex flex-col max-w-[1150px] flex-1">
                                <div class="flex flex-wrap justify-between gap-3 p-4">
                                    <div class="flex min-w-72 flex-col gap-3">
                                        <p class="text-[#0e161b] tracking-light text-[32px] font-bold leading-tight">Pedicure &amp; Facial Services</p>
                                        <p class="text-[#4e7a97] text-sm font-normal leading-normal">
                                            Explore our range of specialized treatments designed to enhance your natural beauty and provide a relaxing experience.
                                        </p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-4">
                                    <div class="flex flex-col gap-3 pb-3">
                                        <div class="w-full bg-center bg-no-repeat aspect-square aspect-video bg-cover rounded-xl"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAsBPA4r9MJ-50CmB7clu06sDCeK7xmglVRKFTJp-SJJCugYoxhHCCnVDwCm3WzbRlM8Z0IxbA5P4txv4wCPAYO69WxvPSiLiPby0z2NZO2ifn1F19Q50RZSklKS9T9Zi5lxA0riuACeA488GecCmKSBqixIXB5-pkRQmvMwT4DTcextGE1OvYwXpQLmJzOo4taNr-ojiNmgzmv5yHuKOZarawrJscoMj2tskxxSyieYGhsw1Gf9x2wTYS7wsrYu0vUDBdOG7lbxfDv");'></div>
                                        <div>
                                            <p class="text-[#0e161b] text-base font-medium leading-normal">Manicure</p>
                                            <p class="text-[#4e7a97] text-sm font-normal leading-normal">Classic nail care for a polished look.</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-3 pb-3">
                                        <div
                                            class="w-full bg-center bg-no-repeat aspect-square aspect-video bg-cover rounded-xl"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBipdtm27YLaMYXvQRX8zdY3KB2BFxdN6Vkwh_j_PPq1xUPwVQPzR0fcBJ01V_UGf8DHf9_sWZg8NKvUO0s-me0nSeO9k7ALdueXc_vJY0d0tHWsr_jtzFszMfcHwHnm42KdIhX6yB5PXaSnTl1xwERBGaMWO952appAkj6bblQxcZlvQ6tlQVYMRrB42Cep3y_mgeE0-V_5wJPxshdUXQcd4LatJuX-K0WICNImW0lJJwBfDBCrZxDsU62YfzxeoQJ3YQ_mDnDg9Cp");'></div>
                                        <div>
                                            <p class="text-[#0e161b] text-base font-medium leading-normal">Spa Pedicure</p>
                                            <p class="text-[#4e7a97] text-sm font-normal leading-normal">Relaxing foot treatment with massage.</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-3 pb-3">
                                        <div
                                            class="w-full bg-center bg-no-repeat aspect-square aspect-video bg-cover rounded-xl"
                                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDlYI7Sy4_MLKaj299ogd3ppoz--TO08CpRqSiWxY41pbo1HVVcQybRF0_1UIBosBPPU-C7adnLmghPfSbU1KXG1LxB_MlOv3SCstZ6XuqUcbSgK0yqaBllnY6jrBn1QyURk7MUqG0wbvQWIGLrxcMJhxAfMgiFTA7RdppoH3-x2umpb2e2yKCbiMasCDvlQgDBMASwX3vEFTurt3oj8Ir_LPl59xzdvelONww53g4y2EVkFhdR9XlPYzpKgU6P0I-XJdwVGZ8dkhyL");'></div>
                                        <div>
                                            <p class="text-[#0e161b] text-base font-medium leading-normal">Acne Treatment</p>
                                            <p class="text-[#4e7a97] text-sm font-normal leading-normal">Targeted treatment for clear skin.</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-3 pb-3">
                                        <Link :href="route('view.salon.at.home.service', {slug: 'facial' })">
                                            <div
                                                class="w-full bg-center bg-no-repeat aspect-square aspect-video bg-cover rounded-xl"
                                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDvaJTMF36gketKUWOqVNunaQi6DqZXPJIfmYaseLu2x0dRZ2DxwUbuSeYyCbbhwyG4vI8vgIQEf-KI_GbYG-MQ5Bdz-ipZEQdaIFKOJvy5ziuK-1hJOts1tX49yoMxMHZJur125cyBSgfmxoQx4K5lQM4QRr34wBrmHYRFqOCdh_7OxQHKxo40XUzv6wFkQG1niioEoVCKcmqWSf8tM4FtDf2fbwO2BwDXByHRBPfp4vm9rzFRhE9phtXI6OnlBJ2cQHXsLy9fWWv9");'>
                                            </div>
                                        </Link>
                                        <div>
                                            <p class="text-[#0e161b] text-base font-medium leading-normal">Deep Cleansing Facial</p>
                                            <p class="text-[#4e7a97] text-sm font-normal leading-normal">Revitalizing facial for a fresh complexion.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end -->

                <h2 class="text-2xl font-bold tracking-tight text-gray-900">List of products</h2>

                <!-- product list component -->
                <Products :products="products"></Products>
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


