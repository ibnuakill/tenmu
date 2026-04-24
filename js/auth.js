/**
 * AUTH.JS - Authentication Form Validation
 */

document.addEventListener("DOMContentLoaded", function () {
  // Setup password toggle
  setupPasswordToggle();

  // Setup form validation
  setupFormValidation();

  // Setup remember me
  setupRememberMe();
});

/**
 * Toggle password visibility
 */
function setupPasswordToggle() {
  const toggleButtons = document.querySelectorAll(".password-toggle");

  toggleButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const input = this.previousElementSibling;
      const icon = this.querySelector("i");

      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    });
  });
}

/**
 * Form validation for login/signup
 */
function setupFormValidation() {
  const forms = document.querySelectorAll(".auth-form");

  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }

      // Custom validation
      const username = form.querySelector('input[name="username"]');
      const password = form.querySelector('input[name="password"]');

      if (username && !validateUsername(username.value)) {
        e.preventDefault();
        showFieldError(username, "Username tidak valid");
        return false;
      }

      if (password && !validatePasswordStrength(password.value)) {
        e.preventDefault();
        showFieldError(password, "Password tidak memenuhi kriteria");
        return false;
      }

      this.classList.add("was-validated");
    });

    // Clear error on input
    const inputs = form.querySelectorAll("input");
    inputs.forEach((input) => {
      input.addEventListener("focus", function () {
        clearFieldError(this);
      });
    });
  });
}

/**
 * Validate username format
 */
function validateUsername(username) {
  if (username.length < 3 || username.length > 50) {
    return false;
  }
  // Alphanumeric, underscore, dash only
  const usernameRegex = /^[a-zA-Z0-9_-]+$/;
  return usernameRegex.test(username);
}

/**
 * Validate password strength
 */
function validatePasswordStrength(password) {
  if (password.length < 8) {
    return false;
  }
  // Must have letter and number
  const hasLetter = /[a-zA-Z]/.test(password);
  const hasNumber = /\d/.test(password);
  return hasLetter && hasNumber;
}

/**
 * Show field error
 */
function showFieldError(field, message) {
  field.classList.add("is-invalid");

  let errorDiv = field.nextElementSibling;
  if (errorDiv && errorDiv.classList.contains("invalid-feedback")) {
    errorDiv.remove();
  }

  const error = document.createElement("div");
  error.classList.add("invalid-feedback");
  error.textContent = message;
  field.parentNode.insertBefore(error, field.nextSibling);
}

/**
 * Clear field error
 */
function clearFieldError(field) {
  field.classList.remove("is-invalid");
  const errorDiv = field.nextElementSibling;
  if (errorDiv && errorDiv.classList.contains("invalid-feedback")) {
    errorDiv.remove();
  }
}

/**
 * Setup remember me functionality
 */
function setupRememberMe() {
  const rememberCheckbox = document.querySelector('input[name="remember_me"]');
  const usernameInput = document.querySelector('input[name="username"]');

  if (!rememberCheckbox || !usernameInput) return;

  // Load saved username if exists
  const savedUsername = localStorage.getItem("tenmu_username");
  if (savedUsername) {
    usernameInput.value = savedUsername;
    rememberCheckbox.checked = true;
  }

  // Save username on form submit
  const form = rememberCheckbox.closest("form");
  if (form) {
    form.addEventListener("submit", function () {
      if (rememberCheckbox.checked) {
        localStorage.setItem("tenmu_username", usernameInput.value);
      } else {
        localStorage.removeItem("tenmu_username");
      }
    });
  }
}

/**
 * Real-time password strength indicator
 */
function setupPasswordStrengthIndicator() {
  const passwordInput = document.querySelector('input[name="password"]');
  if (!passwordInput) return;

  passwordInput.addEventListener("input", function () {
    const strength = calculatePasswordStrength(this.value);
    updateStrengthIndicator(strength);
  });
}

/**
 * Calculate password strength
 */
function calculatePasswordStrength(password) {
  let strength = 0;

  if (password.length >= 8) strength++;
  if (password.length >= 12) strength++;
  if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
  if (/\d/.test(password)) strength++;
  if (/[^a-zA-Z\d]/.test(password)) strength++;

  return strength;
}

/**
 * Update strength indicator UI
 */
function updateStrengthIndicator(strength) {
  const indicator = document.querySelector(".password-strength");
  if (!indicator) return;

  const strengthLevels = {
    0: { label: "Very Weak", class: "strength-very-weak", width: "20%" },
    1: { label: "Weak", class: "strength-weak", width: "40%" },
    2: { label: "Fair", class: "strength-fair", width: "60%" },
    3: { label: "Good", class: "strength-good", width: "80%" },
    4: { label: "Strong", class: "strength-strong", width: "100%" },
    5: { label: "Very Strong", class: "strength-very-strong", width: "100%" },
  };

  const level = strengthLevels[strength];
  indicator.className = `password-strength ${level.class}`;
  indicator.style.width = level.width;
  indicator.textContent = level.label;
}
