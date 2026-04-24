<?php
session_start();
require_once '../../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';
require_once APP_ROOT . '/security.php';

requireAdmin();

if (isset($_GET['id']) && isset($_GET['token'])) {
    if (verifyCSRFToken($_GET['token'])) {
        $id = (int)$_GET['id'];
        
        // Safety constraint 1: Prevent self-deletion
        if ($id === $_SESSION['user_id']) {
            $_SESSION['error'] = "Tindakan ilegal: Anda tidak dapat menghapus akun Anda sendiri!";
            header("Location: list.php");
            exit;
        }

        // Safety constraint 2: Prevent deleting other admins
        $stmt_check = $conn->prepare("SELECT role, username FROM users WHERE id = ?");
        $stmt_check->bind_param("i", $id);
        $stmt_check->execute();
        $target_info = $stmt_check->get_result()->fetch_assoc();
        
        if ($target_info && $target_info['role'] === 'admin') {
            $_SESSION['error'] = "Tindakan Ditolak: Anda tidak dapat menghapus pengguna berstatus Administrator!";
            header("Location: list.php");
            exit;
        }

        // Delete user
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $_SESSION['success'] = "User '{$target_info['username']}' berhasil diblokir / dihapus secara permanen dari sistem.";
            } else {
                $_SESSION['error'] = "Gagal menghapus user: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $_SESSION['error'] = "Database Error: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Verifikasi Kemanan Gagal (Token Tidak Valid).";
    }
}

header("Location: list.php");
exit;
