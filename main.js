const menuToggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');
if (menuToggle && menu) {
  menuToggle.addEventListener('click', () => menu.classList.toggle('open'));
}

document.querySelectorAll('[data-auto-hide]').forEach((flash) => {
  setTimeout(() => {
    flash.style.transition = 'opacity .4s ease, transform .4s ease';
    flash.style.opacity = '0';
    flash.style.transform = 'translateY(-6px)';
    setTimeout(() => flash.remove(), 400);
  }, 3200);
});

const backToTop = document.querySelector('[data-back-to-top]');
if (backToTop) {
  const toggleButton = () => {
    backToTop.classList.toggle('show', window.scrollY > 260);
  };
  toggleButton();
  window.addEventListener('scroll', toggleButton, { passive: true });
  backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

const revealItems = document.querySelectorAll('[data-reveal]');
if ('IntersectionObserver' in window && revealItems.length) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.14 });
  revealItems.forEach((item) => observer.observe(item));
} else {
  revealItems.forEach((item) => item.classList.add('revealed'));
}

const counters = document.querySelectorAll('[data-count]');
const animateCounter = (el) => {
  const target = Number(el.dataset.count || 0);
  const duration = 1200;
  const start = performance.now();
  const step = (now) => {
    const progress = Math.min((now - start) / duration, 1);
    el.textContent = Math.floor(progress * target).toLocaleString('vi-VN');
    if (progress < 1) requestAnimationFrame(step);
  };
  requestAnimationFrame(step);
};
if ('IntersectionObserver' in window && counters.length) {
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting && !entry.target.dataset.done) {
        entry.target.dataset.done = '1';
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.4 });
  counters.forEach((counter) => counterObserver.observe(counter));
}

const form = document.querySelector('[data-search-form]');
if (form) {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const type = form.querySelector('[name="type"]').value;
    const budget = form.querySelector('[name="budget"]').value;
    const duration = form.querySelector('[name="duration"]').value;

    const map = {
      location: '?controller=location&action=index',
      tour: '?controller=tour&action=index',
      hotel: '?controller=hotel&action=index',
      blog: '?controller=blog&action=index'
    };
    let target = map[type] || '?controller=location&action=index';
    if (budget || duration) {
      target += `#goi-y-${budget || 'all'}-${duration || 'all'}`;
    }
    window.location.href = `${baseUrl}/index.php${target}`;
  });
}


const baseUrl = document.body?.dataset.baseUrl || "";
