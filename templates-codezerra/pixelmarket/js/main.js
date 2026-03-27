document.querySelectorAll('.download-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const productName = btn.dataset.name;
    const msg = document.getElementById('message');
    msg.textContent = `✅ ${productName} download started (demo).`;
    msg.style.display = 'block';
    setTimeout(() => msg.style.display = 'none', 3000);
    // In a real scenario, you'd trigger a file download here
  });
});