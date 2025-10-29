/**
 * Front-end JavaScript
 *
 * The JavaScript code you place here will be processed by esbuild. The output
 * file will be created at `../theme/js/script.min.js` and enqueued in
 * `../theme/functions.php`.
 *
 * For esbuild documentation, please see:
 * https://esbuild.github.io/
 */




//Code for the header
document.addEventListener('DOMContentLoaded', () => {
    const listItems = document.querySelectorAll('nav ul li');

    listItems.forEach(item => {
        item.addEventListener('click', function() {
            // Loop through all list items to reset their styles
            listItems.forEach(li => {
                // Revert background and text color for the li
                li.classList.remove('bg-black', 'text-white');
                li.classList.add('bg-gray-300', 'hover:bg-gray-400');

                // Revert SVG color to default for all li elements
                const svg = li.querySelector('svg');
                if (svg) {
                    svg.classList.remove('text-white'); // Remove white color
                    svg.classList.add('text-gray-600'); // Add default gray color
                }
            });

            // Apply active styles to the clicked list item
            this.classList.remove('bg-gray-300', 'hover:bg-gray-400'); // Remove default/hover styles
            this.classList.add('bg-black', 'text-white'); // Add black background and white text

            // Change SVG color to white for the clicked list item
            const clickedSvg = this.querySelector('svg');
            if (clickedSvg) {
                clickedSvg.classList.remove('text-gray-600'); // Remove default gray color
                clickedSvg.classList.add('text-white'); // Add white color
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
  const menuBtn = document.getElementById('menu-btn');
  const closeBtn = document.getElementById('close-sidebar-button');
  const mobileMenu = document.getElementById('menu');
  const overlay = document.getElementById('menu-overlay');
  

  // Function to show Mobile Menu and Overlay
  const showMenu = () => {
      // First, ensure the menu is visible for the transition to occur
      // It should start hidden, but then immediately become flex-col (or block)
      mobileMenu.classList.remove('hidden');
      // If you were using 'flex' for display, you'd add: mobileMenu.classList.add('flex');
      // Since you have 'flex-col' as part of its always-on classes, just removing 'hidden' is enough
      // assuming 'flex-col' makes it display. If not, add 'flex' here.

      // Give the browser a moment to apply 'display: flex' before starting transform
      // This is a common trick to ensure the transition fires correctly from the hidden state.
      requestAnimationFrame(() => {
          mobileMenu.classList.remove('translate-x-full'); // Slide it into view
          mobileMenu.classList.add('translate-x-0');
      });


      // Show overlay first by removing hidden
      overlay.classList.remove('hidden');
      // Add opacity to start transition
      overlay.classList.add('opacity-40');
  };

  // Function to hide Mobile Menu and Overlay
  const hideMenu = () => {
      // Start sliding out the mobile menu
      mobileMenu.classList.remove('translate-x-0');
      mobileMenu.classList.add('translate-x-full');


      // Start fading out the overlay
      overlay.classList.remove('opacity-40');
      overlay.classList.add('opacity-0');

      // Wait for the mobile menu's slide-out transition to complete
      // before setting its display: none
      mobileMenu.addEventListener('transitionend', function mobileMenuTransitionHandler(event) {
          // Ensure the event is for 'transform' property, not other transitions
          if (event.propertyName === 'transform') {
              if (mobileMenu.classList.contains('translate-x-full')) {
                  mobileMenu.classList.add('hidden'); // Hide it after it slides out
              }
              mobileMenu.removeEventListener('transitionend', mobileMenuTransitionHandler);
          }
      });

      // Wait for the overlay's fade-out transition to complete
      // before setting its display: none
      overlay.addEventListener('transitionend', function overlayTransitionHandler(event) {
          // Ensure the event is for 'opacity' property, not other transitions
          if (event.propertyName === 'opacity') {
              if (overlay.classList.contains('opacity-0')) {
                  overlay.classList.add('hidden');
              }
              overlay.removeEventListener('transitionend', overlayTransitionHandler);
          }
      });
  };

  menuBtn.addEventListener('click', showMenu);
  closeBtn.addEventListener('click', hideMenu);
  overlay.addEventListener('click', hideMenu);

  // Optional: Close menu on window resize if it's open and transitions to desktop view
  window.addEventListener('resize', function() {
      if (window.innerWidth >= 1024 && !mobileMenu.classList.contains('hidden')) {
          hideMenu();
      }
  });

  // Services and Sub Services Expand and Collapse Menu
  const menuToggles = document.querySelectorAll('.menu-toggle');

  menuToggles.forEach(toggle => {
      const submenuId = toggle.dataset.target;
      const submenu = document.getElementById(submenuId);

      const toggleButton = toggle.querySelector('button');
      const arrowIcon = toggle.querySelector('.menu-arrow');

      if (submenu && toggleButton && arrowIcon) {
          toggle.addEventListener('click', function(event) {
              event.preventDefault();
              event.stopPropagation();

              const isExpanded = toggleButton.getAttribute('aria-expanded') === 'true';

              if (isExpanded) {
                  // Collapse logic
                  submenu.classList.remove('max-h-screen', 'opacity-100', 'flex'); // Remove flex when collapsing
                  submenu.classList.add('max-h-0', 'opacity-0');
                  toggleButton.setAttribute('aria-expanded', 'false');
                  arrowIcon.classList.remove('rotate-180');
                  submenu.addEventListener('transitionend', function handler() {
                      if (submenu.classList.contains('opacity-0')) {
                          submenu.classList.add('pointer-events-none');
                      }
                      submenu.removeEventListener('transitionend', handler);
                  });
              } else {
                  // Expand logic
                  submenu.classList.remove('max-h-0', 'opacity-0', 'pointer-events-none'); // Remove pointer-events-none before expanding
                  submenu.classList.add('max-h-screen', 'opacity-100', 'flex'); // Add flex when expanding
                  toggleButton.setAttribute('aria-expanded', 'true');
                  arrowIcon.classList.add('rotate-180');
              }
          });
      }
  });
});


// FUNCTIONALITY FOR HERO SLIDER
// 1. Import Swiper JS
import Swiper from 'swiper';

// 2. Import Swiper styles
import 'swiper/css';

// 3. Import the Autoplay module
import { Autoplay, Pagination } from 'swiper/modules'; // Import Autoplay and Pagination modules

// 3. Initialise after the DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const swiper = new Swiper('.swiper', {
        // Add the modules array to your Swiper configuration
        modules: [Autoplay, Pagination], // Tell Swiper to use these modules

        // Optional parameters
        direction: 'horizontal',
        loop: true,

        slidesPerView: 1,
        spaceBetween: 0,

        // Pagination
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            renderBullet: function (index, className) {
                const slideTitles = ["Slide 1", "Slide 2", "Slide 3"];
                return `
                    <button class="${className} w-2.5 h-2.5 rounded-full bg-white/20 backdrop-blur-md border border-white/30 shadow-md hover:bg-white/70 transition duration-300" aria-label="Go to ${slideTitles[index]}"></button>
                `;
            },
        },

        // Autoplay configuration
        autoplay: {
            delay: 5000, // controls delay of autoplay
            disableOnInteraction: false, // Continue autoplay even when user interacts
        },

        speed: 300, //Controls the speed of the swipe
    });
});


// ACCORDION SCRIPT
document.addEventListener('DOMContentLoaded', () => {
    const accordionItems = document.querySelectorAll('.accordion-item');

    accordionItems.forEach(item => {
      const header = item.querySelector('.accordion-header');
      const content = item.querySelector('.accordion-content');
      const icon = header.querySelector('svg');

      header.addEventListener('click', () => {
        const isExpanded = header.getAttribute('aria-expanded') === 'true';

        // Close others
        accordionItems.forEach(other => {
          if (other !== item) {
            other.querySelector('.accordion-header').setAttribute('aria-expanded', 'false');
            other.querySelector('.accordion-content').classList.add('hidden', 'scale-y-0', 'opacity-0');
            other.querySelector('.accordion-content').classList.remove('scale-y-100', 'opacity-100');
            other.querySelector('svg').classList.remove('rotate-180');
          }
        });

        // Toggle this one
        if (isExpanded) {
          header.setAttribute('aria-expanded', 'false');
          content.classList.add('scale-y-0', 'opacity-0');
          content.classList.remove('scale-y-100', 'opacity-100');
          setTimeout(() => content.classList.add('hidden'), 300); // wait for transition
          icon.classList.remove('rotate-180');
        } else {
          header.setAttribute('aria-expanded', 'true');
          content.classList.remove('hidden');
          setTimeout(() => {
            content.classList.remove('scale-y-0', 'opacity-0');
            content.classList.add('scale-y-100', 'opacity-100');
          }, 200); // tiny delay for smooth transition
          icon.classList.add('rotate-180');
        }
      });
    });
  });