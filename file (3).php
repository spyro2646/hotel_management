<?php
include 'includes/config.php'; include 'includes/database.php';
session_start(); if (!isset($$_SESSION['auth'])) { header("Location: login.php"); exit(); }
createDatabaseTables($$conn); $$tab = $$_GET['tab'] ?? 'dashboard';
?>
<!DOCTYPE html><html><head><title>Hotel Management</title>
<style>body{display:flex;margin:0;font-family:sans-serif;background:#f4f4f4;}.sidebar{width:220px;background:#333;color:white;min-height:100vh;padding:20px;}.sidebar a{color:white;display:block;padding:12px;text-decoration:none;margin-bottom:5px;border-radius:4px;}.sidebar a:hover,.active{background:#667eea;}.content{flex:1;padding:30px;}</style>
</head><body><div class="sidebar"><h2>🏨 Hotel System</h2><a href="?tab=dashboard" class="<?= $$tab=='dashboard'?'active':'' ?>">Dashboard</a><a href="?tab=bookings" class="<?= $$tab=='bookings'?'active':'' ?>">Bookings</a><a href="?tab=rooms" class="<?= $$tab=='rooms'?'active':'' ?>">Rooms</a><a href="?tab=customers" class="<?= $$tab=='customers'?'active':'' ?>">Customers</a><br><a href="logout.php" style="background:#d9534f">Logout</a></div>
<div class="content"><?php include "pages/$$tab.php"; ?></div></body></html>
