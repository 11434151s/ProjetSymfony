<?php
// very small PHP base template used for local preview without Twig
if (!isset($title)) $title = 'EcoShare';
if (!isset($content)) $content = '';
?>
<!doctype html>
<html lang="fr" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($title); ?></title>
  <link rel="stylesheet" href="/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script>
    // Apply theme immediately to prevent flash
    (function() {
      const savedTheme = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', savedTheme);
    })();
  </script>
  <script src="/js/main.js" defer></script>
</head>
<body>
  <?php 
  $isAuthPage = in_array(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ['/login', '/signup']);
  if (!$isAuthPage): ?>
  <header>
    <div class="container">
      <div class="header-content">
        <a href="/" class="logo">EcoShare</a>
        <div class="header-right">
          <div class="search-bar">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"></circle>
              <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" placeholder="Search">
          </div>
          <button class="icon-btn" title="Settings">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="3"></circle>
              <path d="M12 1v6m0 6v6m9-9h-6m-6 0H3"></path>
            </svg>
          </button>
          <button class="icon-btn" title="Notifications">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
              <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
          </button>
          <div class="user-profile">
            <div class="user-avatar">S</div>
            <span class="user-name">Scarlett</span>
            <svg class="icon" style="width:16px;height:16px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </div>
        </div>
      </div>
    </div>
  </header>
  <?php endif; ?>

  <main style="min-height: <?php echo $isAuthPage ? '100vh' : 'calc(100vh - 60px)'; ?>;">
    <?php echo $content; ?>
  </main>

  <?php if (!$isAuthPage): ?>
  <footer>
    <div class="container">
      © <?php echo date('Y'); ?> EcoShare — Partagez pour préserver
    </div>
  </footer>
  <?php endif; ?>
</body>
</html>
