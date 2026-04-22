(function () {
  const form = document.getElementById('plannerForm');
  if (!form) return;

  const result = document.getElementById('plannerResult');
  const status = document.getElementById('plannerStatus');
  const saveBtn = document.getElementById('savePlanBtn');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    status.textContent = 'Generating itinerary...';
    result.textContent = 'Please wait...';

    const body = new FormData(form);
    const data = new URLSearchParams(body);

    try {
      const res = await fetch('/planner/generate', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': getCsrfToken() },
        body: data,
      });

      const json = await res.json();
      result.textContent = json.plan || 'No plan generated.';
      status.textContent = json.fallback
        ? 'Fallback/error response shown.'
        : 'AI response generated.';
    } catch (err) {
      result.textContent = 'Planner request failed.';
      status.textContent = 'Something went wrong.';
    }
  });

  if (saveBtn) {
    saveBtn.addEventListener('click', async () => {
      const planText = result.textContent.trim();

      if (!planText || planText === 'Your itinerary will appear here.') {
        status.textContent = 'Generate a plan first.';
        return;
      }

      try {
        if (window.firebaseReady && window.firestoreDb && window.firebaseAuth.currentUser) {
          await firestoreDb.collection('plans').add({
            userId: firebaseAuth.currentUser.uid,
            content: planText,
            createdAt: new Date().toISOString(),
          });
          status.textContent = 'Saved to Firestore.';
          return;
        }

        const plans = JSON.parse(localStorage.getItem('travel_plans') || '[]');
        plans.unshift({ content: planText, createdAt: new Date().toISOString() });
        localStorage.setItem('travel_plans', JSON.stringify(plans));
        status.textContent = 'Saved to localStorage.';
      } catch (err) {
        status.textContent = 'Save failed.';
      }
    });
  }
})();