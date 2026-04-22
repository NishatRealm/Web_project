(function () {
  const logoutBtn = document.getElementById('logoutBtn');
  if (!logoutBtn) return;

  const profileName = document.getElementById('profileName');
  const profileEmail = document.getElementById('profileEmail');
  const authStatus = document.getElementById('authStatus');
  const tripCount = document.getElementById('tripCount');
  const journalCount = document.getElementById('journalCount');

  async function updateProfile(user) {
    if (!user) {
      authStatus.textContent = 'Guest';
      profileName.textContent = 'Traveler';
      profileEmail.textContent = 'Not signed in';
      journalCount.textContent = JSON.parse(localStorage.getItem('travel_journals') || '[]').length;
      tripCount.textContent = JSON.parse(localStorage.getItem('travel_plans') || '[]').length;
      return;
    }

    authStatus.textContent = 'Signed in';
    profileName.textContent = user.displayName || 'Traveler';
    profileEmail.textContent = user.email || '';

    if (window.firestoreDb) {
      const [journals, plans] = await Promise.all([
        firestoreDb.collection('journals').where('userId', '==', user.uid).get(),
        firestoreDb.collection('plans').where('userId', '==', user.uid).get(),
      ]);
      journalCount.textContent = journals.size;
      tripCount.textContent = plans.size;
    }
  }

  if (window.firebaseReady && window.firebaseAuth) {
    firebaseAuth.onAuthStateChanged(updateProfile);
    logoutBtn.addEventListener('click', async () => {
      await firebaseAuth.signOut();
      window.location.href = '/login';
    });
  } else {
    updateProfile(null);
    logoutBtn.textContent = 'Back to login';
    logoutBtn.addEventListener('click', () => { window.location.href = '/login'; });
  }
})();
