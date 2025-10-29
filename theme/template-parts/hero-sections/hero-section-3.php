<?php
/**
 * Reusable Hero Layout Component 
 *
 * Copy and paste code in front-page.php or tag it in front-page.php.php
 * 
 * Reference: https://brixies.co/layout/hero-section-80/
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Adinkra_Web
 */

?>
<section class="px-5 py-10 md:relative">
        <div class="md:flex md:justify-end">
            <figure class="aspect-[4/3] rounded-3xl md:w-[90%] lg:w-[70%]">
            <img src="https://placehold.co/1200x900/4F46E5/FFFFFF?text=4:3+Hero" alt="Description"
            class="rounded-[inherit] object-cover"/>
            </figure>
        </div>
            <div class="relative md:-mx-0 md:w-[73%] lg:w-[50%] md:absolute md:top-1/2 md:-translate-y-1/2 md:mt-0 z-10 -mt-8 p-5 md:p-10 border-2 bg-white border-neutral-200 rounded-2xl w-[90%] mx-auto flex flex-col gap-6 justify-start">
                <div class="flex flex-col gap-3">
                    <p class="font-bold text-base text-black">Tagline</p>
                    <h1 class="font-bold text-4xl text-wrap text-black ">Lorem ipsum dolor sit amet consectetur adipiscing</h1>
                    <p class="text-wrap text-base text-black">Aliqua id fugiat nostrud irure ex duis ea quis id quis ad et. Sunt qui esse pariatur duis deserunt mollit dolore cillum minim tempor enim elit aute irure tempor cupidatat.
                    </p>
                </div>
                <div>
                <a href="#" class="w-full inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-gray-800 hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-700 transition duration-300 ease-in-out">
                    Contact now
                </a>
                </div>
            </div>
</section>
