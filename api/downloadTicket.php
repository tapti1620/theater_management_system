<?php
require_once '../config/database.php';

// Check if user is logged in and has appropriate role
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['receptionist', 'admin', 'customer'])) {
    http_response_code(403);
    echo 'Access denied';
    exit;
}

$filename = $_GET['file'] ?? '';
$filepath = '../tickets/' . $filename;

// Security check - only allow .html files in tickets directory
if (empty($filename) || !preg_match('/^Ticket_\d+_\d{4}-\d{2}-\d{2}\.html$/', $filename) || !file_exists($filepath)) {
    http_response_code(404);
    echo 'File not found';
    exit;
}

// Get file content
$content = file_get_contents($filepath);

if ($content === false) {
    http_response_code(500);
    echo 'Error reading file';
    exit;
}

// Set headers for download
$downloadFilename = str_replace('.html', '.pdf', $filename);
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $downloadFilename . '"');
header('Content-Length: ' . strlen($content));
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');

// Output the content
echo $content;
?>
