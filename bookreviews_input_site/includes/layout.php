<?php
function page_header($title = "BookReviews — Input") {
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/~naliyev/bookreviews_input_site/style.css">
  </head>
  <body>
    <header role="banner" style="position:sticky;top:0;z-index:10;">
      <div class="container nav">
        <div class="brand">
          <a href="/~naliyev/bookreviews_input_site/index.html" class="brand-link">
            <img src="/~naliyev/bookreviews_input_site/img/logo.png" alt="BookReviews logo" class="logo">
            <span>BookReviews</span>
          </a>
        </div>
        <nav aria-label="primary" class="main-nav">
          <a href="/~naliyev/bookreviews_input_site/index.php">Home</a>
          <a href="/~naliyev/bookreviews_input_site/imprint.php">Imprint</a>
          <a href="/~naliyev/bookreviews_input_site/signin.php" class="cta">Sign In</a>
          <a href="/~naliyev/bookreviews_input_site/maintenance.php">Data Input</a>
        </nav>
      </div>
    </header>
    <main id="content" class="container">
<?php
}

function page_footer() {
?>
    </main>
    <footer class="footer" role="contentinfo">
      <div class="container">
        <p class="tag">© 2025 BookReviews — Student Project</p>
      </div>
    </footer>
  </body>
</html>
<?php
}

function h($s) {
  return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
