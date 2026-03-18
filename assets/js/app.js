document.querySelectorAll('.tilt-card').forEach((card) => {
  card.addEventListener('mousemove', (event) => {
    const rect = card.getBoundingClientRect();
    const rotateX = ((event.clientY - rect.top) / rect.height - 0.5) * -8;
    const rotateY = ((event.clientX - rect.left) / rect.width - 0.5) * 10;
    card.style.transform = `translateY(-8px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
  });

  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
  });
});

const clipFrame = document.querySelector('[data-clip-frame]');
if (clipFrame) {
  const source = clipFrame.getAttribute('src');
  const joiner = source.includes('?') ? '&' : '?';
  clipFrame.setAttribute('src', `${source}${joiner}autoplay=1&mute=1`);

  window.setTimeout(() => {
    clipFrame.setAttribute('src', 'about:blank');
    const container = document.querySelector('[data-clip-container]');
    if (container) {
      container.innerHTML = '<div class="clip-ended"><h3>Preview complete</h3><p>The 10-minute opening clip has ended. Use the trailer button to start it again.</p></div>';
    }
  }, 600000);
}
