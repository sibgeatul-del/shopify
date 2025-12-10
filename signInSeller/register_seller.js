// register_seller.js
// Shares the same localStorage key 'demo_users' as buyer registration.
// New sellers are saved with role: 'seller' and verified: false.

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
  const form = document.getElementById('sellerForm');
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

    const shopName = document.getElementById('shopName').value.trim();
    const ownerName = document.getElementById('ownerName').value.trim();
    const email = document.getElementById('s-email').value.trim().toLowerCase();
    const password = document.getElementById('s-password').value;
    const confirm = document.getElementById('s-confirm').value;
    const phone = document.getElementById('phone').value.trim();
    const category = document.getElementById('category').value;
    const autoLogin = document.getElementById('autoLogin').checked;

    // Validation
    if (!shopName) { showAlert('Please enter your shop or business name.'); return; }
    if (!ownerName) { showAlert('Please enter owner full name.'); return; }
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

    // Create seller user (verified: false)
    const newUser = {
      id: nextId(users),
      name: ownerName,
      shopName: shopName,
      email,
      password,          // demo-only: store plaintext in localStorage (not secure)
      phone: phone || null,
      category: category || null,
      role: 'seller',
      verified: false,
      createdAt: new Date().toISOString()
    };

    users.push(newUser);
    saveUsers(users);

    // Notify success and explain verification step
    const successMsg = `
      <div>
        <strong>Seller account created.</strong>
        <div class="mt-2">Your account is <strong>pending verification</strong> by an admin. Once verified, you will be able to sign in at the seller login page.</div>
        <div class="mt-2"><a href="login_seller.html">Go to Seller Login</a></div>
      </div>
    `;
    showAlert(successMsg, 'success');

    // Auto-login behavior: DO NOT sign-in unverified sellers.
    if (autoLogin) {
      if (newUser.verified) {
        try {
          localStorage.setItem('currentUser', JSON.stringify({
            id: newUser.id,
            name: newUser.name,
            role: newUser.role,
            email: newUser.email
          }));
          showAlert(`<strong>Signed in.</strong> You are now signed in as <strong>${newUser.name}</strong>.`, 'success');
        } catch (e) {
          console.warn('Could not set session in localStorage', e);
        }
      } else {
        // can't auto-login unverified sellers
        showAlert(`<strong>Account created but not signed in.</strong> Admin verification is required before sellers can sign in. Check back later or contact admin.`, 'info');
      }
    }

    // Reset form
    form.reset();
  });

  // Optional: prefill shop name or email from query param ?email=...&shop=...
  (function prefillFromQuery() {
    try {
      const params = new URLSearchParams(location.search);
      const e = params.get('email');
      const s = params.get('shop');
      if (e) document.getElementById('s-email').value = e;
      if (s) document.getElementById('shopName').value = s;
    } catch (e) {}
  })();

})();
