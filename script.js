// Swiper coverflow for Standard & Classic section
document.addEventListener('DOMContentLoaded', function () {
  if (document.querySelector('.standard-classic-swiper')) {
    new Swiper('.standard-classic-swiper', {
      effect: 'coverflow',
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: 'auto',
      coverflowEffect: {
        rotate: 30,
        stretch: 0,
        depth: 200,
        modifier: 1,
        slideShadows: true,
      },
      pagination: {
        el: '.standard-classic-swiper .swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.standard-classic-swiper .swiper-button-next',
        prevEl: '.standard-classic-swiper .swiper-button-prev',
      },
    });
  }

  // Swiper coverflow for Solo & Accessible section
  if (document.querySelector('.solo-accessible-swiper')) {
    new Swiper('.solo-accessible-swiper', {
      effect: 'coverflow',
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: 'auto',
      coverflowEffect: {
        rotate: 30,
        stretch: 0,
        depth: 200,
        modifier: 1,
        slideShadows: true,
      },
      pagination: {
        el: '.solo-accessible-swiper .swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.solo-accessible-swiper .swiper-button-next',
        prevEl: '.solo-accessible-swiper .swiper-button-prev',
      },
    });
  }
});
// Enhance HavenStay website with dynamic styles and effects
document.addEventListener('DOMContentLoaded', function(){
  // 1. Gradient background
  document.body.style.background = 'linear-gradient(120deg, #79b5c4, #a1dc5f)';

  // 2. Animate all Book Now buttons
  const bookBtns = document.querySelectorAll('.book-now-btn, button.book-now-btn, button[type="submit"]');
  bookBtns.forEach(bookBtn => {
    bookBtn.style.background = '#4f46e5';
    bookBtn.style.color = '#fff';
    bookBtn.style.border = 'none';
    bookBtn.style.padding = '12px 32px';
    bookBtn.style.fontSize = '1.1rem';
    bookBtn.style.borderRadius = '25px';
    bookBtn.style.cursor = 'pointer';
    bookBtn.style.transition = 'transform 0.2s, box-shadow 0.2s, background 0.2s, color 0.2s';
    bookBtn.addEventListener('mouseenter', function() {
      bookBtn.style.transform = 'scale(1.08)';
      bookBtn.style.boxShadow = '0 4px 24px rgba(79,70,229,0.2)';
      bookBtn.style.background = '#3730a3';
    });
    bookBtn.addEventListener('mouseleave', function() {
      bookBtn.style.transform = 'scale(1)';
      bookBtn.style.boxShadow = 'none';
      bookBtn.style.background = '#4f46e5';
    });
  });


  // 3. Staggered fade-in and scale animation for room cards
  const roomArticles = document.querySelectorAll('section.rooms-grid article');
  roomArticles.forEach((card, i) => {
    card.style.opacity = 0;
    card.style.transform = 'translateY(60px) scale(0.95)';
    card.style.transition = 'opacity 0.7s cubic-bezier(.4,2,.6,1), transform 0.7s cubic-bezier(.4,2,.6,1)';
    setTimeout(() => {
      card.style.opacity = 1;
      card.style.transform = 'translateY(0) scale(1)';
    }, 200 + i * 120);
  });

  // 4. Consistent header background and nav link color
  const header = document.querySelector('header');
  if (header) {
    header.style.background = 'linear-gradient(90deg, #1a1a2e 0%, #2e2e4e 60%, #3c3c3c 100%)';
    header.style.transition = 'background 0.3s';
    header.querySelectorAll('a').forEach(a => a.style.color = '#fff');
    window.addEventListener('scroll', function() {
      if (window.scrollY > 30) {
        header.style.background = 'linear-gradient(90deg, #2e2e4e 0%, #3c3c3c 100%)';
        header.style.boxShadow = '0 2px 12px rgba(0,0,0,0.08)';
      } else {
        header.style.background = 'linear-gradient(90deg, #1a1a2e 0%, #2e2e4e 60%, #3c3c3c 100%)';
        header.style.boxShadow = 'none';
      }
      header.querySelectorAll('a').forEach(a => a.style.color = '#fff');
    });
  }

  // 5. Room card hover effect
  document.querySelectorAll('article').forEach(card => {
    if (card.classList.contains('centered-room-card')) {
      card.style.background = 'linear-gradient(135deg, #77e7ebff, #366f92de)'// Blue background for centered-room-card
      card.style.color = '#fff';
    } else {
      card.style.background = '#fff';
      card.style.color = '';
    }
    card.style.borderRadius = '18px';
    card.style.boxShadow = '0 2px 8px rgba(0,0,0,0.06)';
    card.style.padding = '18px';
    card.style.margin = '20px'; // Increased margin for more visible space
    card.style.transition = 'transform 0.2s, box-shadow 0.2s';
    card.addEventListener('mouseenter', function() {
      card.style.transform = 'translateY(-8px) scale(1.03)';
      card.style.boxShadow = '0 8px 32px rgba(79,70,229,0.13)';
    });
    card.addEventListener('mouseleave', function() {
      card.style.transform = 'none';
      card.style.boxShadow = '0 2px 8px rgba(0,0,0,0.06)';
    });
  });
  
  // Swiper coverflow for Suites & Luxury section
  if (document.querySelector('.suites-luxury-swiper')) {
    new Swiper('.suites-luxury-swiper', {
      effect: 'coverflow',
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: 'auto',
      coverflowEffect: {
        rotate: 30,
        stretch: 0,
        depth: 200,
        modifier: 1,
        slideShadows: true,
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
    });
  }
});
