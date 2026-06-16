<?php
function requireLogin() {
  if (session_status() === PHP_SESSION_NONE) session_start();
  if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
  }
}

function requireAdmin() {
  requireLogin();
  if ($_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
  }
}

function currentUser() {
  return [
    'id'   => $_SESSION['user_id']   ?? null,
    'nom'  => $_SESSION['user_nom']  ?? null,
    'role' => $_SESSION['user_role'] ?? null,
  ];
}