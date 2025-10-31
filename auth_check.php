<?php
// auth_check.php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
function require_role($role) {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
        header("HTTP/1.1 403 Forbidden");
        echo "Forbidden - anda tidak punya akses ke halaman ini.";
        exit;
    }
}
