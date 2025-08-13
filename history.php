<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}
require 'db.php';

$stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$transactions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - Easypaisa Clone</title>
    <style>
        :root { --bg1:#0b1020; --bg2:#0a0f1a; --text:#e6e9f0; --muted:#a7b0c0; --card:#111827; --card2:#0f172a; --border:rgba(255,255,255,.10); --accent:#8b5cf6; --accent2:#06b6d4; }
        * { box-sizing: border-box; }
        body { font-family:'Inter','Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(120deg, rgba(139,92,246,.12), rgba(6,182,212,.08)), radial-gradient(1200px 800px at -10% -10%, rgba(34,197,94,.05), transparent), linear-gradient(180deg, var(--bg1), var(--bg2)); background-size:200% 200%, auto, auto; animation: gradientShift 18s ease infinite; margin:0; color:var(--text); }
        @keyframes gradientShift { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
        .navbar { position:sticky; top:0; z-index:50; background: rgba(17,24,39,.6); backdrop-filter: blur(10px); border-bottom:1px solid var(--border); padding:16px 24px; display:flex; justify-content:space-between; align-items:center; }
        .navbar a { color:var(--text); text-decoration:none; margin:0 12px; font-weight:600; letter-spacing:.3px; position:relative; }
        .navbar a::after { content:''; position:absolute; left:0; bottom:-6px; height:2px; width:0; background: linear-gradient(90deg, var(--accent), var(--accent2)); transition: width .25s; }
        .navbar a:hover::after { width:100%; }
        .container { max-width:900px; margin:28px auto; padding:0 24px 24px; animation: floatIn .6s ease both; }
        @keyframes floatIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        h2 { margin: 0 0 14px 0; background: linear-gradient(90deg, var(--accent), var(--accent2)); -webkit-background-clip:text; background-clip:text; color:transparent; }
        .table-wrap { background: linear-gradient(180deg, var(--card), var(--card2)); border:1px solid var(--border); border-radius:14px; box-shadow:0 10px 30px rgba(0,0,0,.35); overflow:hidden; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:14px 16px; border-bottom:1px solid rgba(255,255,255,.06); text-align:left; }
        th { background: rgba(139,92,246,.10); font-weight:700; }
        tr:hover { background: rgba(255,255,255,.02); }
        .badge { display:inline-block; padding:4px 10px; border-radius:999px; border:1px solid rgba(255,255,255,.12); font-size:12px; }
        .badge.ok { border-color: rgba(34,197,94,.6); color:#9be7b1; }
        .badge.fail { border-color: rgba(220,38,38,.6); color:#f5a3a3; }
        @media (max-width: 768px) { .navbar { flex-direction:column; gap:8px; } table { font-size: 14px; } }
    </style>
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
        <h2>Transaction History</h2>
        <table>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Recipient</th>
                <th>Status</th>
            </tr>
            <?php foreach ($transactions as $transaction): ?>
                <tr>
                    <td><?php echo $transaction['created_at']; ?></td>
                    <td><?php echo ucfirst($transaction['type']); ?></td>
                    <td>PKR <?php echo number_format($transaction['amount'], 2); ?></td>
                    <td><?php echo $transaction['recipient'] ?: '-'; ?></td>
                    <td><?php echo ucfirst($transaction['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>