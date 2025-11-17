document.addEventListener('DOMContentLoaded', () => {
  const wrapper = document.querySelector('.testi-wrapper');
  const track = document.querySelector('.testi-track');
  if (!wrapper || !track) return;

  const step = () => {
    const card = track.querySelector('.testi-card');
    if (!card) return;
    const gap = parseInt(getComputedStyle(track).gap || '16', 10);
    const delta = card.getBoundingClientRect().width + gap;

    // If near the end, jump back to start smoothly
    if (track.scrollLeft + wrapper.clientWidth + delta >= track.scrollWidth) {
      track.scrollTo({ left: 0, behavior: 'smooth' });
    } else {
      track.scrollBy({ left: delta, behavior: 'smooth' });
    }
  };

  let timer = setInterval(step, 3000);

  // Pause on hover for UX
  wrapper.addEventListener('mouseenter', () => clearInterval(timer));
  wrapper.addEventListener('mouseleave', () => { timer = setInterval(step, 3000); });
});
