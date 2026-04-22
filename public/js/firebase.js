(function () {
  const cfg = window.firebaseWebConfig || {};
  if (!cfg.apiKey || cfg.apiKey === 'YOUR_FIREBASE_API_KEY') {
    window.firebaseReady = false;
    return;
  }
  if (!firebase.apps.length) {
    firebase.initializeApp(cfg);
  }
  window.firebaseAuth = firebase.auth();
  window.firestoreDb = firebase.firestore();
  window.firebaseReady = true;
})();
