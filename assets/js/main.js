// Navigation Scroll Effect
window.addEventListener('scroll', () => {
    const nav = document.querySelector('nav');
    if (window.scrollY > 50) {
        nav.style.padding = '0.5rem 0';
        nav.style.background = 'rgba(10, 10, 12, 0.95)';
    } else {
        nav.style.padding = '0';
        nav.style.background = 'rgba(10, 10, 12, 0.8)';
    }
});

// Mobile Menu (Simple implementation)
const menuBtn = document.createElement('div');
menuBtn.className = 'mobile-menu-btn';
menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
menuBtn.style.display = 'none';

if (window.innerWidth <= 768) {
    // Basic mobile logic could stay here
}
