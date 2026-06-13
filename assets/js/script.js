document.addEventListener('DOMContentLoaded', function () {

  // ---- Session Countdown Timer ----
  const timerEl = document.getElementById('session-timer');
  if (timerEl) {
    const loginTime  = parseInt(timerEl.dataset.loginTime, 10);
    const maxAge     = 300; // 5 minutes in seconds

    function updateTimer() {
      const elapsed   = Math.floor(Date.now() / 1000) - loginTime;
      const remaining = maxAge - elapsed;

      if (remaining <= 0) {
        timerEl.textContent = 'Session expired';
        timerEl.style.color = '#dc3545';
        // Redirect to logout — PHP will also catch this, this is just UX
        window.location.href = timerEl.dataset.logoutUrl || 'logout.php';
        return;
      }

      const mins = Math.floor(remaining / 60);
      const secs = remaining % 60;
      timerEl.textContent = mins + ':' + String(secs).padStart(2, '0');

      if (remaining <= 60) {
        timerEl.style.color = '#fd7e14';
      } else {
        timerEl.style.color = '';
      }

      setTimeout(updateTimer, 1000);
    }

    updateTimer();
  }

});
