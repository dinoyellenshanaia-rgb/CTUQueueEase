// assets/js/password-toggle.js - Accessible Show/Hide Password Toggle
document.addEventListener('click', function (event) {
  const btn = event.target.closest('[data-toggle-password]');
  if (!btn) return;

  const wrapper = btn.closest('.relative');
  const input = wrapper ? wrapper.querySelector('input') : null;
  if (!input) return;

  const isHidden = input.type === 'password';
  input.type = isHidden ? 'text' : 'password';

  const icon = btn.querySelector('i');
  if (icon) {
    icon.classList.toggle('fa-eye', !isHidden);
    icon.classList.toggle('fa-eye-slash', isHidden);
  }

  btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
  btn.setAttribute('title', isHidden ? 'Hide password' : 'Show password');
  btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
});
