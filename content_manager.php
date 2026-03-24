<?php
// ============================================================
//  content_manager.php — Admin UI for tbl_content
//  Demonstrates the dynamic loop principle:
//  Add a row here → login features / notice board update live.
// ============================================================
require_once __DIR__ . '/config.php';   // session + getDB()
require_once __DIR__ . '/db_connect.php'; // PDO for this page

// Auth guard
if (empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$pdo_db = getDB(); // mysqli for session check (already done above)

/* ── HANDLE FORM ACTIONS ── */
$msg = '';
$msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $id          = (int)($_POST['id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $icon        = trim($_POST['icon'] ?? 'fa-star');
        $type        = $_POST['content_type'] ?? 'notice';
        $sort        = (int)($_POST['sort_order'] ?? 0);
        $active      = isset($_POST['is_active']) ? 1 : 0;
        $image_url   = trim($_POST['image_url'] ?? '');

        if (!$title || !$description) {
            $msg = 'Title and description are required.'; $msgType = 'error';
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare(
                    "INSERT INTO tbl_content (title, description, icon, image_url, content_type, sort_order, is_active)
                     VALUES (?,?,?,?,?,?,?)"
                );
                $stmt->execute([$title, $description, $icon, $image_url ?: null, $type, $sort, $active]);
                $msg = "✅ New content row added (ID #{$pdo->lastInsertId()}).";
            } else {
                $stmt = $pdo->prepare(
                    "UPDATE tbl_content SET title=?, description=?, icon=?, image_url=?,
                     content_type=?, sort_order=?, is_active=? WHERE id=?"
                );
                $stmt->execute([$title, $description, $icon, $image_url ?: null, $type, $sort, $active, $id]);
                $msg = "✅ Row #$id updated.";
            }
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM tbl_content WHERE id=?")->execute([$id]);
        $msg = "🗑 Row #$id deleted.";
        $msgType = 'warning';
    }

    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("UPDATE tbl_content SET is_active = 1 - is_active WHERE id=?")->execute([$id]);
        $msg = "Row #$id toggled.";
    }
}

/* ── FETCH ALL ROWS ── */
$rows = $pdo->query(
    "SELECT * FROM tbl_content ORDER BY content_type, sort_order ASC, id ASC"
)->fetchAll();

/* ── EDIT ROW pre-fill ── */
$editRow = null;
if (isset($_GET['edit'])) {
    $editId  = (int)$_GET['edit'];
    $eStmt   = $pdo->prepare("SELECT * FROM tbl_content WHERE id=?");
    $eStmt->execute([$editId]);
    $editRow = $eStmt->fetch();
}

$icons = ['fa-building','fa-user-graduate','fa-calendar-check','fa-money-bill-wave','fa-tools',
          'fa-file-invoice','fa-bell','fa-exclamation-triangle','fa-heart','fa-star',
          'fa-info-circle','fa-check-circle','fa-bullhorn','fa-shield-alt','fa-book'];
$typeLabels = ['feature'=>'Login Feature','notice'=>'Dashboard Notice','announcement'=>'Announcement'];
$typeColors = ['feature'=>'#2255A4','notice'=>'#7B1F2E','announcement'=>'#c9a00e'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Content Manager — UniK Hostel</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
:root{--maroon:#7B1F2E;--blue:#2255A4;--yellow:#F5C518;--gray-100:#F3F4F6;--gray-200:#E5E7EB;--gray-500:#6B7280;--gray-900:#111827;--white:#fff;--radius:12px;--shadow:0 4px 16px rgba(0,0,0,.1);}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:#F9F7F2;color:var(--gray-900);min-height:100vh;}
.topbar{background:var(--maroon);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 2px 12px rgba(0,0,0,.2);}
.topbar h1{font-family:'Playfair Display',serif;color:#fff;font-size:1.2rem;display:flex;align-items:center;gap:10px;}
.topbar a{color:rgba(255,255,255,.75);text-decoration:none;font-size:.85rem;display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:6px;border:1px solid rgba(255,255,255,.2);transition:.2s;}
.topbar a:hover{background:rgba(255,255,255,.12);}
.container{max-width:1100px;margin:32px auto;padding:0 24px;}
.grid{display:grid;grid-template-columns:380px 1fr;gap:28px;align-items:start;}
.card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}
.card-header{padding:18px 24px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;gap:10px;}
.card-header h2{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--maroon);}
.card-body{padding:24px;}
.form-group{margin-bottom:16px;}
label{display:block;font-size:.78rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--gray-500);margin-bottom:5px;}
input,select,textarea{width:100%;padding:9px 12px;border:2px solid var(--gray-200);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:.9rem;outline:none;transition:.2s;background:#fff;}
input:focus,select:focus,textarea:focus{border-color:var(--maroon);box-shadow:0 0 0 3px rgba(123,31,46,.1);}
textarea{resize:vertical;min-height:90px;}
.btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:8px;font-family:'DM Sans',sans-serif;font-size:.85rem;font-weight:600;cursor:pointer;border:none;transition:.2s;}
.btn-maroon{background:var(--maroon);color:#fff;}.btn-maroon:hover{background:#a02840;}
.btn-blue{background:var(--blue);color:#fff;width:100%;justify-content:center;margin-top:4px;}
.btn-sm{padding:5px 11px;font-size:.76rem;}
.btn-edit{background:#FEF9C3;color:#854D0E;}
.btn-delete{background:#FEE2E2;color:#991B1B;}
.btn-toggle{background:#E0E7FF;color:#3730A3;}
.alert{padding:12px 16px;border-radius:8px;font-size:.87rem;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.alert.success{background:#F0FDF4;color:#166534;border:1px solid #86EFAC;}
.alert.error{background:#FEF2F2;color:#DC2626;border:1px solid #FCA5A5;}
.alert.warning{background:#FFF7ED;color:#9A3412;border:1px solid #FED7AA;}
table{width:100%;border-collapse:collapse;}
thead th{padding:10px 14px;text-align:left;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--gray-500);background:var(--gray-100);border-bottom:2px solid var(--gray-200);}
tbody td{padding:12px 14px;font-size:.85rem;border-bottom:1px solid var(--gray-100);vertical-align:middle;}
tbody tr:hover td{background:#F8FAFF;}
.type-badge{padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:700;display:inline-block;}
.check-row{display:flex;align-items:center;gap:8px;font-size:.88rem;}
.check-row input{width:auto;}
.icon-preview{width:34px;height:34px;border-radius:7px;background:rgba(123,31,46,.1);display:inline-flex;align-items:center;justify-content:center;color:var(--maroon);font-size:.85rem;}
.empty-state{text-align:center;padding:48px 24px;color:var(--gray-500);}
.empty-state i{font-size:2.5rem;color:var(--gray-200);display:block;margin-bottom:12px;}
.section-sep{margin:28px 0 12px;font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--gray-500);border-bottom:1px solid var(--gray-200);padding-bottom:6px;}
</style>
</head>
<body>

<div class="topbar">
  <h1><i class="fas fa-database" style="color:var(--yellow)"></i> Content Manager — tbl_content</h1>
  <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Portal</a>
</div>

<div class="container">

  <?php if ($msg): ?>
    <div class="alert <?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <div class="grid">

    <!-- ── ADD / EDIT FORM ── -->
    <div class="card">
      <div class="card-header">
        <i class="fas <?= $editRow ? 'fa-edit' : 'fa-plus-circle' ?>" style="color:var(--maroon)"></i>
        <h2><?= $editRow ? 'Edit Row #' . $editRow['id'] : 'Add New Content Row' ?></h2>
      </div>
      <div class="card-body">
        <form method="POST" action="content_manager.php">
          <input type="hidden" name="action" value="<?= $editRow ? 'edit' : 'add' ?>"/>
          <?php if ($editRow): ?><input type="hidden" name="id" value="<?= $editRow['id'] ?>"/><?php endif; ?>

          <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" required maxlength="160"
                   value="<?= htmlspecialchars($editRow['title'] ?? '') ?>"
                   placeholder="e.g. Fee Payment Deadline"/>
          </div>

          <div class="form-group">
            <label>Description *</label>
            <textarea name="description" required placeholder="e.g. All students must clear fees by 30 Sept…"><?= htmlspecialchars($editRow['description'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label>Image URL <span style="font-weight:400;text-transform:none">(optional path, e.g. uploads/hostels/hostel_1.jpg)</span></label>
            <input type="text" name="image_url"
                   value="<?= htmlspecialchars($editRow['image_url'] ?? '') ?>"
                   placeholder="Leave blank to use icon"/>
          </div>

          <div class="form-group">
            <label>FontAwesome Icon Class</label>
            <select name="icon">
              <?php foreach ($icons as $ic): ?>
                <option value="<?= $ic ?>" <?= ($editRow['icon'] ?? 'fa-star') === $ic ? 'selected' : '' ?>>
                  <?= $ic ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Content Type</label>
            <select name="content_type">
              <?php foreach ($typeLabels as $val => $label): ?>
                <option value="<?= $val ?>" <?= ($editRow['content_type'] ?? 'notice') === $val ? 'selected' : '' ?>>
                  <?= $label ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" min="0" max="999"
                   value="<?= $editRow['sort_order'] ?? 0 ?>"/>
          </div>

          <div class="form-group">
            <div class="check-row">
              <input type="checkbox" name="is_active" id="ia" value="1"
                     <?= ($editRow['is_active'] ?? 1) ? 'checked' : '' ?>>
              <label for="ia" style="text-transform:none;letter-spacing:0;margin-bottom:0">Active (visible on site)</label>
            </div>
          </div>

          <button type="submit" class="btn btn-maroon btn-blue">
            <i class="fas <?= $editRow ? 'fa-save' : 'fa-plus' ?>"></i>
            <?= $editRow ? 'Save Changes' : 'Add Row to Database' ?>
          </button>

          <?php if ($editRow): ?>
            <a href="content_manager.php" class="btn btn-sm" style="display:block;margin-top:10px;background:var(--gray-100);color:var(--gray-500);text-align:center;text-decoration:none">Cancel Edit</a>
          <?php endif; ?>
        </form>

        <div style="margin-top:24px;background:var(--gray-100);border-radius:8px;padding:14px;font-size:.8rem;color:var(--gray-500)">
          <strong style="color:var(--gray-900)">How it works:</strong><br/>
          Rows with type <em>feature</em> appear as bullet points on the login page.<br/>
          Rows with type <em>notice</em> appear in the dashboard Notice Board.<br/>
          Add a row here (or in phpMyAdmin) → it appears on the site <strong>instantly</strong>.
        </div>
      </div>
    </div>

    <!-- ── DATA TABLE ── -->
    <div class="card">
      <div class="card-header">
        <i class="fas fa-table" style="color:var(--blue)"></i>
        <h2>All Rows in tbl_content (<?= count($rows) ?>)</h2>
      </div>
      <div style="overflow-x:auto">
        <?php if (empty($rows)): ?>
          <div class="empty-state">
            <i class="fas fa-database"></i>
            <p><strong>No records found.</strong></p>
            <p style="font-size:.82rem;margin-top:6px">The table is empty. Use the form to add the first row.</p>
          </div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>ID</th><th>Icon</th><th>Title</th><th>Type</th><th>Sort</th><th>Active</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $r):
                $tColor = $typeColors[$r['content_type']] ?? '#888';
              ?>
              <tr>
                <td style="color:var(--gray-500);font-size:.8rem">#<?= $r['id'] ?></td>
                <td><div class="icon-preview"><i class="fas <?= htmlspecialchars($r['icon']) ?>"></i></div></td>
                <td>
                  <strong><?= htmlspecialchars($r['title']) ?></strong>
                  <div style="font-size:.76rem;color:var(--gray-500);margin-top:2px"><?= mb_substr(htmlspecialchars($r['description']),0,60) ?>…</div>
                </td>
                <td><span class="type-badge" style="background:<?= $tColor ?>22;color:<?= $tColor ?>"><?= $r['content_type'] ?></span></td>
                <td style="text-align:center"><?= $r['sort_order'] ?></td>
                <td style="text-align:center">
                  <?php if ($r['is_active']): ?>
                    <i class="fas fa-check-circle" style="color:#16A34A"></i>
                  <?php else: ?>
                    <i class="fas fa-times-circle" style="color:#9CA3AF"></i>
                  <?php endif; ?>
                </td>
                <td style="white-space:nowrap">
                  <a href="content_manager.php?edit=<?= $r['id'] ?>" class="btn btn-sm btn-edit"><i class="fas fa-edit"></i></a>
                  <form method="POST" style="display:inline" onsubmit="return confirm('Toggle active state?')">
                    <input type="hidden" name="action" value="toggle"/>
                    <input type="hidden" name="id" value="<?= $r['id'] ?>"/>
                    <button class="btn btn-sm btn-toggle"><i class="fas fa-eye<?= $r['is_active'] ? '-slash' : '' ?>"></i></button>
                  </form>
                  <form method="POST" style="display:inline" onsubmit="return confirm('Delete row #<?= $r['id'] ?>? This cannot be undone.')">
                    <input type="hidden" name="action" value="delete"/>
                    <input type="hidden" name="id" value="<?= $r['id'] ?>"/>
                    <button class="btn btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

  </div><!-- /grid -->
</div><!-- /container -->
</body>
</html>
