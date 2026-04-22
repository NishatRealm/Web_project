function getCsrfToken() {
  const el = document.querySelector('meta[name="csrf-token"]');
  return el ? el.getAttribute('content') : '';
}

function redirectIfLoggedIn() {
  if (!window.firebaseReady || !window.firebaseAuth) return;
  firebaseAuth.onAuthStateChanged((user) => {
    if (user && (location.pathname === '/login' || location.pathname === '/signup')) {
      window.location.href = '/explore';
    }
  });
}

function attachAuthForms() {
  const loginForm = document.getElementById('loginForm');
  const signupForm = document.getElementById('signupForm');

  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const errorEl = document.getElementById('loginError');
      errorEl.textContent = '';

      if (!window.firebaseReady) {
        errorEl.textContent = 'Firebase config missing. Add FIREBASE keys in .env first.';
        return;
      }

      const email = document.getElementById('loginEmail').value.trim();
      const password = document.getElementById('loginPassword').value.trim();
      try {
        await firebaseAuth.signInWithEmailAndPassword(email, password);
        window.location.href = '/explore';
      } catch (err) {
        errorEl.textContent = err.message || 'Login failed.';
      }
    });
  }

  if (signupForm) {
    signupForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const errorEl = document.getElementById('signupError');
      errorEl.textContent = '';
      const password = document.getElementById('signupPassword').value;
      const confirm = document.getElementById('signupConfirmPassword').value;
      if (password !== confirm) {
        errorEl.textContent = 'Passwords do not match.';
        return;
      }
      if (!window.firebaseReady) {
        errorEl.textContent = 'Firebase config missing. Add FIREBASE keys in .env first.';
        return;
      }
      try {
        const email = document.getElementById('signupEmail').value.trim();
        const name = document.getElementById('signupName').value.trim();
        const cred = await firebaseAuth.createUserWithEmailAndPassword(email, password);
        if (name) {
          await cred.user.updateProfile({ displayName: name });
        }
        window.location.href = '/login';
      } catch (err) {
        errorEl.textContent = err.message || 'Sign up failed.';
      }
    });
  }
}

redirectIfLoggedIn();
attachAuthForms();
