<?php 
require __DIR__.'/includes/layout.php'; 
page_header('Maintenance — Data Input'); 
?>
<section class="card">
  <h1 style="margin-top:0">Data Input · Maintenance</h1>
  <p class="tag">Assignment 5 · Input pages for entities & relationships.</p>
</section>

<section class="grid" style="margin-top:1rem">

  <!-- ENTITIES -->
  <div class="card"><h3 style="margin:0">Entities</h3>
    <ul>
      <li><a href="/~naliyev/bookreviews_input_site/entities/users_input.php">Users ? create</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/entities/readers_input.php">Readers ? add role</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/entities/authors_input.php">Authors ? add role</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/entities/moderators_input.php">Moderators ? add role</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/entities/genres_input.php">Genres ? create</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/entities/books_input.php">Books ? create</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/entities/reviews_input.php">Reviews ? create</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/entities/notifications_input.php">Notifications ? create</a></li>
    </ul>
  </div>

  <!-- RELATIONSHIPS -->
  <div class="card"><h3 style="margin:0">Relationships</h3>
    <ul>
      <li><a href="/~naliyev/bookreviews_input_site/relationships/book_authors_input.php">BookAuthors (Book ? Author)</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/relationships/favorites_input.php">Favorites (User ? Book)</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/relationships/moderation_actions_input.php">ModerationActions (Moderator ? Review)</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/relationships/new_review_notifications_input.php">NewReviewNotifications (Notification ? Review)</a></li>
    </ul>
  </div>

  <!-- PICKERS -->
  <div class="card">
    <h3 style="margin:0">Pickers (Popups)</h3>
    <p class="tag">Use the ?? links in forms, or open directly:</p>
    <ul>
      <li><a href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=users" target="_blank">Users</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=authors" target="_blank">Authors</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=moderators" target="_blank">Moderators</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=books" target="_blank">Books</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=genres" target="_blank">Genres</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=reviews" target="_blank">Reviews</a></li>
      <li><a href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=notifications" target="_blank">Notifications</a></li>
    </ul>
  </div>
</section>
<?php page_footer(); ?>
