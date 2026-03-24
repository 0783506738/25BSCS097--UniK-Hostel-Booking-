<?php
// ============================================================
//  partials/features.php
//  DYNAMIC LOOP — replaces hard-coded <li> feature bullets
//  on the login page left panel.
//
//  HOW IT WORKS:
//    1. Connects via db_connect.php (PDO)
//    2. Queries tbl_content WHERE content_type='feature'
//    3. Loops through every row with foreach
//    4. Injects each row into a single <li> HTML template
//
//  SUCCESS CRITERIA:
//    Add a row to tbl_content in phpMyAdmin → appears instantly.
//    Empty table → shows "No features configured yet." message.
// ============================================================
require_once __DIR__ . '/../db_connect.php';

$stmt = $pdo->prepare(
    "SELECT id, title, description, icon, image_url
     FROM   tbl_content
     WHERE  content_type = 'feature'
       AND  is_active    = 1
     ORDER  BY sort_order ASC, id ASC"
);
$stmt->execute();
$features = $stmt->fetchAll(); // PDO::FETCH_ASSOC set in db_connect.php
?>

<?php if (empty($features)): ?>
  <!-- ── Empty state: table exists but has no active rows ── -->
  <li style="color:rgba(255,255,255,.45);font-style:italic;list-style:none;padding:8px 0;display:flex;align-items:center;gap:10px">
    <i class="fas fa-info-circle"></i> No features configured yet.
    Add rows to <code>tbl_content</code> in phpMyAdmin.
  </li>
<?php else: ?>
  <!-- ── Dynamic loop: one <li> template, N database rows ── -->
  <?php foreach ($features as $row): ?>
    <li>
      <?php if (!empty($row['image_url']) && file_exists(__DIR__ . '/../' . $row['image_url'])): ?>
        <img src="<?= htmlspecialchars($row['image_url']) ?>"
             alt="<?= htmlspecialchars($row['title']) ?>"
             style="width:36px;height:36px;border-radius:8px;object-fit:cover;flex-shrink:0"/>
      <?php else: ?>
        <i class="fas <?= htmlspecialchars($row['icon'] ?: 'fa-star') ?>"></i>
      <?php endif; ?>
      <span>
        <strong><?= htmlspecialchars($row['title']) ?></strong>
        — <?= htmlspecialchars($row['description']) ?>
      </span>
    </li>
  <?php endforeach; ?>
<?php endif; ?>
