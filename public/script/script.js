function setupAdultModalInterception(container) {
  const modal = document.getElementById('adult-modal');
  const btnCancel = document.getElementById('adult-cancel');
  const btnContinue = document.getElementById('adult-continue');

  if (!container || !modal || !btnCancel || !btnContinue) {
    return;
  }

  let pendingUrl = null;
  let lastFocusedEl = null;

  const openModal = (url) => {
    pendingUrl = url;
    lastFocusedEl = document.activeElement;

    modal.classList.remove('hidden');
    modal.setAttribute('aria-hidden', 'false');

    btnContinue.focus();
    document.documentElement.style.overflow = 'hidden';
  };

  const closeModal = () => {
    modal.classList.add('hidden');
    modal.setAttribute('aria-hidden', 'true');

    document.documentElement.style.overflow = '';

    if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
      lastFocusedEl.focus();
    }

    pendingUrl = null;
  };

  modal.addEventListener('click', (event) => {
    const clickedBackdrop =
      event.target === modal || event.target === modal.firstElementChild;

    if (clickedBackdrop) {
      closeModal();
    }
  });

  btnCancel.addEventListener('click', closeModal);

  btnContinue.addEventListener('click', () => {
    if (!pendingUrl) {
      return;
    }

    window.open(pendingUrl, '_blank', 'noopener');
    closeModal();
  });

  document.addEventListener('keydown', (event) => {
    if (modal.classList.contains('hidden')) {
      return;
    }

    if (event.key === 'Escape') {
      event.preventDefault();
      closeModal();
    }

    if (event.key === 'Enter') {
      event.preventDefault();
      btnContinue.click();
    }
  });

  container.addEventListener('click', (event) => {
    const anchor = event.target.closest('a');

    if (!anchor || !container.contains(anchor)) {
      return;
    }

    event.preventDefault();

    const url = anchor.getAttribute('data-target') || anchor.href;

    openModal(url);
  });
}

document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('link-container');
  setupAdultModalInterception(container);
});