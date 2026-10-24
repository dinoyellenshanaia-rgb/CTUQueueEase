<?php
// logout.php - Session destruction
require_once __DIR__ . '/config/helpers.php';

session_unset();
session_destroy();

session_start();
set_flash('success', 'You have been successfully logged out.');
header('Location: ' . base_url('login.php'));
exit;

