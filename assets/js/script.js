// Mobile menu toggle
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);
        
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 80, // Offset 80px untuk header
                behavior: 'smooth'
            });
            
            // Close mobile menu if open
            const mobileMenu = document.getElementById('mobile-menu');
            if (!mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        }
    });
});

// Update active tab on scroll
window.addEventListener('scroll', function() {
    const sections = document.querySelectorAll('section[id]'); // Pilih section yang punya ID saja
    const navLinks = document.querySelectorAll('header nav a, #mobile-menu a');
    
    let currentSection = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (pageYOffset >= sectionTop - 100) { // Offset 100px agar lebih akurat
            currentSection = '#' + section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active-tab');
        if (link.getAttribute('href') === currentSection) {
            link.classList.add('active-tab');
        }
    });

    // Handle case for the very top of the page (Dashboard)
    if (window.pageYOffset < 500) { // Jika scroll di bagian atas
        navLinks.forEach(link => {
            if (link.getAttribute('href') !== '#dashboard') {
                link.classList.remove('active-tab');
            } else {
                link.classList.add('active-tab');
            }
        });
    }
});