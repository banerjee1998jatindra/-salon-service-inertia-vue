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
                <div class="@container">
                    <div class="@[480px]:px-4 @[480px]:py-3">
                        <div
                            class="bg-cover bg-center flex flex-col justify-end overflow-hidden bg-[#fbf9fa] @[480px]:rounded-xl min-h-[218px]"
                            style='background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0) 25%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuAGQ33qnJWe61G_M_2_Wdn7RlniNCUxYIjxoWI5b29FgKX5Kv80QwUsntThIFuZkcR5R1i09IpQ1TH1_jOdJcbzwiWi8WfIf4GoM-WDH09-MPR-Yk7svdFc_6dqsaPxNi_3AXftt7qsVboECrtKn4fm0MThIgzHW5q2PK5MN0Q4EB_jfvekbEJEz4K9saFeQD5kZgJUc0xRMyzUOxxFt8fKBJPBdo4fLUed5obRqPQvkjYx52O3LIi--I4MHv11JIzS4sS19gQbEng");'>
                            <div class="flex p-4">
                                <p class="text-white tracking-light text-[28px] font-bold leading-tight">Get 20% off your first booking</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-10 px-4 py-10 @container">
                    <div class="flex flex-col gap-4">
                        <h1
                            class="text-[#1b0d12] tracking-light text-[32px] font-bold leading-tight @[480px]:text-4xl @[480px]:font-black @[480px]:leading-tight @[480px]:tracking-[-0.033em] max-w-[720px]">
                            Indulge in Our Services
                        </h1>
                        <p class="text-[#1b0d12] text-base font-normal leading-normal max-w-[720px]">
                            Experience the luxury of professional beauty treatments in the comfort of your own home. Our skilled beauticians bring the salon to you, ensuring a personalized and
                            relaxing experience.
                        </p>
                    </div>
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3">
                        <div class="flex flex-col gap-3 pb-3">
                            <Link :href="route('salon.at.home')">
                                <div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-xl"
                                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAw7ych3tF6XzLX_lqBtfT5-MCXyUwB6POixFRT3xTTHBSx0cU6FMCXPVT2xdC0iX02hTmZnN3YFox-E7rZI6Urma8Yt4ElPOhIR0mWiKAknQeTyuusLvG0G7KvMizr09hEFTc8Bw-7ISBImaSsfhNmExmmoLUiRNWQtJyCXNIUZ1Zqvf8eokilav2nnjoNt7fdwg1cG0DnacGNWfx_UAsbpHslDe9I_-N2q0Jbpw8_iFKCpYLZ2tnNYnF7YgMAkKnX8gwqsoAccyQ");'>
                                </div>
                            </Link>
                            <div>
                                <p class="text-[#1b0d12] text-base font-medium leading-normal">Salon at Home</p>
                                <p class="text-[#9a4c66] text-sm font-normal leading-normal">Impeccably styled nails that reflect your personal flair.</p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 pb-3">
                            <div
                                class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-xl"
                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDw0PXO2Ru17PgO_r8hrLZZMjHhD_94_Bv0QEBRG-64urqK8Jq2KoBDCa4UxOarw7O_93dx-pF6BSbHOdWfXnwCRSmMNQqg9yz17ilsz_HCFMzpty5zgW7g5odGakQNbqaAvSERKnZdkEBKEEOOLGLucrY1DVIhnnpVFi9oHe3OEyGTaOfk6gjluoYlT_CVN5ym59oagBZWU5jin8QnpZuL33qHTS7uXaw1s02OADN8cgqIlQfpeZfUQ5_0SUejipd2OHcskPYf3Gg");'></div>
                            <div>
                                <p class="text-[#1b0d12] text-base font-medium leading-normal">Bridal Session</p>
                                <p class="text-[#9a4c66] text-sm font-normal leading-normal">Pamper your feet with our rejuvenating pedicure treatments.</p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 pb-3">
                            <div
                                class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-xl"
                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDxbT8XI7ATJmZxr9gpTUM2hVqy87XYXXbrf2nNyvtw5xg63f-yKu30ie7dV6RCyz7UeJWVt_WdUHS09WHjT9-p_CmES5vlc2VXyllr1B9JCjgw754ZdEtgr5bH4GxzMeeI6eUty1V00Pa0rnchxpustYwGIOlxHW1UNpR6eURB1fspbwaFRGCuKNYDIYkBPf89zQC7V-mToudV-hDwWzw9-ymhfl9FdCR8Y2c6P5Q_aBAaS2hssVt9OK-N58NYIZerVDn9Mshp2kY");'></div>
                            <div>
                                <p class="text-[#1b0d12] text-base font-medium leading-normal">Nails</p>
                                <p class="text-[#9a4c66] text-sm font-normal leading-normal">Revitalize your skin with our bespoke facial therapies.</p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 pb-3">
                            <div
                                class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-xl"
                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCWRym0lGE1UDLuWEVGKezFbrhlnjCDA91InKLh7uzC2B6qjcG0WTcIBgsxPC9Uw6Ux5pOa6LVpvjrQaD_UccGwG4rsTeEZg0AZazNmMD4FZK05WGGcSGwSTESSLAKkuLmTSHdo52GIe34cVc9sY9Ns2WWKb-hwW0Q8fGSGjo0T6eDCJ0NA723gTZ-Q0EdEXZcKgzNRKh_OdMVX6mvPTOtcdUnSDvnV_T5VzZzANZ6f28dXrEwR6vRKfNDVd9snvIZ9JMIGcNGMO0g");'></div>
                            <div>
                                <p class="text-[#1b0d12] text-base font-medium leading-normal">Hair Grooming</p>
                                <p class="text-[#9a4c66] text-sm font-normal leading-normal">Smooth and flawless skin with our professional waxing services.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <h2 class="text-[#191013] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Testimonials</h2>
                <div class="p-4">
                    <div
                        class="bg-cover bg-center flex flex-col items-stretch justify-end rounded-xl pt-[132px]"
                        style='background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuDu7rZESb7DxX0E6dCGf-1_qIWY1OovMLHAlJKZ83fGyG0MyusJVqdsnvmGirnIgfEK52NPIbS7TETwh5mAbWcwV2x_X3UdbwxrU9eiY6FgyhykGETII07j3SMYULBaldjMdKr0OVQZ9f2-v_aBdaGaPQ9BIyoha8Wirv4KF03g3HhtiXdi2E3-RkriHd2yPRQFEmjg2Tl43JeBZPzo24EGIp9iOUZLKDlSMng0hg_OeI53UclkCrliiTYIvnB175SQnPMyWE-Dewo");'>
                        <div class="flex w-full items-end justify-between gap-4 p-4">
                            <div class="flex max-w-[440px] flex-1 flex-col gap-1">
                                <p class="text-white tracking-light text-2xl font-bold leading-tight max-w-[440px]">
                                    I love the convenience of having a beautician come to my home. The service was excellent!
                                </p>
                                <p class="text-white text-base font-medium leading-normal">Sophia Carter</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-10 px-4 py-10 @container">
                    <div class="flex flex-col gap-4">
                        <h1
                            class="text-[#1b0d12] tracking-light text-[32px] font-bold leading-tight @[480px]:text-4xl @[480px]:font-black @[480px]:leading-tight @[480px]:tracking-[-0.033em] max-w-[720px]">
                            What Our Clients Say
                        </h1>
                        <p class="text-[#1b0d12] text-base font-normal leading-normal max-w-[720px]">
                            Discover why our clients love the convenience and quality of our at-home beauty services. Read their testimonials and see how we've transformed their beauty routines.
                        </p>
                    </div>
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-0">
                        <div class="flex flex-1 gap-3 rounded-lg border border-[#e7cfd7] bg-[#fcf8f9] p-4 flex-col">
                            <div class="text-[#1b0d12]" data-icon="Quotes" data-size="24px" data-weight="regular">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" fill="currentColor" viewBox="0 0 256 256">
                                    <path
                                        d="M100,56H40A16,16,0,0,0,24,72v64a16,16,0,0,0,16,16h60v8a32,32,0,0,1-32,32,8,8,0,0,0,0,16,48.05,48.05,0,0,0,48-48V72A16,16,0,0,0,100,56Zm0,80H40V72h60ZM216,56H156a16,16,0,0,0-16,16v64a16,16,0,0,0,16,16h60v8a32,32,0,0,1-32,32,8,8,0,0,0,0,16,48.05,48.05,0,0,0,48-48V72A16,16,0,0,0,216,56Zm0,80H156V72h60Z"></path>
                                </svg>
                            </div>
                            <div class="flex flex-col gap-1">
                                <h2 class="text-[#1b0d12] text-base font-bold leading-tight">"The beautician was incredibly professional and friendly. My nails have never looked better!"</h2>
                                <p class="text-[#9a4c66] text-sm font-normal leading-normal">- Sarah Miller</p>
                            </div>
                        </div>
                        <div class="flex flex-1 gap-3 rounded-lg border border-[#e7cfd7] bg-[#fcf8f9] p-4 flex-col">
                            <div class="text-[#1b0d12]" data-icon="Star" data-size="24px" data-weight="regular">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" fill="currentColor" viewBox="0 0 256 256">
                                    <path
                                        d="M239.2,97.29a16,16,0,0,0-13.81-11L166,81.17,142.72,25.81h0a15.95,15.95,0,0,0-29.44,0L90.07,81.17,30.61,86.32a16,16,0,0,0-9.11,28.06L66.61,153.8,53.09,212.34a16,16,0,0,0,23.84,17.34l51-31,51.11,31a16,16,0,0,0,23.84-17.34l-13.51-58.6,45.1-39.36A16,16,0,0,0,239.2,97.29Zm-15.22,5-45.1,39.36a16,16,0,0,0-5.08,15.71L187.35,216v0l-51.07-31a15.9,15.9,0,0,0-16.54,0l-51,31h0L82.2,157.4a16,16,0,0,0-5.08-15.71L32,102.35a.37.37,0,0,1,0-.09l59.44-5.14a16,16,0,0,0,13.35-9.75L128,32.08l23.2,55.29a16,16,0,0,0,13.35,9.75L224,102.26S224,102.32,224,102.33Z"></path>
                                </svg>
                            </div>
                            <div class="flex flex-col gap-1">
                                <h2 class="text-[#1b0d12] text-base font-bold leading-tight">
                                    "I loved the convenience of having a facial at home. It was so relaxing and my skin feels amazing."
                                </h2>
                                <p class="text-[#9a4c66] text-sm font-normal leading-normal">- Emily Carter</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="@container">
                    <div class="flex flex-col justify-end gap-6 px-4 py-10 @[480px]:gap-8 @[480px]:px-10 @[480px]:py-20">
                        <div class="flex flex-col gap-2 text-center">
                            <h1 class="text-[#1b0d12] tracking-light text-[32px] font-bold leading-tight @[480px]:text-4xl @[480px]:font-black @[480px]:leading-tight @[480px]:tracking-[-0.033em] max-w-[720px]">
                                Ready to Experience the Difference?
                            </h1>
                            <p class="text-[#1b0d12] text-base font-normal leading-normal max-w-[720px">
                                Schedule your at-home beauty treatment today and let us bring the salon experience to you.
                            </p>
                        </div>
                        <div class="flex flex-1 justify-center">
                            <div class="flex justify-center">
                                <button
                                    class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-xl h-10 px-4 @[480px]:h-12 @[480px]:px-5 bg-[#ed2a6b] text-[#fcf8f9] text-sm font-bold leading-normal tracking-[0.015em] @[480px]:text-base @[480px]:font-bold @[480px]:leading-normal @[480px]:tracking-[0.015em] grow">
                                    <span class="truncate">Book Your Appointment</span>
                                </button>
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


