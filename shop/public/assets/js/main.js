(() => {
  const slider = document.querySelector('[data-slider]');
  if (!slider) return;

  const slides = Array.from(slider.querySelectorAll('.slide'));
  let index = 0;

  const setActive = (next) => {
    slides.forEach((slide, i) => {
      slide.classList.toggle('is-active', i === next);
    });
  };

  setInterval(() => {
    index = (index + 1) % slides.length;
    setActive(index);
  }, 6000);
})();
