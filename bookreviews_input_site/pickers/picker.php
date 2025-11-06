<?php
require __DIR__ . '/../includes/db_connect.php';
require __DIR__ . '/../includes/layout.php';
$type = $_GET['type'] ?? '';
// optional target field name: e.g., target=book_id to auto-fill in opener
$target = $_GET['target'] ?? '';

$queries = [
  'users'         => ["SELECT user_id, username, email, created_at FROM users ORDER BY user_id DESC", ['ID','Username','Email','Created']],
  'authors'       => ["SELECT a.user_id, u.username, COALESCE(a.pen_name,'') AS pen_name FROM authors a JOIN users u ON u.user_id=a.user_id ORDER BY u.username", ['ID','Username','Pen Name']],
  'moderators'    => ["SELECT m.user_id, u.username, COALESCE(DATE_FORMAT(m.mod_since, '%Y-%m-%d'),'') AS mod_since FROM moderators m JOIN users u ON u.user_id=m.user_id ORDER BY u.username", ['ID','Username','Mod Since']],
  'books'         => ["SELECT b.book_id, b.title, COALESCE(b.published_year,'') AS yr FROM books b ORDER BY b.book_id DESC", ['ID','Title','Year']],
  'genres'        => ["SELECT genre_id, name FROM genres ORDER BY name", ['ID','Name']],
  'reviews'       => ["SELECT r.review_id, u.username, b.title, r.rating, DATE_FORMAT(r.created_at, '%Y-%m-%d') as created FROM reviews r JOIN users u ON u.user_id=r.user_id JOIN books b ON b.book_id=r.book_id ORDER BY r.review_id DESC", ['ID','User','Book','Rating','Created']],
  'notifications' => ["SELECT notification_id, type, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created FROM notifications ORDER BY notification_id DESC", ['ID','Type','Created']],
];

if (!isset($queries[$type])) {
  page_header('Picker');
  echo '<section class="card"><h1>Unknown picker type</h1><p class="tag">Valid types: '.implode(', ', array_keys($queries)).'</p></section>';
  page_footer();
  exit;
}

[$sql, $headers] = $queries[$type];
$res = $conn->query($sql);

page_header('Picker — '.htmlspecialchars(ucfirst($type)));
?>
<section class="card">
  <h1 style="margin-top:0">Pick <?= htmlspecialchars($type) ?></h1>
  <p class="tag">Click a row to fill the opener form<?= $target ? ' field <code>'.h($target).'</code>' : '' ?>.</p>
  <div class="grid" style="grid-template-columns:1fr">
    <div class="card" style="overflow:auto">
      <table style="width:100%; border-collapse:collapse">
        <thead><tr>
          <?php foreach($headers as $h): ?>
          <th style="text-align:left; border-bottom:1px solid var(--border); padding:.4rem .3rem"><?= h($h) ?></th>
          <?php endforeach; ?>
        </tr></thead>
        <tbody>
          <?php while($row=$res->fetch_row()): ?>
          <tr style="cursor:pointer" onclick="selectRow('<?= h($target) ?>','<?= h($row[0]) ?>')">
            <?php foreach($row as $cell): ?>
              <td style="padding:.35rem .3rem; border-bottom:1px solid var(--border)"><?= h((string)$cell) ?></td>
            <?php endforeach; ?>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<script>
function selectRow(targetField, value){
  if (!window.opener || !targetField) {
    navigator.clipboard.writeText(value);
    alert("Copied ID to clipboard: "+value);
    return;
  }
  const el = window.opener.document.querySelector('[name="'+targetField+'"]');
  if (el){ el.value = value; el.dispatchEvent(new Event('change')); }
  window.close();
}
</script>
<?php
page_footer();
?>
