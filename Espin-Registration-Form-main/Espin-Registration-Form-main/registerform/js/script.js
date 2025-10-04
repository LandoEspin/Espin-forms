//const form = document.getElementById('submitBtn');
const form = document.getElementById('registerForm');

const fields = {
  firstname: document.getElementById('firstname'),
  lastname: document.getElementById('lastname'),
  suffix: document.getElementById('suffix'),
  contact: document.getElementById('contactno'), 
  email: document.getElementById('email'),
  idno: document.getElementById('idno'),
  batch: document.getElementById('batch'),
  technology: document.getElementById('technology'),
};

const errors = {
  firstname: document.getElementById('firstnameError'),
  lastname: document.getElementById('lastnameError'),
  suffix: document.getElementById('suffixError'),
  contact: document.getElementById('contactError'),
  email: document.getElementById('emailError'),
  idno: document.getElementById('idnoError'),
  batch: document.getElementById('batchError'),
  technology: document.getElementById('technologyError'),
};

const successMessage = document.getElementById('successMessage');

form.addEventListener('submit', function (e) {
  e.preventDefault();

  console.log('Validation started');

  // Clear old errors and styling
  Object.entries(fields).forEach(([key, field]) => {
    field.classList.remove('input-error', 'input-success');
    if (errors[key]) errors[key].textContent = '';
  });
  successMessage.textContent = '';

  let valid = true;

  // Validate each field is filled
  Object.entries(fields).forEach(([key, field]) => {
    if (!field.value.trim()) {
      field.classList.add('input-error');
      errors[key].textContent = `${key.charAt(0).toUpperCase() + key.slice(1)} is required.`;
      valid = false;
    } else {
      field.classList.add('input-success');
    }
  });

  // Email format validation
  if (fields.email.value && !/\S+@\S+\.\S+/.test(fields.email.value)) {
    errors.email.textContent = 'Email format is invalid.';
    fields.email.classList.remove('input-success');
    fields.email.classList.add('input-error');
    valid = false;
  }

  if (valid) {
    successMessage.textContent = 'Registration successful!';
    form.reset();

    // Clear success classes after reset
    Object.values(fields).forEach(field => {
      field.classList.remove('input-error', 'input-success');
    });

  }
});
