<?php
/**
 * Reusable Hero Layout Component 
 *
 * Copy and paste code in front-page.php or tag it in front-page.php.php
 * 
 * Reference: https://brixies.co/layout/hero-section-75/
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Adinkra_Web
 */

?>

<!--  Hero Section – Static  -->
<section class="relative w-full overflow-hidden h-screen">
  <!-- Background Image -->
  <img
    src="https://via.placeholder.com/1920x1080/4F46E5/FFFFFF?text=Hero"
    alt="Hero Image"
    class="absolute inset-0 w-full h-full object-cover object-center"
  />

  <!-- Overlay + Content -->
  <div class="absolute inset-0 bg-black/60 flex items-center justify-center p-8">
    <div class="flex flex-col items-center text-center text-white max-w-2xl">
      
      <!-- Avatar Group + Text Container -->
<div class="flex items-center justify-center gap-4 mb-6 bg-white px-3 py-3 rounded-full">
  
  <!-- Avatar Group -->
  <div class="flex items-center -space-x-3 ">
    <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-white z-10 transition-transform duration-300 ease-in-out hover:-translate-x-2">
      <img src="https://pixinvent.com/materialize-material-design-admin-template/app-assets/images/user/12.jpg" alt="Avatar 1" class="w-full h-full object-cover" />
    </div>
    <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-white z-10 transition-transform duration-300 ease-in-out hover:-translate-x-2">
      <img src="https://htmlstream.com/preview/unify-v2.6.2/assets/img-temp/400x450/img5.jpg" alt="Avatar 2" class="w-full h-full object-cover" />
    </div>
    <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-white z-10 transition-transform duration-300 ease-in-out hover:-translate-x-2">
      <img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=500" alt="Avatar 3" class="w-full h-full object-cover" />
    </div>
    <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-white z-10 transition-transform duration-300 ease-in-out hover:-translate-x-2">
      <img src="https://rimage.gnst.jp/livejapan.com/public/article/detail/a/00/04/a0004213/img/basic/a0004213_main.jpg?20200710184501&q=80&rw=750&rh=536" alt="Avatar 4" class="w-full h-full object-cover" />
    </div>
    <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-white z-10">
      <img src="https://da4e1j5r7gw87.cloudfront.net/wp-content/uploads/sites/768/2018/08/glasses-american-man-20s-hipster.jpg" alt="Avatar 5" class="w-full h-full object-cover" />
    </div>
  </div>

  
  <p class="text-black text-sm md:text-base whitespace-nowrap">Over 1000+ satisfied users</p>
</div>


      <!-- Headline and CTA -->
      <h1 class="text-4xl md:text-6xl font-bold mb-4">
        Captivating Headline One
      </h1>
      <p class="text-lg md:text-xl mb-8">
        A compelling sub-headline that highlights your unique selling proposition and draws users in.
      </p>
      <button
        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-full shadow-lg transition duration-300 ease-in-out"
      >
        Learn More
      </button>
    </div>
  </div>
</section>

