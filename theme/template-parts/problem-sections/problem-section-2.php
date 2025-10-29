<?php
/**
 * Reusable Hero Layout Component 
 *
 * Copy and paste code in front-page.php or tag it in front-page.php.php
 * 
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Adinkra_Web
 */

?>


<section class="py-12 md:py-16 lg:py-24 xl:py-32 container mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 bg-white">
        <div class="container mx-auto px-4 max-w-5xl">
            <!-- Section Header -->
            <div class="text-center mb-12 md:mb-16">
                <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-4">
                    Facing These Challenges?
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Many of our clients come to us feeling stuck. Do any of these common struggles resonate with you?
                </p>
            </div>

            <!-- Two-Column Content Area -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-center">
                <!-- Left Column: Image -->
                <div class="order-2 md:order-1 flex justify-center">
                    <!-- Container for 1:1 aspect ratio -->
                    <div class="relative w-full max-w-md md:max-w-full pb-[100%] rounded-2xl overflow-hidden shadow-lg">
                        <img
                            src="https://placehold.co/600x600/E0E7FF/4338CA?text=Problem+Illustration"
                            alt="Illustration of common problems or challenges"
                            class="absolute inset-0 w-full h-full object-cover"
                            onerror="this.onerror=null;this.src='https://placehold.co/600x600/E0E7FF/4338CA?text=Image+Not+Found';"
                        >
                    </div>
                </div>

                <!-- Right Column: Pain Points List -->
                <div class="order-1 md:order-2">
                    <ul class="list-none p-0 m-0 space-y-6">
                        <!-- Pain Point 1 -->
                        <li class="flex items-start">
                            <!-- SVG Checkmark Icon -->
                            <svg class="w-7 h-7 text-red-500 mt-1 mr-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-xl mb-1 text-gray-900">Feeling Overwhelmed by Complexity?</h3>
                                <p class="text-gray-700">Navigating intricate systems or information overload can be daunting and time-consuming.</p>
                            </div>
                        </li>

                        <!-- Pain Point 2 -->
                        <li class="flex items-start">
                            <!-- SVG Checkmark Icon -->
                            <svg class="w-7 h-7 text-red-500 mt-1 mr-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-xl mb-1 text-gray-900">Struggling with Inefficient Tools?</h3>
                                <p class="text-gray-700">Wasting valuable resources on solutions that don't deliver the expected results.</p>
                            </div>
                        </li>

                        <!-- Pain Point 3 -->
                        <li class="flex items-start">
                            <!-- SVG Checkmark Icon -->
                            <svg class="w-7 h-7 text-red-500 mt-1 mr-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-xl mb-1 text-gray-900">Uncertain About the Next Steps?</h3>
                                <p class="text-gray-700">Lacking a clear roadmap or the confidence to move forward effectively.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Turning Point Copy -->
            <div class="text-center mt-12 md:mt-16">
                <h3 class="text-3xl font-bold text-gray-900 mb-4">
                    But There's Good News...
                </h3>
                <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                    You don't have to face these challenges alone. We're here to guide you through them, transforming your struggles into success stories.
                </p>
            </div>

            <!-- Call to Action (CTA) - Optional but recommended by StoryBrand -->
            <div class="text-center mt-12 md:mt-16">
                <a href="" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-full transition duration-300 ease-in-out transform hover:scale-105 shadow-lg">
                    See How We Can Help
                </a>
            </div>
        </div>
    </section>