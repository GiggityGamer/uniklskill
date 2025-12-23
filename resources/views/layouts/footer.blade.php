<!-- resources/views/footer.blade.php -->

<!-- ✅ Sticky Footer -->
<style>
  html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
  }

  main {
    flex: 1; /* Ensures main content takes up available space */
  }

  footer {
    background-color: #f8f9fa;
    text-align: center;
    padding: 1.5rem 0;
    margin-top: auto;
    border-top: 1px solid #dee2e6;
  }

  footer a {
    color: #0d6efd;
    text-decoration: none;
    margin: 0 8px;
  }

  footer a:hover {
    text-decoration: underline;
  }
</style>

<footer>
  <div class="container">
    <div class="text-muted">&copy; <?= date('Y') ?> UniKLSKILL. All rights reserved.</div>
  </div>
</footer>

<script>
// Initialize Bootstrap tooltips
document.addEventListener('DOMContentLoaded', function() {
  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
  [...tooltipTriggerList].forEach(el => new bootstrap.Tooltip(el));

  // Notification Bell Click Handler
  const notifDropdown = document.getElementById('notifDropdown');
  if (notifDropdown) {
    notifDropdown.addEventListener('click', () => {
      fetch('../notifications/mark_read.php')
        .then(res => res.ok ? console.log('Notifications marked as read') : console.error('Failed to mark'))
        .then(() => {
          const badge = document.getElementById('notifCount');
          if (badge) badge.style.display = 'none';
        });
    });
  }
});
</script>
</body>
</html>

