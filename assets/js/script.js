// ===================================
// KODE ANDA YANG SUDAH ADA (JANGAN DIUBAH)
// ===================================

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


// ======================================================
// KODE BARU UNTUK SLIDESHOW (TAMBAHKAN DI BAWAH INI)
// ======================================================

// Pastikan kode ini berjalan setelah semua HTML dimuat
document.addEventListener("DOMContentLoaded", function() {
    
    // Cari elemen section dengan ID 'dashboard'
    const heroSection = document.getElementById('dashboard');

    // Jika elemennya tidak ditemukan, hentikan eksekusi agar tidak error
    if (!heroSection) {
        console.error("Elemen dengan ID 'dashboard' tidak ditemukan.");
        return;
    }
    
    // 1. Definisikan daftar gambar Anda di sini
    const backgroundImages = [
        'assets/image/ikrar.jpg',
    ];

    let currentImageIndex = 0;

    function changeBackgroundImage() {
        // Ganti gambar latar belakang section
        heroSection.style.backgroundImage = `url('${backgroundImages[currentImageIndex]}')`;
        
        // Pindah ke indeks gambar berikutnya untuk pemanggilan selanjutnya
        // Menggunakan modulus (%) agar kembali ke 0 setelah gambar terakhir
        currentImageIndex = (currentImageIndex + 1) % backgroundImages.length;
    }

    // Ganti gambar untuk pertama kali saat halaman dimuat
    changeBackgroundImage();

    // Atur interval untuk mengganti gambar setiap 5 detik (5000 milidetik)
    setInterval(changeBackgroundImage, 5000); 
});