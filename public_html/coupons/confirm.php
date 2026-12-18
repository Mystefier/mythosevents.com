<?php
session_start();
include(__DIR__ . '/../join/logintodatabase.php');
include(__DIR__ . '/_lib.php');

if (!isset($_SESSION['person_id'])) {
    header('Location: /join/?next=' . urlencode('/coupons/confirm.php'));
    exit;
}

$personId = (int) $_SESSION['person_id'];
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = preg_replace('/\D/', '', $_POST['code'] ?? '');

    if (strlen($code) !== 6) {
        $message = 'Enter the 6-digit code shown on the customer\'s screen.';
        $messageType = 'error';
    } else {
        $stmt = mysqli_prepare($conn, "
            SELECT d.id AS distribution_id, c.id AS coupon_id, c.offer_title, c.incentive_amount, c.status AS coupon_status, c.expires_at, c.max_redemptions, c.creator_id
            FROM coupon_distributions d
            JOIN coupons c ON c.id = d.coupon_id
            WHERE d.current_code = ? AND d.current_code_expires_at > NOW() AND d.current_code_used_at IS NULL
        ");
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        $row = mysqli_stmt_get_result($stmt)->fetch_assoc();
        mysqli_stmt_close($stmt);

        if (!$row) {
            $message = 'That code is invalid or has expired. Ask the customer to reload their coupon page for a fresh one.';
            $messageType = 'error';
        } elseif (!coupon_can_confirm_for($conn, $personId, (int) $row['creator_id'])) {
            $message = 'You don\'t have permission to confirm redemptions for this coupon.';
            $messageType = 'error';
        } elseif ($row['coupon_status'] !== 'approved') {
            $message = 'This coupon is no longer active.';
            $messageType = 'error';
        } elseif (strtotime($row['expires_at']) < strtotime('today')) {
            $message = 'This coupon has expired.';
            $messageType = 'error';
        } elseif ($row['max_redemptions'] !== null && coupon_redemption_count($conn, $row['coupon_id']) >= (int) $row['max_redemptions']) {
            $message = 'This coupon has already reached its redemption limit.';
            $messageType = 'error';
        } else {
            $insert = mysqli_prepare($conn, "INSERT INTO coupon_redemptions (distribution_id, confirmed_by_person_id, payout_amount) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($insert, "iid", $row['distribution_id'], $personId, $row['incentive_amount']);
            mysqli_stmt_execute($insert);
            mysqli_stmt_close($insert);

            $markUsed = mysqli_prepare($conn, "UPDATE coupon_distributions SET current_code_used_at = NOW() WHERE id = ?");
            mysqli_stmt_bind_param($markUsed, "i", $row['distribution_id']);
            mysqli_stmt_execute($markUsed);
            mysqli_stmt_close($markUsed);

            $message = 'Redeemed — "' . $row['offer_title'] . '". $' . number_format((float) $row['incentive_amount'], 2) . ' now owed to the affiliate who brought this customer.';
            $messageType = 'success';
        }
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirm a Redemption — Mythos Events</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --midnight: #0D0B1A; --card: #201C32; --purple: #6B3FA0; --purple-lt: #9B6FD0;
    --purple-dim: rgba(107,63,160,0.25); --gold: #E8C547; --lilac: #C4A8E8; --white: #FFFFFF; --muted: rgba(196,168,232,0.6);
  }
  body { background: var(--midnight); color: var(--lilac); font-family: 'Inter', sans-serif; font-size: 15px; line-height: 1.6; min-height: 100vh; padding: 20px; }
  nav { display: flex; gap: 20px; margin-bottom: 30px; align-items: center; border-bottom: 1px solid var(--purple-dim); padding-bottom: 15px; flex-wrap: wrap; }
  .nav-logo { font-family: 'Cinzel', serif; font-weight: 900; font-size: 18px; color: var(--white); text-decoration: none; }
  .nav-logo span { color: var(--gold); }
  .nav-link { font-size: 13px; color: var(--muted); text-decoration: none; }
  .nav-link:hover { color: var(--white); }
  .container { max-width: 440px; margin: 0 auto; }
  h1 { font-family: 'Cinzel', serif; font-size: 24px; font-weight: 900; color: var(--white); margin-bottom: 8px; }
  .subtitle { color: var(--muted); margin-bottom: 26px; font-size: 14px; }
  .card { background: var(--card); border: 1px solid var(--purple-dim); border-radius: 8px; padding: 24px; }
  input[type=text] { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--purple-dim); border-radius: 6px; padding: 14px; color: var(--white); font-family: 'Cinzel', serif; font-size: 22px; letter-spacing: 0.1em; text-align: center; }
  input:focus { border-color: var(--purple-lt); outline: none; }
  .btn { width: 100%; margin-top: 16px; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-family: 'Cinzel', serif; font-size: 13px; letter-spacing: 0.08em; background: var(--purple); color: var(--white); }
  .btn:hover { background: var(--purple-lt); }
  .message { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
  .message.error { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; }
  .message.success { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #86efac; }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/coupons/mine.php" class="nav-link">My Coupons</a>
  <a href="/coupons/staff.php" class="nav-link">Manage Staff</a>
  <a href="/join/dashboard.php" class="nav-link">My Dashboard</a>
</nav>

<div class="container">
  <h1>Confirm a Redemption</h1>
  <p class="subtitle">Type the code the customer is showing you. This is the only action that records the redemption — just giving the discount without entering the code here doesn't log anything.</p>

  <?php if ($message): ?><div class="message <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

  <div class="card">
    <form method="post">
      <input type="text" name="code" placeholder="000000" maxlength="6" inputmode="numeric" autofocus>
      <button type="submit" class="btn">Confirm Redemption</button>
    </form>
  </div>
</div>

</body>
</html>
