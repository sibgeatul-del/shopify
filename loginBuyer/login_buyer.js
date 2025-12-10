// login_buyer.js
// Buyer login uses localStorage 'demo_users' and writes session to 'currentUser'

(function () {
  const USERS_KEY = 'demo_users';
  const SESSION_KEY = 'currentUser';

  // Helpers
  function readUsers() {
    try {
      const raw = localStorage.getItem(USERS_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      console.error('Error parsing users from localStorage', e);
      return [];
    }
  }

  function setSession(user, remember = false) {
    // store minimal session; if remember=false we still store session but it's up to you to clear it later
    const session = { id: user.id, name: user.name, email: user.email, role: user.role };
    localStorage.setItem(SESSION_KEY, JSON.stringify(session));
    // optionally persist a flag for 'remember' (not used elsewhere but stored)
    if (remember) localStorage.setItem(SESSION_KEY + '_remember', '1');
    else localStorage.removeItem(SESSION_KEY + '_remember');
  }

  function clearSession() {
    localStorage.removeItem(SESSION_KEY);
    localStorage.removeItem(SESSION_KEY + '_remember');
  }

  function getSession() {
    try {
      const s = localStorage.getItem(SESSION_KEY);
      return s ? JSON.parse(s) : null;
    } catch (_) { return null; }
  }

  // DOM
  const form = document.getElementById('buyerLoginForm');
  const alertArea = document.getElementById('alertArea');
  const toggleBtn = document.getElementById('togglePwd');
  const passwordInput = document.getElementById('password');

  function showAlert(html, type = 'danger') {
    alertArea.innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${html}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `;
  }

  function clearAlert() { alertArea.innerHTML = ''; }

  function renderSignedIn(session) {
    // replace form with signed-in box
    const container = form.parentElement;
    container.innerHTML = `
      <div class="alert alert-success">
        Signed in as <strong>${session.name}</strong> (buyer).
        <div class="mt-2">
          <button id="logoutBtn" class="btn btn-sm btn-outline-dark">Logout</button>
          <a href="index.html" class="btn btn-sm btn-outline-primary ms-2">Go to homepage</a>
        </div>
      </div>
    `;
    document.getElementById('logoutBtn').addEventListener('click', () => {
      clearSession();
      location.reload();
    });
  }

  // If already signed in as buyer, show signed-in UI
  (function initFromSession() {
    const sess = getSession();
    if (sess && sess.role === 'buyer') {
      renderSignedIn(sess);
    }
  })();

  // Toggle password visibility
  toggleBtn.addEventListener('click', function () {
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      toggleBtn.textContent = 'Hide';
    } else {
      passwordInput.type = 'password';
      toggleBtn.textContent = 'Show';
    }
  });

  // Form submit
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearAlert();

    const email = document.getElementById('email').value.trim().toLowerCase();
    const password = document.getElementById('password').value;
    const remember = document.getElementById('remember').checked;

    if (!email || !password) {
      showAlert('Please enter email and password.');
      return;
    }

    const users = readUsers();
    const user = users.find(u => u.email && u.email.toLowerCase() === email);

    if (!user || user.password !== password) {
      showAlert('Invalid email or password.');
      return;
    }

    if (user.role !== 'buyer') {
      showAlert('This login is for buyers only. Use seller login for seller accounts.', 'warning');
      return;
    }

    // success
    setSession(user, remember);
    renderSignedIn({ id: user.id, name: user.name, email: user.email, role: user.role });
  });

})();
