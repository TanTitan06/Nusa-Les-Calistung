<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function wajib_login($role_wajib)
{
    if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== $role_wajib) {
        header("Location: ../login.php?pesan=belum_login");
        exit;
    }
}
?>