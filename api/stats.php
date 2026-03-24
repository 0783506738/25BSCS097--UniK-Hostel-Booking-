<?php
// api/stats.php — Dashboard summary stats
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

if (empty($_SESSION['admin_id'])) jsonOut(['error' => 'Not authenticated'], 401);

$db = getDB();

$stats = [
    'total_hostels'  => $db->query('SELECT COUNT(*) c FROM hostels')->fetch_assoc()['c'],
    'total_rooms'    => $db->query('SELECT COUNT(*) c FROM rooms')->fetch_assoc()['c'],
    'available_rooms'=> $db->query("SELECT COUNT(*) c FROM rooms WHERE status='Available'")->fetch_assoc()['c'],
    'booked_students'=> $db->query("SELECT COUNT(*) c FROM bookings WHERE status='Confirmed'")->fetch_assoc()['c'],
    'pending_bookings'=> $db->query("SELECT COUNT(*) c FROM bookings WHERE status='Pending'")->fetch_assoc()['c'],
    'unpaid_payments'=> $db->query("SELECT COUNT(*) c FROM payments WHERE status='Pending'")->fetch_assoc()['c'],
    'revenue_collected'=> $db->query("SELECT COALESCE(SUM(amount),0) s FROM payments WHERE status='Confirmed'")->fetch_assoc()['s'],
];

jsonOut($stats);
