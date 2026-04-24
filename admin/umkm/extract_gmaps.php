<?php
session_start();
require_once '../../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';

header('Content-Type: application/json');

if (!function_exists('isAdmin') || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_POST['url']) || empty($_POST['url'])) {
    echo json_encode(['success' => false, 'message' => 'URL Kosong']);
    exit;
}

$url = $_POST['url'];

// If short URL, resolve the redirect
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_NOBODY, true); // Don't download body
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36");
curl_exec($ch);
$finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
curl_close($ch);

// Attempt 1: match /@<lat>,<lng>
if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $finalUrl, $matches)) {
    echo json_encode(['success' => true, 'lat' => $matches[1], 'lng' => $matches[2]]);
    exit;
}

// Attempt 2: match !3d<lat>!4d<lng>
if (preg_match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $finalUrl, $matches)) {
    echo json_encode(['success' => true, 'lat' => $matches[1], 'lng' => $matches[2]]);
    exit;
}

// Failed
echo json_encode(['success' => false, 'message' => 'Gagal mendeteksi koordinat. Pastikan tautan berasal dari Google Maps.']);
