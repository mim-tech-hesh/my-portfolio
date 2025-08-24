// public/js/script.js
document.addEventListener('DOMContentLoaded', () => {
  // Contact form validation (front-end only)
  const form = document.getElementById('contactForm');
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('name');
      const email = document.getElementById('email');
      const message = document.getElementById('message');
      let valid = true;

      [name, email, message].forEach(el => {
        if (!el.value.trim()) {
          el.classList.add('is-invalid');
          valid = false;
        } else {
          el.classList.remove('is-invalid');
        }
      });

      // simple email check
      if (!/^\S+@\S+\.\S+$/.test(email.value)) {
        email.classList.add('is-invalid');
        valid = false;
      }

      const result = document.getElementById('formResult');
      if (valid) {
        result.innerHTML = '<div class="alert alert-success">Thanks! Your message was sent (demo).</div>';
        form.reset();
      } else {
        result.innerHTML = '<div class="alert alert-danger">Please fix the errors and try again.</div>';
      }
    });
  }
});
