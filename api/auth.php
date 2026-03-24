<?php
// api/auth.php — Login, Signup, Logout, Session check
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

match($action) {
    'login'   => handleLogin(),
    'signup'  => handleSignup(),
    'logout'  => handleLogout(),
    'session' => handleSession(),
    default   => jsonOut(['error' => 'Unknown action'], 400)
};

function handleLogin(): never {
    $db   = getDB();
    $body = json_decode(file_get_contents('php://input'), true);
    $email = trim($body['email'] ?? '');
    $pass  = trim($body['password'] ?? '');

    if (!$email || !$pass) jsonOut(['error' => 'Email and password required'], 400);

    $stmt = $db->prepare('SELECT * FROM admins WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if (!$admin || !password_verify($pass, $admin['password'])) {
        jsonOut(['error' => 'Invalid credentials'], 401);
    }

    $_SESSION['admin_id']   = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_role'] = $admin['role'];

    unset($admin['password']);
    jsonOut(['success' => true, 'admin' => $admin]);
}

function handleSignup(): never {
    $db   = getDB();
    $body = json_decode(file_get_contents('php://input'), true);
    $name  = trim($body['name']     ?? '');
    $email = trim($body['email']    ?? '');
    $pass  = trim($body['password'] ?? '');
    $role  = $body['role'] ?? 'admin';

    if (!$name || !$email || !$pass) jsonOut(['error' => 'All fields required'], 400);
    if (strlen($pass) < 6)           jsonOut(['error' => 'Password must be at least 6 characters'], 400);

    // Check duplicate
    $stmt = $db->prepare('SELECT id FROM admins WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) jsonOut(['error' => 'Email already registered'], 409);

    $hash     = password_hash($pass, PASSWORD_BCRYPT);
    $initials = strtoupper(implode('', array_map(fn($w) => $w[0], explode(' ', $name))));
    $initials = substr($initials, 0, 2);

    $stmt = $db->prepare('INSERT INTO admins (name, email, password, role, initials) VALUES (?,?,?,?,?)');
    $stmt->bind_param('sssss', $name, $email, $hash, $role, $initials);
    $stmt->execute();

    jsonOut(['success' => true, 'message' => 'Account created! You can now sign in.']);
}

function handleLogout(): never {
    session_destroy();
    jsonOut(['success' => true]);
}

function handleSession(): never {
    if (!empty($_SESSION['admin_id'])) {
        $db   = getDB();
        $id   = $_SESSION['admin_id'];
        $stmt = $db->prepare('SELECT id,name,email,role,initials FROM admins WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        jsonOut(['loggedIn' => true, 'admin' => $admin]);
    }
    jsonOut(['loggedIn' => false]);
}
