<?php
/**
 * Reusable Hero Layout Component 
 * 
 * Referenced: https://brixies.co/layout/hero-section-82/
 *
 * Copy and paste code in front-page.php or tag it in front-page.php.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Adinkra_Web
 */

?>

<section class="overflow-hidden py-16 px-4 md:py-24 md:px-8 flex flex-col items-center mx-auto">
    <div class="max-w-6xl w-full flex flex-col items-center gap-12 text-center">

        <!-- Hero Content (Text & Buttons) -->
        <div class="flex flex-col items-center gap-4 max-w-3xl">
            <p class="text-base sm:text-lg font-semibold text-gray-700">Tagline</p>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">
                Lorem ipsum dolor sit amet consectetur adipiscing
            </h1>
            <p class="text-base md:text-lg text-gray-600 max-w-2xl">
                Aliqua id fugiat nostrud irure ex duis ea quis id quis ad et. Sunt qui esse pariatur duis deserunt mollit dolore cillum minim tempor enim elit aute irure tempor cupidatat.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 mt-6">
                <a href="#contact"
                   class="inline-flex items-center justify-center px-8 py-3 bg-gray-900 text-white text-lg font-semibold rounded-xl hover:bg-gray-700 transition duration-300 shadow-md">
                    Contact now
                </a>
                <a href="#see-more"
                   class="inline-flex items-center justify-center px-8 py-3 bg-transparent border-2 border-gray-300 text-gray-700 text-lg font-semibold rounded-xl hover:bg-gray-100 transition duration-300 shadow-sm">
                    See more
                </a>
            </div>
        </div>

        <!-- Hero Image & Overlapping Elements -->
        <div class="image-wrapper relative w-full max-w-5xl rounded-3xl overflow-hidden mt-8 md:mt-12">
            <figure class="aspect-video min-h-[365px] bg-gray-200 flex items-center justify-center">
                <img src="https://placehold.co/1200x675/e5e7eb/000000?text=Your+Hero+Image"
                     alt="Hero Image"
                     class="w-full h-full object-cover object-center">
            </figure>

            <!-- Social Proof 1 (Top Left Avatars) -->
            <!-- EDITED: Removed 'rounded-br-3xl' and added 'shadow-lg' back -->
            <div class="social-proof-avatars absolute rounded-br-3xl top-0 left-0 p-4 bg-white flex items-center gap-2 shadow-lg z-20">
                <ul class="flex -space-x-3 rtl:space-x-reverse">
                    <li><img class="w-10 h-10 rounded-full ring-2 ring-white object-cover" src="https://placehold.co/40x40/cbd5e1/000000?text=A1" alt="Avatar 1"></li>
                    <li><img class="w-10 h-10 rounded-full ring-2 ring-white object-cover" src="https://placehold.co/40x40/d1d5db/000000?text=A2" alt="Avatar 2"></li>
                    <li><img class="w-10 h-10 rounded-full ring-2 ring-white object-cover" src="https://placehold.co/40x40/e5e7eb/000000?text=A3" alt="Avatar 3"></li>
                    <li class="w-10 h-10 rounded-full ring-2 ring-white bg-gray-800 text-white flex items-center justify-center text-xs font-bold z-10">
                        4.8
                    </li>
                </ul>
            </div>

            <!-- Social Proof 2 (Bottom Right Text) -->
            <!-- EDITED: Removed 'rounded-tl-3xl' -->
            <div class="social-proof-text absolute bottom-0 right-0 p-4 bg-white rounded-tl-3xl shadow-lg z-20">
                <p class="font-bold text-gray-900 text-base">Over 1000+</p>
                <p class="text-sm text-gray-600">Customer Reviews</p>
            </div>
        </div>

    </div>
</section>
