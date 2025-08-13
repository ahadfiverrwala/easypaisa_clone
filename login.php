<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $pin = $_POST['pin'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password']) && password_verify($pin, $user['pin'])) {
        $_SESSION['user_id'] = $user['id'];
        $two_factor_code = sprintf("%06d", mt_rand(0, 999999));
        $stmt = $conn->prepare("UPDATE users SET two_factor_code = ? WHERE id = ?");
        $stmt->execute([$two_factor_code, $user['id']]);
        // Simulate sending 2FA code (in production, use SMS/email)
        echo "<script>alert('2FA Code: $two_factor_code'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Easypaisa Clone</title>
    <style>
        :root { --bg1:#0b1020; --bg2:#0a0f1a; --text:#e6e9f0; --muted:#a7b0c0; --card:#111827; --card2:#0f172a; --border:rgba(255,255,255,.10); --accent:#8b5cf6; --accent2:#06b6d4; }
        * { box-sizing: border-box; }
        body { font-family:'Inter','Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(120deg, rgba(139,92,246,.12), rgba(6,182,212,.08)), radial-gradient(1200px 800px at -10% -10%, rgba(34,197,94,.05), transparent), linear-gradient(180deg, var(--bg1), var(--bg2)); background-size:200% 200%, auto, auto; animation: gradientShift 18s ease infinite; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; color:var(--text); }
        @keyframes gradientShift { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
        .login-container { background: linear-gradient(180deg, var(--card), var(--card2)); border:1px solid var(--border); padding:32px; border-radius:16px; width:420px; text-align:center; box-shadow:0 20px 50px rgba(0,0,0,.5); animation: floatIn .6s ease both; }
        @keyframes floatIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        h2 { margin:0 0 18px 0; background: linear-gradient(90deg, var(--accent), var(--accent2)); -webkit-background-clip:text; background-clip:text; color:transparent; }
        input { width:100%; padding:12px; margin:10px 0; border:1px solid rgba(255,255,255,.08); border-radius:10px; font-size:16px; background:#0e0e12; color:var(--text); outline:none; transition:border-color .2s; }
        input:focus { border-color: rgba(139,92,246,.35); }
        button { background:linear-gradient(180deg, #2a2a30, #1b1b20); color:var(--text); padding:12px; border:1px solid rgba(139,92,246,.35); border-radius:10px; width:100%; font-size:16px; font-weight:700; cursor:pointer; transition:transform .2s, box-shadow .2s, border-color .2s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(0,0,0,.45); border-color: rgba(6,182,212,.55); }
        a { color: var(--accent2); text-decoration:none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="pin" placeholder="4-digit PIN" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
    </div>
</body>
</html>