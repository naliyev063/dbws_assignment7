<?php require __DIR__.'/../includes/db_connect.php'; require __DIR__.'/../includes/layout.php'; <?php
function options_from_query($conn, $sql, $value_col, $label_expr_cols){
  $res = $conn->query($sql);
  if (!$res) { echo "<option disabled>Error loading options</option>"; return; }
  while($row = $res->fetch_assoc()){
    $label_parts = [];
    foreach ($label_expr_cols as $col) { $label_parts[] = $row[$col]; }
    $label = implode(' — ', array_map('htmlspecialchars', $label_parts));
    $value = htmlspecialchars($row[$value_col]);
    echo "<option value='{$value}'>{$label}</option>";
  }
}
?> page_header('Books — Create'); ?>
<section class="card">
  <h1 style="margin-top:0">Create Book</h1>
  <form action="books_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>Title<br><input type="text" name="title" maxlength="255" required></label><br>
      <label>ISBN-13<br><input type="text" name="isbn13" pattern="[0-9]{13}" placeholder="13 digits"></label><br>
      <label>Published Year<br><input type="number" name="published_year" min="0" max="2100"></label><br>
      <label>Genre<br>
        <select name="genre_id">
          <option value="">(none)</option>
          <?php options_from_query($conn, "SELECT genre_id, name FROM genres ORDER BY name", "genre_id", ["name"]); ?>
        </select>
      </label><br>
      <a class="btn" href="/pickers/picker.php?type=genres&target=genre_id" target="_blank">🔍 Open genre picker</a><br><br>
      <button class="btn" type="submit">Create Book</button>
    </div>
  </form>
  <p class="tag">Identifiers are assigned by the server (AUTO_INCREMENT).</p>
</section>
<?php page_footer(); ?>
