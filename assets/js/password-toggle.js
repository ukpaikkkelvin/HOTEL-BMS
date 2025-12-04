
(function() {
  function togglePassword(btn) {
    const wrap = btn.closest('.password-wrap');
    if (!wrap) return;
    const input = wrap.querySelector('input[type="password"], input[data-password="true"]');
    if (!input) return;

    const currentlyHidden = input.type === 'password';
    
    input.setAttribute('data-password', 'true');
    input.type = currentlyHidden ? 'text' : 'password';

   
    btn.setAttribute('aria-pressed', currentlyHidden ? 'true' : 'false');
    btn.setAttribute('aria-label', currentlyHidden ? 'Hide password' : 'Show password');

   
    const live = wrap.querySelector('[aria-live]');
    if (live) {
      live.textContent = currentlyHidden ? 'Password shown' : 'Password hidden';
    }

    
    const icon = btn.querySelector('i');
    if (icon) {
      icon.classList.add('toggle-anim');
      
      const nowVisible = input.type === 'text';
      icon.classList.toggle('fa-eye', !nowVisible);
      icon.classList.toggle('fa-eye-slash', nowVisible);
      setTimeout(() => icon.classList.remove('toggle-anim'), 300);
    }
  }

  function isActivationKey(e) {
    return e.key === 'Enter' || e.key === ' ' || e.keyCode === 13 || e.keyCode === 32;
  }

 
  document.addEventListener('click', function(e) {
    const btn = e.target.closest('[data-password-toggle]');
    if (!btn) return;
    e.preventDefault();
    togglePassword(btn);
  });

  
  document.addEventListener('keydown', function(e) {
    const btn = e.target.closest('[data-password-toggle]');
    if (!btn) return;
    if (isActivationKey(e)) {
      e.preventDefault();
      togglePassword(btn);
    }
  });
})();
