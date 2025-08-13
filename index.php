<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}
require 'db.php';

$stmt = $conn->prepare("SELECT balance FROM wallets WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$wallet = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easypaisa Clone - Home</title>
    <style>
        :root { --bg1:#0b1020; --bg2:#0a0f1a; --text:#e6e9f0; --muted:#a7b0c0; --card:#111827; --card2:#0f172a; --border:rgba(255,255,255,.10); --accent:#8b5cf6; --accent2:#06b6d4; --accent3:#22c55e; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            color: var(--text);
            background: linear-gradient(120deg, rgba(139,92,246,.12), rgba(6,182,212,.08)),
                        radial-gradient(1200px 800px at -10% -10%, rgba(34,197,94,.05), transparent),
                        linear-gradient(180deg, var(--bg1), var(--bg2));
            background-size: 200% 200%, auto, auto;
            animation: gradientShift 18s ease infinite;
        }
        @keyframes gradientShift { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
        .navbar {
            position: sticky; top: 0; z-index: 50;
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 24px; background: rgba(17,24,39,.6); backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }
        .navbar a { color: var(--text); text-decoration: none; margin: 0 10px; font-weight: 600; letter-spacing: .2px; position: relative; }
        .navbar a::after { content: ''; position: absolute; left: 0; bottom: -6px; height: 2px; width: 0; background: linear-gradient(90deg, var(--accent), var(--accent2)); transition: width .25s ease; }
        .navbar a:hover::after { width: 100%; }
        .container { max-width: 1100px; margin: 28px auto; padding: 0 24px 24px; animation: floatIn .6s ease both; }
        @keyframes floatIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .wallet-balance {
            background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
            border: 1px solid var(--border);
            padding: 24px; border-radius: 16px; text-align: center; font-size: 24px; margin-bottom: 22px;
            box-shadow: 0 10px 30px rgba(0,0,0,.35);
        }
        .services { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .service-card {
            background: linear-gradient(180deg, var(--card), var(--card2)); border: 1px solid var(--border);
            padding: 22px; border-radius: 14px; text-align: center; cursor: pointer;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,.35); position: relative; overflow: hidden;
        }
        .service-card::before { content: ''; position: absolute; inset: -1px; background: conic-gradient(from 180deg at 50% 50%, transparent 0%, rgba(139,92,246,.35) 25%, rgba(6,182,212,.35) 50%, transparent 75%); filter: blur(18px); opacity: 0; transition: opacity .25s ease; }
        .service-card:hover { transform: translateY(-4px); border-color: rgba(139,92,246,.35); box-shadow: 0 18px 40px rgba(0,0,0,.45); }
        .service-card:hover::before { opacity: .6; }
        .service-card h3 { margin: 0 0 6px 0; background: linear-gradient(90deg, var(--accent), var(--accent2)); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .service-card p { margin: 0; color: var(--muted); }
        @media (max-width: 768px) { .navbar { flex-direction: column; gap: 8px; } .services { grid-template-columns: 1fr; } }
    </style>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="index.php">Home</a>
            <a href="wallet.php">Wallet</a>
            <a href="transfer.php">Transfer</a>
            <a href="bills.php">Bills</a>
            <a href="history.php">History</a>
            <a href="account.php">Account</a>
        </div>
        <a href="logout.php">Logout</a>
    </div>
    <div class="container">
        <div class="wallet-balance">
            Wallet Balance: PKR <?php echo number_format($wallet['balance'], 2); ?>
        </div>
        <div class="services">
            <div class="service-card" onclick="redirectTo('wallet.php')">
                <h3>Wallet</h3>
                <p>Manage your digital funds</p>
            </div>
            <div class="service-card" onclick="redirectTo('transfer.php')">
                <h3>Money Transfer</h3>
                <p>Send money instantly</p>
            </div>
            <div class="service-card" onclick="redirectTo('bills.php')">
                <h3>Bill Payments</h3>
                <p>Pay utilities & recharge</p>
            </div>
            <div class="service-card" onclick="redirectTo('history.php')">
                <h3>Transaction History</h3>
                <p>View all transactions</p>
            </div>
        </div>
    </div>
</body>
</html>