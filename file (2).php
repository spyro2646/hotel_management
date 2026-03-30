<?php
session_start();
if ($$_SERVER['REQUEST_METHOD'] == 'POST' && $$_POST['user'] == 'admin' && $$_POST['pass'] == 'admin123') {
    $_SESSION['auth'] = true; header("Location: index.php"); exit();
}
?>
<body style="background:#667eea;font-family:sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;">
<form method="POST" style="background:white;padding:30px;border-radius:8px;">
    <h2>Admin Login</h2>
    <input type="text" name="user" placeholder="admin" required style="display:block;width:250px;margin-bottom:10px;padding:10px;">
    <input type="password" name="pass" placeholder="admin123" required style="display:block;width:250px;margin-bottom:10px;padding:10px;">
    <button type="submit" style="width:100%;padding:10px;background:#764ba2;color:white;border:none;cursor:pointer;">Login</button>
</form>
</body>
