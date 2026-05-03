// script.js

// Smooth Scroll untuk semua link
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e){
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target){
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Highlight menu saat scroll
const sections = document.querySelectorAll('section, .about, .menu, .gallary, .review, .order');
const navLinks = document.querySelectorAll('nav ul li a');

window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop - 50;
        if(pageYOffset >= sectionTop) current = section.getAttribute('id');
    });
    navLinks.forEach(link => {
        link.classList.remove('active');
        if(link.getAttribute('href') === '#' + current) link.classList.add('active');
    });
});

// Toggle menu icon (mobile)
const menuIcon = document.querySelector('.icon i.fa-magnifying-glass');
const nav = document.querySelector('nav ul');
menuIcon.addEventListener('click', () => {
    nav.classList.toggle('show');
});

// Add simple hover effect for menu cards
const menuCards = document.querySelectorAll('.menu_card');
menuCards.forEach(card => {
    card.addEventListener('mouseenter', () => card.classList.add('hover'));
    card.addEventListener('mouseleave', () => card.classList.remove('hover'));
});

// Scroll animation for gallery images
const galleryImages = document.querySelectorAll('.gallary_image');
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if(entry.isIntersecting){
            entry.target.classList.add('show');
        }
    });
}, { threshold: 0.2 });

galleryImages.forEach(img => observer.observe(img));


// Penjelasan singkat:
// Smooth scroll untuk semua link ke section.
// Highlight menu sesuai section saat scroll.
// Toggle menu untuk mobile (ikon kaca pembesar).
// Hover effect sederhana di card menu.
// Animasi masuk untuk gambar gallery saat terlihat.