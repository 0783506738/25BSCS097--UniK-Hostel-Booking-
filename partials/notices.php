<?php
// ============================================================
//  partials/notices.php
//  DYNAMIC LOOP — Dashboard Notice Board
//  Fetches tbl_content WHERE content_type='notice'
// ============================================================
require_once __DIR__ . '/../db_connect.php';

$stmt = $pdo->prepare(
    "SELECT id, title, description, icon, image_url, created_at
     FROM   tbl_content
     WHERE  content_type = 'notice'
       AND  is_active    = 1
     ORDER  BY sort_order ASC, id DESC"
);
$stmt->execute();
$notices = $stmt->fetchAll();

$iconColors = ['fa-bell'=>'#F5C518','fa-exclamation-triangle'=>'#DC2626','fa-tools'=>'#2255A4','fa-heart'=>'#16A34A','fa-star'=>'#7B1F2E'];
?>

<?php if (empty($notices)): ?>
  <!-- ── Empty state ── -->
  <div style="text-align:center;padding:36px 20px;color:var(--gray-400)">
    <i class="fas fa-bell-slash" style="font-size:2rem;margin-bottom:10px;display:block"></i>
    <p style="font-size:.88rem">No notices at the moment.</p>
    <p style="font-size:.78rem;margin-top:4px">Add rows to <code>tbl_content</code> with type <em>notice</em> in phpMyAdmin.</p>
  </div>
<?php else: ?>
  <?php foreach ($notices as $row):
    $color = $iconColors[$row['icon']] ?? '#7B1F2E';
    $date  = date('d M Y', strtotime($row['created_at']));
  ?>
    <div class="notice-item">
      <div class="notice-icon" style="background:<?= $color ?>22;color:<?= $color ?>">
        <i class="fas <?= htmlspecialchars($row['icon'] ?: 'fa-bell') ?>"></i>
      </div>
      <div class="notice-body">
        <div class="notice-title"><?= htmlspecialchars($row['title']) ?></div>
        <div class="notice-desc"><?= htmlspecialchars($row['description']) ?></div>
        <div class="notice-date"><?= $date ?></div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
