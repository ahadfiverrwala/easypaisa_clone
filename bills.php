<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}
require 'db.php';

$providers = ['KE', 'LESCO', 'Jazz', 'Telenor', 'PTCL', 'SNGPL'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $provider = $_POST['provider'];
    $bill_type = $_POST['bill_type'];
    $amount = $_POST['amount'];
    $reference = $_POST['reference'];
    $pin = $_POST['pin'];

    $stmt = $conn->prepare("SELECT pin, balance FROM users u JOIN wallets w ON u.id = w.user_id WHERE u.id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (password_verify($pin, $user['pin']) && $user['balance'] >= $amount) {
        $conn->beginTransaction();
        try {
            $stmt = $conn->prepare("UPDATE wallets SET balance = balance - ? WHERE user_id = ?");
            $stmt->execute([$amount, $_SESSION['user_id']]);
            
            $stmt = $conn->prepare("INSERT INTO bill_payments (user_id, provider, bill_type, amount, reference_number) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $provider, $bill_type, $amount, $reference]);
            
            $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, status) VALUES (?, 'bill_payment', ?, 'completed')");
            $stmt->execute([$_SESSION['user_id'], $amount]);
            
            $conn->commit();
            echo "<script>alert('Bill payment successful!'); window.location.href='bills.php';</script>";
        } catch(Exception $e) {
            $conn->rollBack();
            echo "<script>alert('Payment failed: " . $e->getMessage() . "');</script>";
        }
    } else {
        echo "<script>alert('Invalid PIN or insufficient balance');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bills - Easypaisa Clone</title>
    <style>
        :root { --bg1:#0b1020; --bg2:#0a0f1a; --text:#e6e9f0; --muted:#a7b0c0; --card:#111827; --card2:#0f172a; --border:rgba(255,255,255,.10); --accent:#8b5cf6; --accent2:#06b6d4; }
        * { box-sizing: border-box; }
        body { font-family:'Inter','Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(120deg, rgba(139,92,246,.12), rgba(6,182,212,.08)), radial-gradient(1200px 800px at -10% -10%, rgba(34,197,94,.05), transparent), linear-gradient(180deg, var(--bg1), var(--bg2)); background-size:200% 200%, auto, auto; animation: gradientShift 18s ease infinite; margin:0; color:var(--text); }
        @keyframes gradientShift { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
        .navbar { position:sticky; top:0; z-index:50; background: rgba(17,24,39,.6); backdrop-filter: blur(10px); border-bottom:1px solid var(--border); padding:16px 24px; display:flex; justify-content:space-between; align-items:center; }
        .navbar a { color:var(--text); text-decoration:none; margin:0 12px; font-weight:600; letter-spacing:.3px; position:relative; }
        .navbar a::after { content:''; position:absolute; left:0; bottom:-6px; height:2px; width:0; background: linear-gradient(90deg, var(--accent), var(--accent2)); transition: width .25s; }
        .navbar a:hover::after { width:100%; }
        .container { max-width:680px; margin:28px auto; padding:0 24px 24px; animation: floatIn .6s ease both; }
        @keyframes floatIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        h2 { margin: 0 0 14px 0; background: linear-gradient(90deg, var(--accent), var(--accent2)); -webkit-background-clip:text; background-clip:text; color:transparent; }
        form { display:flex; flex-direction:column; gap:12px; background: linear-gradient(180deg, var(--card), var(--card2)); border:1px solid var(--border); padding:18px; border-radius:14px; box-shadow:0 10px 30px rgba(0,0,0,.35); }
        select, input { padding:12px; border:1px solid rgba(255,255,255,.08); border-radius:8px; font-size:16px; background:#0e0e12; color:var(--text); outline:none; transition:border-color .2s; }
        select:focus, input:focus { border-color: rgba(139,92,246,.35); }
        button { background:linear-gradient(180deg, #2a2a30, #1b1b20); color:var(--text); border:1px solid rgba(139,92,246,.35); border-radius:10px; padding:12px; font-weight:700; cursor:pointer; transition:transform .2s, box-shadow .2s, border-color .2s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(0,0,0,.45); border-color: rgba(6,182,212,.55); }
        @media (max-width: 768px) { .navbar { flex-direction:column; gap:8px; } }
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
        <h2>Bill Payments</h2>
        <form method="POST">
            <select name="provider" required>
                <?php foreach ($providers as $provider): ?>
                    <option value="<?php echo $provider; ?>"><?php echo $provider; ?></option>
                <?php endforeach; ?>
            </select>
            <select name="bill_type" required>
                <option value="electricity">Electricity</option>
                <option value="gas">Gas</option>
                <option value="water">Water</option>
                <option value="mobile">Mobile Recharge</option>
                <option value="internet">Internet</option>
            </select>
            <input type="number" name="amount" placeholder="Amount" required>
            <input type="text" name="reference" placeholder="Reference Number" required>
            <input type="password" name="pin" placeholder="Enter PIN" required>
            <button type="submit">Pay Bill</button>
        </form>
    </div>
</body>
</html>