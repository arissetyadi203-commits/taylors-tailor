(function () {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function onScroll() {
    const header = document.querySelector('.tt-sticky-header');
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 12);
  }

  function hideToast(element) {
    if (!element) return;
    if (reducedMotion || !element.animate) {
      element.classList.add('hidden');
      return;
    }
    const anim = element.animate(
      [{ opacity: 1, transform: 'translateY(0)' }, { opacity: 0, transform: 'translateY(-8px)' }],
      { duration: 180, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' }
    );
    anim.onfinish = () => {
      element.classList.add('hidden');
      anim.cancel();
    };
  }

  window.TTMotion = {
    refresh() {},
    cartFeedback(button, toast, count) {
      if (reducedMotion) return;
      if (button && button.animate) {
        button.animate(
          [{ transform: 'scale(1)' }, { transform: 'scale(0.97)' }, { transform: 'scale(1)' }],
          { duration: 200, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' }
        );
      }
      if (toast && toast.animate) {
        toast.animate(
          [{ opacity: 0, transform: 'translateY(-10px) scale(0.98)' }, { opacity: 1, transform: 'translateY(0) scale(1)' }],
          { duration: 280, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' }
        );
      }
      if (count && count.animate) {
        count.animate(
          [{ transform: 'scale(1.28)' }, { transform: 'scale(1)' }],
          { duration: 280, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' }
        );
      }
    },
    hideToast
  };

  function init() {
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();
