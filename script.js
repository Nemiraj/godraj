document.addEventListener("DOMContentLoaded", function () {
    // Select all elements with the class 'open_close_menu'
    const toggles = document.querySelectorAll('.open_close_menu');
    const menu = document.querySelector('.main-menu');
    const layer = document.querySelector('.layer');

    toggles.forEach(toggle => {
        toggle.addEventListener('click', function (e) {
            e.preventDefault(); // Prevent default anchor jump

            // Toggle active class on menu and overlay layer
            menu.classList.toggle('active');
            if (layer) layer.classList.toggle('active');
        });
    });

    // Close menu when clicking a link inside the mobile menu
    const navLinks = document.querySelectorAll('.nav-link-custom');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) { // Only on mobile
                menu.classList.remove('active');
                if (layer) layer.classList.remove('active');
            }
        });
    });
});