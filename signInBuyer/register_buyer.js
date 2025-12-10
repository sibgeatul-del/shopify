// register_buyer.js
// Uses localStorage key 'demo_users' shared with seller registration.
// New buyers are saved with role: 'buyer' and verified: true.

(function () {
  const KEY = 'demo_users';

  // Helpers
  function readUsers() {
    try {
      const raw = localStorage.getItem(KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      console.error('Could not parse users from localStorage', e);
      return [];
    }
  }

  function saveUsers(users) {
    localStorage.setItem(KEY, JSON.stringify(users));
  }

  function nextId(users) {
    if (!users.length) return 1;
    return Math.max(...users.map(u => u.id || 0)) + 1;
  }

  function isEmailValid(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  // DOM
  const form = document.getElementById('registerForm');
  const alertArea = document.getElementById('alertArea');

  function showAlert(message, type = 'danger') {
    alertArea.innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `;
  }

  function clearAlert() { alertArea.innerHTML = ''; }

  // Submit handler
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    clearAlert();

    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim().toLowerCase();
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirmPassword').value;
    const phone = document.getElementById('phone').value.trim();
    const autoLogin = document.getElementById('autoLogin').checked;

    // Validation
    if (!name) { showAlert('Please enter your full name.'); return; }
    if (!email) { showAlert('Please enter an email address.'); return; }
    if (!isEmailValid(email)) { showAlert('Please enter a valid email address.'); return; }
    if (!password) { showAlert('Please enter a password.'); return; }
    if (password.length < 6) { showAlert('Password should be at least 6 characters.'); return; }
    if (password !== confirm) { showAlert('Passwords do not match.'); return; }

    // Check duplicates
    const users = readUsers();
    const exists = users.some(u => u.email.toLowerCase() === email);
    if (exists) {
      showAlert('An account with that email already exists. Try signing in or use another email.');
      return;
    }

    // Create buyer user (verified: true)
    const newUser = {
      id: nextId(users),
      name,
      email,
      password,        // demo-only: store plaintext in localStorage (not secure)
      phone: phone || null,
      role: 'buyer',
      verified: true,
      createdAt: new Date().toISOString()
    };

    users.push(newUser);
    saveUsers(users);

    // Success
    const successMsg = `
      <div>
        <strong>Account created successfully.</strong>
        <div class="mt-2">You can now <a href="login_buyer.html">Sign in</a> as <strong>${name}</strong>.</div>
      </div>
    `;
    showAlert(successMsg, 'success');

    // Auto-login: allowed for buyers
    if (autoLogin) {
      try {
        localStorage.setItem('currentUser', JSON.stringify({
          id: newUser.id,
          name: newUser.name,
          email: newUser.email,
          role: newUser.role
        }));
        showAlert(`<strong>Signed in.</strong> You are now signed in as <strong>${newUser.name}</strong>.`, 'success');
      } catch (e) {
        console.warn('Could not set session in localStorage', e);
      }
    }

    // Reset form
    form.reset();
  });

  // Optional: prefill email from query param ?email=...
  (function prefillFromQuery() {
    try {
      const params = new URLSearchParams(location.search);
      const e = params.get('email');
      if (e) document.getElementById('email').value = e;
    } catch (e) {}
  })();

})();
