<?php
/**
 * Reusable Hero Layout Component 
 *
 * Copy and paste code in front-page.php or tag it in front-page.php.php
 * 
 * Reference: https://brixies.co/layout/hero-section-79/
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Adinkra_Web
 */

?>


<section class="relative w-full overflow-hidden h-screen">

    <div id="hero-carousel" class="swiper relative w-full h-full">
        <div class="swiper-wrapper relative w-full h-full flex transition-transform duration-500 ease-in-out">
            <div class="swiper-slide flex-none w-full h-full relative" data-carousel-item="0">
                <img src="https://via.placeholder.com/1920x1080/4F46E5/FFFFFF?text=Slide+1" alt="Hero Image 1" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/60 flex items-center justify-center p-8">
                    <div class="text-center text-white max-w-2xl">
                        <h1 class="text-4xl md:text-6xl font-bold mb-4">Captivating Headline One</h1>
                        <p class="text-lg md:text-xl mb-8">A compelling sub-headline that highlights your unique selling proposition and draws users in.</p>
                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-full shadow-lg transition duration-300 ease-in-out">Learn More</button>
                    </div>
                </div>
            </div>

            <div class="swiper-slide flex-none w-full h-full relative" data-carousel-item="1">
                <img src="https://via.placeholder.com/1920x1080/10B981/FFFFFF?text=Slide+2" alt="Hero Image 2" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/60 flex items-center justify-center p-8">
                    <div class="text-center text-white max-w-2xl">
                        <h1 class="text-4xl md:text-6xl font-bold mb-4">Discover Amazing Features</h1>
                        <p class="text-lg md:text-xl mb-8">Explore what makes our product or service stand out from the rest.</p>
                        <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-full shadow-lg transition duration-300 ease-in-out">Get Started</button>
                    </div>
                </div>
            </div>

            <div class="swiper-slide flex-none w-full h-full relative" data-carousel-item="2">
                <img src="https://via.placeholder.com/1920x1080/EF4444/FFFFFF?text=Slide+3" alt="Hero Image 3" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/60 flex items-center justify-center p-8">
                    <div class="text-center text-white max-w-2xl">
                        <h1 class="text-4xl md:text-6xl font-bold mb-4">Your Success, Our Priority</h1>
                        <p class="text-lg md:text-xl mb-8">We're dedicated to helping you achieve your goals with unparalleled support.</p>
                        <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-full shadow-lg transition duration-300 ease-in-out">Contact Us</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="swiper-pagination absolute bottom-8 left-1/2 transform -translate-x-1/2 flex gap-3 z-10"></div>

    </div>

</section>