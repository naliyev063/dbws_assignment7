<?php
require __DIR__ . '/includes/layout.php';
page_header('BookReviews — Home');
?>

<section class="hero">
  <div>
    <span class="pill">Project Demo · Fall 2025</span>
    <h1>Discover books.<br>Share honest reviews.</h1>
    <p>
      This is the prototype website for the <strong>Database Project — BookReviews</strong>.
      It demonstrates the visual identity and layout only. Functionality will be connected later.
    </p>
    <div class="btn-row">
      <a class="btn" href="#" aria-disabled="true">Browse Books (placeholder)</a>
      <a class="btn" href="#" aria-disabled="true">Write a Review (placeholder)</a>
    </div>
    <p class="tag">HTML content only · Layout in CSS · Images from /img</p>
  </div>

  <div class="card">
    <form class="search" role="search" aria-label="search books">
      <input type="search" placeholder="Search books, authors, ISBN…" aria-label="Search">
    </form>
    <div class="tag" style="margin-top:.6rem">Search is a placeholder; backend to be added later.</div>
  </div>
</section>

<section class="features">
  <div class="grid">
    <article class="card">
      <h3>Clean Design System</h3>
      <p>A simple CD with a cool-dark palette, rounded cards, and strong accent colors for actions.</p>
    </article>

    <article class="card">
      <h3>Role-based Views</h3>
      <p>Readers, Authors, and Moderators are considered in layout structure for future conditional UI.</p>
    </article>

    <article class="card">
      <h3>Accessible by Default</h3>
      <p>Semantic HTML, high contrast, visible focus, and descriptive text where appropriate.</p>
    </article>
  </div>
</section>

<section style="margin-top:1rem">
  <div class="card">
    <h2 style="margin-top:0">Placeholders</h2>
    <p>Below are example containers where future dynamic content will load.</p>

    <div class="grid" role="list">
      <div class="card" role="listitem">
        <h3 style="margin-top:0">Top Rated Books</h3>
        <p class="tag">Placeholder cards for avg ratings view.</p>
      </div>

      <div class="card" role="listitem">
        <h3 style="margin-top:0">Latest Reviews</h3>
        <p class="tag">Placeholder feed for new reviews.</p>
      </div>

      <div class="card" role="listitem">
        <h3 style="margin-top:0">Your Favorites</h3>
        <p class="tag">Placeholder gallery for user favorites.</p>
      </div>
    </div>
  </div>
</section>

<?php page_footer(); ?>
