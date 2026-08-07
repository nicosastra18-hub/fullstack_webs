document.addEventListener('DOMContentLoaded', () => {
    // 1. Inisialisasi AOS Animation
    if (typeof AOS !== 'undefined') {
      AOS.init({
        duration: 800,
        once: false,
        mirror: true,
        easing: 'ease-out-cubic'
      });
    }
  
    // 2. Sticky Navbar Effect saat Scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        navbar.classList.add('glassmorphism', 'py-3', 'shadow-lg', 'shadow-sky-950/20');
        navbar.classList.remove('bg-transparent', 'py-5');
      } else {
        navbar.classList.remove('glassmorphism', 'py-3', 'shadow-lg', 'shadow-sky-950/20');
        navbar.classList.add('bg-transparent', 'py-5');
      }
    });
  
    // 3. Mobile Menu Toggle
    const menuBtn = document.getElementById('menu-btn');
    const menuIcon = document.getElementById('menu-icon');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-link');
  
    if (menuBtn && mobileMenu) {
      menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
        if (mobileMenu.classList.contains('hidden')) {
          menuIcon.className = 'fa-solid fa-bars text-2xl';
        } else {
          menuIcon.className = 'fa-solid fa-xmark text-2xl';
        }
      });
  
      mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
          mobileMenu.classList.add('hidden');
          menuIcon.className = 'fa-solid fa-bars text-2xl';
        });
      });
    }
  
    // 4. Contact Form Handler
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
      contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        alert('Terima kasih! Pesan Anda telah terkirim.');
        contactForm.reset();
      });
    }
  
    // 5. BorderGlow Card Mouse Tracking Effect
    const glowCards = document.querySelectorAll('.border-glow-card');
    glowCards.forEach(card => {
      card.addEventListener('pointermove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        const cx = rect.width / 2;
        const cy = rect.height / 2;
        const dx = x - cx;
        const dy = y - cy;
  
        const radians = Math.atan2(dy, dx);
        let degrees = radians * (180 / Math.PI) + 90;
        if (degrees < 0) degrees += 360;
  
        card.style.setProperty('--cursor-angle', `${degrees.toFixed(2)}deg`);
      });
    });
  });