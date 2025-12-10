// login_seller.js
// Seller login uses localStorage 'demo_users' and writes session to 'currentUser'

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

  function setSession(user) {
    // store minimal session
    const session = { id: user.id, name: user.name, email: user.email, role: user.role };
    localStorage.setItem(SESSION_KEY, JSON.stringify(session));
  }

  function clearSession() {
    localStorage.removeItem(SESSION_KEY);
  }

  function getSession() {
    try {
      const s = localStorage.getItem(SESSION_KEY);
      return s ? JSON.parse(s) : null;
    } catch (_) { return null; }
  }

  // DOM
  const form = document.getElementById('sellerLoginForm');
  const alertArea = document.getElementById('alertArea');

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
        Signed in as <strong>${session.name}</strong> (seller).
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

  // If already signed in as seller, show signed-in UI
  (function initFromSession() {
    const sess = getSession();
    if (sess && sess.role === 'seller') {
      renderSignedIn(sess);
    }
  })();

  // Form submit
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearAlert();

    const email = document.getElementById('email').value.trim().toLowerCase();
    const password = document.getElementById('password').value;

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

    if (user.role !== 'seller') {
      showAlert('This login is for sellers only. Use buyer login for buyer accounts.', 'warning');
      return;
    }

    if (user.verified === false) {
      showAlert(`Your seller account is pending admin verification. Please wait or contact admin.`, 'info');
      return;
    }

    // success
    setSession(user);
    renderSignedIn({ id: user.id, name: user.name, email: user.email, role: user.role });
  });

})();
