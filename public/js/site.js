document.addEventListener('DOMContentLoaded', () => {
  const fileInput = document.getElementById('artwork-image');
  const preview = document.getElementById('upload-preview');
  if (fileInput && preview) {
    fileInput.addEventListener('change', () => {
      const file = fileInput.files && fileInput.files[0];
      if (!file) return;
      if (!file.type.startsWith('image/')) return;
      const url = URL.createObjectURL(file);
      preview.innerHTML = `<img src="${url}" alt="Selected artwork preview">`;
    });
  }

  const lightbox = document.getElementById('lightbox');
  if (lightbox) {
    document.querySelectorAll('.image-open').forEach(button => {
      button.addEventListener('click', () => {
        lightbox.querySelector('img').src = button.dataset.image;
        lightbox.querySelector('h3').textContent = button.dataset.title || '';
        lightbox.querySelector('p').textContent = button.dataset.description || '';
        lightbox.classList.add('open');
        lightbox.setAttribute('aria-hidden', 'false');
      });
    });
    const close = () => { lightbox.classList.remove('open'); lightbox.setAttribute('aria-hidden', 'true'); };
    lightbox.querySelector('.lightbox-close').addEventListener('click', close);
    lightbox.addEventListener('click', e => { if (e.target === lightbox) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
  }
});
