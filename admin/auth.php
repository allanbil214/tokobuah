<?php
require_once __DIR__ . '/../config/app.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ' . BASE_URL . 'admin/login.php');
    exit;
}
