(function () {
  const form = document.getElementById('chatForm');
  if (!form) return;

  const input = document.getElementById('chatInput');
  const messages = document.getElementById('chatMessages');

  function addBubble(text, type) {
    const div = document.createElement('div');
    div.className = `bubble ${type}`;
    div.textContent = text;
    messages.appendChild(div);
    messages.scrollTop = messages.scrollHeight;
    return div;
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const text = input.value.trim();
    if (!text) return;

    addBubble(text, 'user');
    input.value = '';

    const thinking = addBubble('Thinking...', 'bot');

    try {
      const res = await fetch('/chat/reply', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
          'X-CSRF-TOKEN': getCsrfToken(),
        },
        body: new URLSearchParams({ message: text }),
      });

      const json = await res.json();
      thinking.textContent = json.reply || 'No reply generated.';
    } catch (err) {
      thinking.textContent = 'Request failed.';
    }
  });
})();