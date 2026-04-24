<?php
session_start();
require_once '../../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$token = $_GET['token'] ?? '';

if ($id && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
    // Check and remove image
    $stmt = $conn->prepare("SELECT image_path FROM umkm WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if ($res && !empty($res['image_path'])) {
            $path = APP_ROOT . '/' . $res['image_path'];
            if (file_exists($path)) {
                unlink($path);
            }
        }
        $stmt->close();
    }

    $stmt2 = $conn->prepare("DELETE FROM umkm WHERE id = ?");
    if ($stmt2) {
        $stmt2->bind_param("i", $id);
        if ($stmt2->execute()) {
            $_SESSION['success'] = "UMKM berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus data UMKM.";
        }
        $stmt2->close();
    }
} else {
    $_SESSION['error'] = "Permintaan tidak valid atau sesi berakhir.";
}

header("Location: list.php");
exit;
