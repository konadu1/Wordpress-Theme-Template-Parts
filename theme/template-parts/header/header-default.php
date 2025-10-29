<?php
/**
 * Reusable Header component 
 *
 * Copy and paste code in header-content.php or tag it in header-content.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Adinkra_Web
 */

?>

<header> 
<div class="flex items-center mx-auto pt-4 relative container max-w-[1200px] px-4 sm:px-6 lg:px-8 z-20">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block">
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/logo.svg" alt="<?php bloginfo( 'name' ); ?> Logo" class="h-8">
    </a>
    
        <nav class="mx-auto relative">
            <ul class="hidden lg:flex">
                <li class="px-7 py-5 bg-gray-300 hover:bg-gray-400 rounded-s-2xl cursor-pointer">
                    <a href="#">Home</a>
                </li>
                <li class="px-7 py-5 bg-gray-300 hover:bg-gray-400 cursor-pointer">
                    <a href="#">About Us</a>
                </li>
    
                <li class="relative px-7 py-5 bg-gray-300 hover:bg-gray-400 cursor-pointer group">
                    <a href="#">Services</a>
                    <button aria-expanded="true" aria-label="Services Sub menu">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 12" fill="none" class="w-3 h-3 text-gray-600">
                            <path d="M1.5 4L6 8L10.5 4" stroke-width="2" stroke="currentColor"/>
                        </svg>
                    </button>
                    <div class="absolute left-0 mt-5 w-48 bg-white shadow-lg rounded-md hidden group-hover:block">
                        <a href="#" class="block px-2 py-2 text-gray-800 hover:bg-gray-200">Service 1</a>
    
                        <div class="relative group/nested">
                            <a href="#" class="flex items-center justify-between px-2 py-2 text-gray-800 hover:bg-gray-100 transition-colors duration-200">
                                Service 2
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 12" fill="none" class="w-3 h-3 text-gray-600">
                                    <path d="M4 1.5L8 6L4 10.5" stroke-width="2" stroke="currentColor"/>
                                </svg>
                            </a>
                            <div class="absolute left-full top-0 ml-1 w-52 bg-white shadow-xl rounded-md hidden group-hover/nested:block z-20 animate-fade-in-right">
                                <a href="#" class="block px-2 py-2 text-gray-800 hover:bg-gray-100 rounded-t-md transition-colors duration-200">Sub Service A</a>
                                <a href="#" class="block px-2 py-2 text-gray-800 hover:bg-gray-100 rounded-b-md transition-colors duration-200">Sub Service B</a>
                            </div>
                        </div>
    
                        <a href="#" class="block px-2 py-2 text-gray-800 hover:bg-gray-200">Service 3</a>
                    </div>
                </li>
    
                <li class="px-7 py-5 bg-gray-300 hover:bg-gray-400 cursor-pointer">
                    <a href="#">Blog</a>
                </li>
                <li class="px-7 py-5 bg-gray-300 hover:bg-gray-400 rounded-e-2xl cursor-pointer">
                    <a href="#">Contact</a>
                </li>
            </ul>
        </nav>
    
        <div>
            <a href="#contact"
               class="hidden lg:inline-block bg-black text-white text-lg font-semibold px-8 py-3 rounded-xl hover:bg-gray-700 transition duration-300">
                Get Started
            </a>
        </div>
    
        <button
            id="menu-btn"
            class="block hamburger lg:hidden focus:outline-none"
        >
            <span class="hamburger-top"></span>
            <span class="hamburger-middle"></span>
            <span class="hamburger-bottom"></span>
        </button>
</div>

</header>
<!-- Overlay -->
<div id="menu-overlay" 
     class="fixed inset-0 bg-black z-40 hidden lg:hidden
            transition-opacity duration-1000 ease-in-out opacity-40">
</div>
<div
  id="menu"
  class="lg:hidden fixed flex-col px-8 z-50 top-0 right-0 h-full py-8 space-y-6 font-bold bg-blue-400 w-[300px] drop-shadow-md transform translate-x-full transition-transform duration-700"
>

        <button id="close-sidebar-button" aria-label="close sidebar">
            <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#00000"><path d="m480-444.62-209.69 209.7q-7.23 7.23-17.5 7.42-10.27.19-17.89-7.42-7.61-7.62-7.61-17.7 0-10.07 7.61-17.69L444.62-480l-209.7-209.69q-7.23-7.23-7.42-17.5-.19-10.27 7.42-17.89 7.62-7.61 17.7-7.61 10.07 0 17.69 7.61L480-515.38l209.69-209.7q7.23-7.23 17.5-7.42 10.27-.19 17.89 7.42 7.61 7.62 7.61 17.7 0 10.07-7.61 17.69L515.38-480l209.7 209.69q7.23 7.23 7.42 17.5.19 10.27-7.42 17.89-7.62 7.61-17.7 7.61-10.07 0-17.69-7.61L480-444.62Z"/></svg>
        </button>

            <div class="flex flex-col space-y-4 mb-0">
    <a href="#" class="block text-gray-800 hover:text-blue-600">Home</a>
    <a href="#" class="block text-gray-800 hover:text-blue-600">About Us</a>

    <!-- Services -->
    <div class="relative">
        <a href="#" class="block text-gray-800 hover:text-blue-600 flex items-center justify-between menu-toggle mb-4"
           id="services-toggle" data-target="services-submenu">
            Services
            <button aria-expanded="false" aria-controls="services-submenu" aria-label="Toggle Services sub menu">
                <svg class="w-3 h-3 ml-2 text-black transition-transform duration-300 transform menu-arrow" viewBox="0 0 12 12" fill="none">
                    <path d="M1.5 4L6 8L10.5 4" stroke-width="2" stroke="currentColor"></path>
                </svg>
            </button>
        </a>
        <!-- Sub Services -->
        <div id="services-submenu"
             class="ml-4 mt-2 space-y-3 flex-col
                    max-h-0 opacity-0 overflow-hidden
                    transition-all duration-300 ease-in-out submenu">
            <a href="#" class="block text-gray-800 hover:text-blue-600 text-sm">Sub-Service One</a>

            <div class="relative mb-1"> <a href="#" class="block text-gray-800 hover:text-blue-600 text-sm flex items-center justify-between menu-toggle"
                   id="sub-service-two-toggle" data-target="sub-service-two-submenu"> Sub-Service Two
                    <button aria-expanded="false" aria-controls="sub-service-two-submenu" aria-label="Toggle Sub-Service Two sub menu"> <svg class="w-3 h-3 ml-2 text-black transition-transform duration-300 transform menu-arrow" viewBox="0 0 12 12" fill="none">
                            <path d="M1.5 4L6 8L10.5 4" stroke-width="2" stroke="currentColor"></path>
                        </svg>
                    </button>
                <div id="sub-service-two-submenu" class="ml-4 mt-2 space-y-3 flex-col
                            max-h-0 opacity-0 overflow-hidden
                            transition-all duration-300 ease-in-out submenu"> <a href="#" class="block text-gray-800 hover:text-blue-600 text-sm">Sub-Sub-Service One</a>
                    <a href="#" class="block text-gray-800 hover:text-blue-600 text-sm">Sub-Sub-Service Two</a>
                </div>
            </div>
            <a href="#" class="block text-gray-800 hover:text-blue-600 text-sm">Sub-Service Three</a>
            </div>
    </div>
</div>

            <a href="#" class="block text-gray-800 hover:text-blue-600 mb-4">Blog</a>
            <a href="#" class="block  text-gray-800 hover:text-blue-600">Contact</a>
        </div>
    
</div>

