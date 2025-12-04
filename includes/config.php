<?php
session_start();
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'citylink_db';
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) die("DB connection failed: ".$mysqli->connect_error);
function is_logged_in(){ return isset($_SESSION['user_id']); }
function require_login(){ if(!is_logged_in()){ header("Location: /citylink/auth/login.php"); exit; } }
function is_admin(){ return (isset($_SESSION['user_role']) && $_SESSION['user_role']==='admin'); }
?>