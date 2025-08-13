<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Easypaisa Clone</title>
    <style>
        :root { --bg1:#0b1020; --bg2:#0a0f1a; --text:#e6e9f0; --muted:#a7b0c0; --card:#111827; --card2:#0f172a; --border:rgba(255,255,255,.10); --accent:#8b5cf6; --accent2:#06b6d4; }
        * { box-sizing: border-box; }
        body {
            font-family:'Inter','Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg, rgba(139,92,246,.12), rgba(6,182,212,.08)),
                        radial-gradient(1200px 800px at -10% -10%, rgba(34,197,94,.05), transparent),
                        linear-gradient(180deg, var(--bg1), var(--bg2));
            background-size: 200% 200%, auto, auto;
            animation: gradientShift 18s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: var(--text);
        }
        @keyframes gradientShift { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
        .card { background: linear-gradient(180deg, var(--card), var(--card2)); border:1px solid var(--border); padding:28px; border-radius:16px; width: 420px; text-align:center; box-shadow:0 20px 50px rgba(0,0,0,.5); animation: floatIn .6s ease both; }
        @keyframes floatIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        h2 { margin:0 0 8px 0; background: linear-gradient(90deg, var(--accent), var(--accent2)); -webkit-background-clip:text; background-clip:text; color:transparent; }
        p { margin: 0; color: var(--muted); }
        .spinner { width: 42px; height: 42px; border-radius: 50%; border: 3px solid rgba(255,255,255,.15); border-top-color: var(--accent2); margin: 14px auto 10px; animation: spin 0.9s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
    <script>
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 2000);
    </script>
</head>
<body>
    <div class="card">
        <div class="spinner"></div>
        <h2>Logged out successfully</h2>
        <p>Redirecting to login...</p>
    </div>
</body>
</html>