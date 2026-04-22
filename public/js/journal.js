(function () {
  const form = document.getElementById('journalForm');
  if (!form) return;
  const list = document.getElementById('journalList');
  const refreshBtn = document.getElementById('refreshJournalBtn');

  async function loadEntries() {
    list.innerHTML = '<p class="muted">Loading entries...</p>';
    let entries = [];

    if (window.firebaseReady && window.firestoreDb && window.firebaseAuth.currentUser) {
      const snap = await firestoreDb.collection('journals')
        .where('userId', '==', firebaseAuth.currentUser.uid)
        .get();
      entries = snap.docs.map(d => ({ id: d.id, ...d.data() }));
    } else {
      entries = JSON.parse(localStorage.getItem('travel_journals') || '[]');
    }

    if (!entries.length) {
      list.innerHTML = '<p class="muted">No journal entries yet.</p>';
      return;
    }

    list.innerHTML = entries.map(item => `
      <article class="journal-item">
        <h4>${item.title || 'Untitled entry'}</h4>
        <p class="muted small">${item.createdAt || ''}</p>
        <p>${item.content || ''}</p>
      </article>
    `).join('');
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const title = document.getElementById('journalTitle').value.trim();
    const content = document.getElementById('journalContent').value.trim();
    const entry = { title, content, createdAt: new Date().toLocaleString() };

    if (window.firebaseReady && window.firestoreDb && window.firebaseAuth.currentUser) {
      entry.userId = firebaseAuth.currentUser.uid;
      await firestoreDb.collection('journals').add(entry);
    } else {
      const items = JSON.parse(localStorage.getItem('travel_journals') || '[]');
      items.unshift(entry);
      localStorage.setItem('travel_journals', JSON.stringify(items));
    }

    form.reset();
    loadEntries();
  });

  refreshBtn.addEventListener('click', loadEntries);

  if (window.firebaseReady && window.firebaseAuth) {
    firebaseAuth.onAuthStateChanged(() => loadEntries());
  } else {
    loadEntries();
  }
})();
