<?php require 'config.php';
if(isset($_SESSION['role'])){ header('Location: '.($_SESSION['role']==='user'?'user/dashboard.php':'panel/index.php')); exit; }
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - Blood Bank Management</title><link rel="stylesheet" href="assets/style.css">
<style>.ch{display:flex;gap:20px;justify-content:center;flex-wrap:wrap;margin-top:8vh}.ch a{width:250px;padding:30px 22px;border-radius:14px;color:#fff;text-decoration:none;box-shadow:0 5px 16px #0003}.ch h2{margin:0 0 8px;color:#fff}</style></head><body>
<h1 style="text-align:center;margin-top:7vh;color:#c62828">🩸 Blood Bank Management - Login</h1>
<div class="ch"><a href="user/login.php" style="background:#e53935"><h2>User Login</h2>Donors and patients</a>
<a href="staff/login.php" style="background:#00897b"><h2>Staff Login</h2>Blood bank staff</a>
<a href="admin/login.php" style="background:#263238"><h2>Admin Login</h2>Administrator</a></div>
<p style="text-align:center;margin-top:40px"><a href="index.php">&larr; Back to home</a></p></body></html>
