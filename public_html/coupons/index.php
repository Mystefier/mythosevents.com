<?php
session_start();
include(__DIR__ . '/../join/logintodatabase.php');
include(__DIR__ . '/_lib.php');

if (!isset($_SESSION['person_id'])) {
    header('Location: /join/?next=' . urlencode('/coupons/index.php'));
    exit;
}

$personId = (int) $_SESSION['person_id'];
$stmt = mysqli_prepare($conn, "SELECT id, application_status FROM people WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $personId);
mysqli_stmt_execute($stmt);
$person = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);

if (!$person || $person['application_status'] !== 'approved') {
    http_response_code(403);
    die('Your account needs to be approved before you can distribute a coupon.');
}

// Handle "Distribute This"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['coupon_id'])) {
    $couponId = (int) $_POST['coupon_id'];
    $couponStmt = mysqli_prepare($conn, "SELECT id, max_redemptions, expires_at FROM coupons WHERE id = ? AND status = 'approved' AND expires_at >= CURDATE()");
    mysqli_stmt_bind_param($couponStmt, "i", $couponId);
    mysqli_stmt_execute($couponStmt);
    $coupon = mysqli_stmt_get_result($couponStmt)->fetch_assoc();
    mysqli_stmt_close($couponStmt);

    if ($coupon) {
        $token = coupon_generate_token();
        $insert = mysqli_prepare($conn, "INSERT IGNORE INTO coupon_distributions (coupon_id, affiliate_id, redemption_token) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($insert, "iis", $couponId, $personId, $token);
        mysqli_stmt_execute($insert);
        mysqli_stmt_close($insert);
    }
    header('Location: /coupons/mine.php');
    exit;
}

// My existing distributions, to show "already distributing" instead of the button
$myDistStmt = mysqli_prepare($conn, "SELECT coupon_id FROM coupon_distributions WHERE affiliate_id = ?");
mysqli_stmt_bind_param($myDistStmt, "i", $personId);
mysqli_stmt_execute($myDistStmt);
$myDistRes = mysqli_stmt_get_result($myDistStmt);
$myDistCouponIds = [];
while ($row = mysqli_fetch_assoc($myDistRes)) { $myDistCouponIds[] = (int) $row['coupon_id']; }
mysqli_stmt_close($myDistStmt);

$couponsStmt = mysqli_prepare($conn, "
    SELECT c.*, p.first, p.last,
           (SELECT COUNT(*) FROM coupon_redemptions r JOIN coupon_distributions d ON d.id = r.distribution_id WHERE d.coupon_id = c.id) AS redemption_count
    FROM coupons c
    JOIN people p ON c.creator_id = p.id
    WHERE c.status = 'approved' AND c.expires_at >= CURDATE()
    ORDER BY c.created_at DESC
");
$couponsStmt->execute();
$coupons = $couponsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$couponsStmt->close();
mysqli_close($conn);

// Filter out coupons that have hit their redemption cap
$coupons = array_filter($coupons, function ($c) {
    return $c['max_redemptions'] === null || (int) $c['redemption_count'] < (int) $c['max_redemptions'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Browse Coupons — Mythos Events</title>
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
  .container { max-width: 900px; margin: 0 auto; }
  h1 { font-family: 'Cinzel', serif; font-size: 28px; font-weight: 900; color: var(--white); margin-bottom: 8px; }
  .subtitle { color: var(--muted); margin-bottom: 30px; font-size: 14px; }
  .coupon-card { background: var(--card); border: 1px solid var(--purple-dim); border-radius: 8px; padding: 24px; margin-bottom: 20px; }
  .coupon-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; flex-wrap: wrap; gap: 8px; }
  .coupon-title { font-family: 'Cinzel', serif; font-size: 17px; font-weight: 700; color: var(--white); }
  .coupon-incentive { font-family: 'Cinzel', serif; font-size: 18px; color: var(--gold); white-space: nowrap; }
  .coupon-extra { color: var(--muted); margin-bottom: 14px; font-size: 14px; }
  .coupon-meta { font-size: 13px; color: var(--muted); margin-bottom: 16px; }
  .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 0.1em; background: var(--purple); color: var(--white); }
  .btn:hover { background: var(--purple-lt); }
  .already { font-size: 13px; color: var(--success, #22c55e); }
  .empty { text-align: center; padding: 40px; color: var(--muted); }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/coupons/create.php" class="nav-link">Create a Coupon</a>
  <a href="/coupons/mine.php" class="nav-link">My Coupons</a>
  <a href="/join/dashboard.php" class="nav-link">My Dashboard</a>
</nav>

<div class="container">
  <h1>Browse Coupons</h1>
  <p class="subtitle">Pick one up and get your own trackable link + QR code — you earn the incentive for every redemption traced back to you.</p>

  <?php if (count($coupons) === 0): ?>
    <div class="empty">No coupons available to distribute right now.</div>
  <?php else: foreach ($coupons as $c): ?>
    <div class="coupon-card">
      <div class="coupon-header">
        <div class="coupon-title"><?php echo htmlspecialchars($c['offer_title']); ?></div>
        <div class="coupon-incentive">$<?php echo number_format((float)$c['incentive_amount'], 2); ?> / redemption</div>
      </div>
      <?php if ($c['extra_text']): ?><div class="coupon-extra"><?php echo htmlspecialchars($c['extra_text']); ?></div><?php endif; ?>
      <div class="coupon-meta">From <?php echo htmlspecialchars($c['first'] . ' ' . $c['last']); ?> · Expires <?php echo htmlspecialchars($c['expires_at']); ?></div>
      <?php if (in_array((int)$c['id'], $myDistCouponIds, true)): ?>
        <span class="already">✓ You're already distributing this — <a href="/coupons/mine.php" class="nav-link">view your QR</a></span>
      <?php else: ?>
        <form method="post">
          <input type="hidden" name="coupon_id" value="<?php echo (int)$c['id']; ?>">
          <button type="submit" class="btn">Distribute This ✦</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endforeach; endif; ?>
</div>

</body>
</html>
