<?php
// api/data.php — Full CRUD + image uploads for hostels & rooms
require_once __DIR__ . '/../config.php';

if (empty($_SESSION['admin_id'])) {
    header('Content-Type: application/json');
    jsonOut(['error' => 'Not authenticated'], 401);
}

$module = $_GET['module'] ?? '';
$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

$allowed = ['bookings','payments','hostels','rooms','students','maintenance','demand_notes'];
if (!in_array($module, $allowed)) {
    header('Content-Type: application/json');
    jsonOut(['error' => 'Invalid module'], 400);
}

$db = getDB();

// ── IMAGE UPLOADS (must be handled BEFORE setting JSON header) ──
if ($action === 'upload_image') {
    handleImageUpload($db, $module, $id);
    exit; // always exit here — handleImageUpload sets its own headers
}

// All other actions return JSON
header('Content-Type: application/json');

match($action) {
    'list'   => listRecords($db, $module),
    'create' => createRecord($db, $module),
    'update' => updateRecord($db, $module, $id),
    'delete' => deleteRecord($db, $module, $id),
    default  => jsonOut(['error' => 'Unknown action'], 400)
};

// ── IMAGE UPLOAD HANDLER ─────────────────────────────────────
function handleImageUpload(mysqli $db, string $module, int $id): void {
    // Set JSON header for response
    header('Content-Type: application/json');

    if (!in_array($module, ['hostels', 'rooms', 'students'])) {
        echo json_encode(['error' => 'Image upload not supported for this module']);
        return;
    }
    if (!$id) {
        echo json_encode(['error' => 'Record ID required']);
        return;
    }

    // Check file was actually received
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $errCode = $_FILES['image']['error'] ?? -1;
        $errMsgs = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit (php.ini)',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form size limit',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder on server',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION  => 'Upload blocked by PHP extension',
        ];
        echo json_encode(['error' => $errMsgs[$errCode] ?? 'Upload error (code '.$errCode.')']);
        return;
    }

    $file    = $_FILES['image'];
    $maxSize = 5 * 1024 * 1024; // 5 MB

    // Validate by actual file content, not just MIME type header
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $mimeExts     = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];

    if (!in_array($mimeType, $allowedMimes)) {
        echo json_encode(['error' => 'Only JPG, PNG, WEBP or GIF images are allowed. Got: '.$mimeType]);
        return;
    }
    if ($file['size'] > $maxSize) {
        echo json_encode(['error' => 'Image must be under 5 MB']);
        return;
    }

    // Create upload directory
    $subdir = match($module) { 'hostels' => 'hostels', 'rooms' => 'rooms', 'students' => 'students', default => 'misc' };
    $dir    = __DIR__ . '/../uploads/' . $subdir . '/';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        echo json_encode(['error' => 'Cannot create upload directory. Check folder permissions.']);
        return;
    }

    // Delete old image/photo if exists
    $table   = $module;
    $colName = ($module === 'students') ? 'photo' : 'image';
    $row = $db->query("SELECT `$colName` FROM `$table` WHERE id = $id LIMIT 1")->fetch_assoc();
    if (!empty($row[$colName])) {
        $oldPath = __DIR__ . '/../' . $row[$colName];
        if (file_exists($oldPath)) @unlink($oldPath);
    }

    $ext      = $mimeExts[$mimeType];
    $filename = $subdir . '_' . $id . '_' . time() . '.' . $ext;
    $dest     = $dir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        echo json_encode(['error' => 'Could not move uploaded file. Check write permissions on uploads/ folder.']);
        return;
    }

    $imgPath  = 'uploads/' . $subdir . '/' . $filename;
    $colName  = ($module === 'students') ? 'photo' : 'image';
    $stmt     = $db->prepare("UPDATE `$table` SET `$colName` = ? WHERE id = ?");
    $stmt->bind_param('si', $imgPath, $id);
    $stmt->execute();

    echo json_encode(['success' => true, 'image' => $imgPath]);
}

// ── LIST ─────────────────────────────────────────────────────
function listRecords(mysqli $db, string $module): never {
    $result = $db->query("SELECT * FROM `$module` ORDER BY id DESC");
    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    jsonOut($rows);
}

// ── CREATE ───────────────────────────────────────────────────
function createRecord(mysqli $db, string $module): never {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];
    $schemas = [
        'bookings'     => ['student','room','hostel','sem','checkin','checkout','status'],
        'payments'     => ['student','amount','method','ref','date','status'],
        'hostels'      => ['name','gender','warden','floors','rooms','location','description'],
        'rooms'        => ['hostel_id','hostel','number','type','floor','status','price'],
        'students'     => ['reg','name','gender','dept','year','room','payment','photo'],
        'maintenance'  => ['room','issue','priority','reporter','assignee','status','description','date'],
        'demand_notes' => ['ref','student','amount','sem','due_date','sent_on','status'],
    ];
    $fields       = $schemas[$module];
    $cols         = implode(',', $fields);
    $placeholders = implode(',', array_fill(0, count($fields), '?'));
    $types        = str_repeat('s', count($fields));
    $values       = array_map(fn($f) => $body[$f] ?? null, $fields);

    $stmt = $db->prepare("INSERT INTO `$module` ($cols) VALUES ($placeholders)");
    $stmt->bind_param($types, ...$values);
    if (!$stmt->execute()) jsonOut(['error' => $db->error], 500);
    $newId = $db->insert_id;

    if ($module === 'rooms' && !empty($body['hostel_id']))
        $db->query("UPDATE hostels SET rooms = rooms + 1 WHERE id = " . (int)$body['hostel_id']);
    if ($module === 'bookings' && ($body['status'] ?? '') === 'Confirmed') {
        $room    = $db->real_escape_string($body['room']    ?? '');
        $student = $db->real_escape_string($body['student'] ?? '');
        $db->query("UPDATE rooms    SET status='Occupied' WHERE number='$room'");
        $db->query("UPDATE students SET room='$room'      WHERE name='$student'");
    }
    jsonOut(['success' => true, 'id' => $newId]);
}

// ── UPDATE ───────────────────────────────────────────────────
function updateRecord(mysqli $db, string $module, int $id): never {
    if (!$id) jsonOut(['error' => 'ID required'], 400);
    $body = json_decode(file_get_contents('php://input'), true) ?? [];
    $sets = []; $types = ''; $values = [];
    foreach ($body as $col => $val) {
        if ($col === 'id') continue;
        $sets[] = "`$col` = ?"; $types .= 's'; $values[] = $val;
    }
    if (!$sets) jsonOut(['error' => 'Nothing to update'], 400);
    $types .= 'i'; $values[] = $id;
    $stmt = $db->prepare("UPDATE `$module` SET " . implode(', ', $sets) . " WHERE id = ?");
    $stmt->bind_param($types, ...$values);
    if (!$stmt->execute()) jsonOut(['error' => $db->error], 500);

    if ($module === 'bookings') {
        $status = $body['status'] ?? '';
        $bStmt = $db->prepare('SELECT room, student FROM bookings WHERE id=?');
        $bStmt->bind_param('i', $id); $bStmt->execute();
        $bRow    = $bStmt->get_result()->fetch_assoc();
        $room    = $db->real_escape_string($bRow['room']    ?? '');
        $student = $db->real_escape_string($bRow['student'] ?? '');
        if ($status === 'Confirmed' && $room) {
            $db->query("UPDATE rooms    SET status='Occupied'  WHERE number='$room'");
            if ($student) $db->query("UPDATE students SET room='$room' WHERE name='$student'");
        }
        if ($status === 'Cancelled' && $room) {
            $db->query("UPDATE rooms    SET status='Available' WHERE number='$room'");
            if ($student) $db->query("UPDATE students SET room='—'    WHERE name='$student'");
        }
    }
    if ($module === 'payments' && ($body['status'] ?? '') === 'Confirmed') {
        $pStmt = $db->prepare('SELECT student FROM payments WHERE id=?');
        $pStmt->bind_param('i', $id); $pStmt->execute();
        $pRow    = $pStmt->get_result()->fetch_assoc();
        $student = $db->real_escape_string($pRow['student'] ?? '');
        if ($student) $db->query("UPDATE students SET payment='Paid' WHERE name='$student'");
    }
    jsonOut(['success' => true]);
}

// ── DELETE ───────────────────────────────────────────────────
function deleteRecord(mysqli $db, string $module, int $id): never {
    if (!$id) jsonOut(['error' => 'ID required'], 400);

    if ($module === 'hostels') {
        $row = $db->query("SELECT image FROM hostels WHERE id=$id")->fetch_assoc();
        if (!empty($row['image'])) { $p = __DIR__ . '/../' . $row['image']; if (file_exists($p)) @unlink($p); }
        $db->query("UPDATE rooms SET status='Available' WHERE hostel_id=$id");
    }
    if ($module === 'rooms') {
        $row = $db->query("SELECT hostel_id, image FROM rooms WHERE id=$id")->fetch_assoc();
        if (!empty($row['image'])) { $p = __DIR__ . '/../' . $row['image']; if (file_exists($p)) @unlink($p); }
        if (!empty($row['hostel_id']))
            $db->query("UPDATE hostels SET rooms = GREATEST(rooms-1, 0) WHERE id=" . (int)$row['hostel_id']);
    }
    if ($module === 'students') {
        $row = $db->query("SELECT room FROM students WHERE id=$id")->fetch_assoc();
        if (!empty($row['room']) && $row['room'] !== '—') {
            $room = $db->real_escape_string($row['room']);
            $db->query("UPDATE rooms SET status='Available' WHERE number='$room'");
        }
    }

    $stmt = $db->prepare("DELETE FROM `$module` WHERE id = ?");
    $stmt->bind_param('i', $id);
    if (!$stmt->execute()) jsonOut(['error' => $db->error], 500);
    jsonOut(['success' => true]);
}
