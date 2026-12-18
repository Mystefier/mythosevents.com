<?php
session_start();
include(__DIR__ . '/../join/logintodatabase.php');
include(__DIR__ . '/_lib.php');

if (!isset($_SESSION['person_id'])) {
    header('Location: /join/?next=' . urlencode('/coupons/mine.php'));
    exit;
}

$personId = (int) $_SESSION['person_id'];

// Coupons I created
$createdStmt = mysqli_prepare($conn, "
    SELECT c.*,
           (SELECT COUNT(*) FROM coupon_redemptions r JOIN coupon_distributions d ON d.id = r.distribution_id WHERE d.coupon_id = c.id) AS redemption_count,
           (SELECT COALESCE(SUM(payout_amount), 0) FROM coupon_redemptions r JOIN coupon_distributions d ON d.id = r.distribution_id WHERE d.coupon_id = c.id AND r.payout_status = 'pending') AS pending_payout
    FROM coupons c
    WHERE c.creator_id = ?
    ORDER BY c.created_at DESC
");
mysqli_stmt_bind_param($createdStmt, "i", $personId);
mysqli_stmt_execute($createdStmt);
$created = mysqli_stmt_get_result($createdStmt)->fetch_all(MYSQLI_ASSOC);
mysqli_stmt_close($createdStmt);

// Coupons I'm distributing
$distStmt = mysqli_prepare($conn, "
    SELECT d.id AS distribution_id, d.redemption_token, c.offer_title, c.extra_text, c.incentive_amount, c.expires_at, c.status,
           (SELECT COUNT(*) FROM coupon_redemptions r WHERE r.distribution_id = d.id) AS my_redemption_count,
           (SELECT COALESCE(SUM(payout_amount), 0) FROM coupon_redemptions r WHERE r.distribution_id = d.id) AS my_total_earned
    FROM coupon_distributions d
    JOIN coupons c ON c.id = d.coupon_id
    WHERE d.affiliate_id = ?
    ORDER BY d.created_at DESC
");
mysqli_stmt_bind_param($distStmt, "i", $personId);
mysqli_stmt_execute($distStmt);
$distributing = mysqli_stmt_get_result($distStmt)->fetch_all(MYSQLI_ASSOC);
mysqli_stmt_close($distStmt);

// Am I staff for anyone else's coupons?
$staffForStmt = mysqli_prepare($conn, "SELECT p.first, p.last FROM coupon_staff cs JOIN people p ON p.id = cs.account_id WHERE cs.staff_person_id = ? AND cs.status = 'active'");
mysqli_stmt_bind_param($staffForStmt, "i", $personId);
mysqli_stmt_execute($staffForStmt);
$staffFor = mysqli_stmt_get_result($staffForStmt)->fetch_all(MYSQLI_ASSOC);
mysqli_stmt_close($staffForStmt);

mysqli_close($conn);

$canConfirm = count($created) > 0 || count($staffFor) > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Coupons — Mythos Events</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --midnight: #0D0B1A; --card: #201C32; --purple: #6B3FA0; --purple-lt: #9B6FD0;
    --purple-dim: rgba(107,63,160,0.25); --gold: #E8C547; --lilac: #C4A8E8; --white: #FFFFFF; --muted: rgba(196,168,232,0.6);
    --success: #22c55e;
  }
  body { background: var(--midnight); color: var(--lilac); font-family: 'Inter', sans-serif; font-size: 15px; line-height: 1.6; min-height: 100vh; padding: 20px; }
  nav { display: flex; gap: 20px; margin-bottom: 30px; align-items: center; border-bottom: 1px solid var(--purple-dim); padding-bottom: 15px; flex-wrap: wrap; }
  .nav-logo { font-family: 'Cinzel', serif; font-weight: 900; font-size: 18px; color: var(--white); text-decoration: none; }
  .nav-logo span { color: var(--gold); }
  .nav-link { font-size: 13px; color: var(--muted); text-decoration: none; }
  .nav-link:hover { color: var(--white); }
  .container { max-width: 900px; margin: 0 auto; }
  h1 { font-family: 'Cinzel', serif; font-size: 28px; font-weight: 900; color: var(--white); margin-bottom: 8px; }
  h2 { font-family: 'Cinzel', serif; font-size: 18px; color: var(--white); margin: 36px 0 16px; }
  .subtitle { color: var(--muted); margin-bottom: 10px; font-size: 14px; }
  .coupon-card { background: var(--card); border: 1px solid var(--purple-dim); border-radius: 8px; padding: 24px; margin-bottom: 20px; display: flex; gap: 20px; flex-wrap: wrap; }
  .coupon-info { flex: 1; min-width: 220px; }
  .coupon-title { font-family: 'Cinzel', serif; font-size: 16px; font-weight: 700; color: var(--white); margin-bottom: 8px; }
  .coupon-meta { font-size: 13px; color: var(--muted); margin-bottom: 6px; }
  .coupon-stat { font-size: 13px; color: var(--purple-lt); margin-top: 10px; }
  .status-tag { display: inline-block; font-size: 11px; padding: 3px 10px; border-radius: 10px; background: var(--purple-dim); color: var(--purple-lt); margin-left: 6px; }
  .qr-box { text-align: center; }
  .qr-box img { width: 140px; height: 140px; border-radius: 8px; background: #fff; padding: 6px; }
  .link-box { font-size: 11px; color: var(--muted); word-break: break-all; max-width: 140px; margin-top: 6px; }
  .empty { color: var(--muted); font-size: 14px; }
  .cta-box { background: rgba(107,63,160,0.1); border: 1px solid var(--purple-dim); border-radius: 8px; padding: 18px 22px; margin-top: 16px; font-size: 14px; }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/coupons/index.php" class="nav-link">Browse Coupons</a>
  <a href="/coupons/create.php" class="nav-link">Create a Coupon</a>
  <?php if ($canConfirm): ?><a href="/coupons/confirm.php" class="nav-link">Confirm a Redemption</a><?php endif; ?>
  <a href="/join/dashboard.php" class="nav-link">My Dashboard</a>
</nav>

<div class="container">
  <h1>My Coupons</h1>

  <h2>Coupons I'm Distributing</h2>
  <?php if (count($distributing) === 0): ?>
    <p class="empty">You're not distributing any coupons yet. <a href="/coupons/index.php" class="nav-link">Browse available ones →</a></p>
  <?php else: foreach ($distributing as $d):
    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=8&data=" . urlencode("https://mythosevents.com/coupons/redeem.php?token=" . $d['redemption_token']);
  ?>
    <div class="coupon-card">
      <div class="coupon-info">
        <div class="coupon-title"><?php echo htmlspecialchars($d['offer_title']); ?><span class="status-tag"><?php echo htmlspecialchars($d['status']); ?></span></div>
        <?php if ($d['extra_text']): ?><div class="coupon-meta"><?php echo htmlspecialchars($d['extra_text']); ?></div><?php endif; ?>
        <div class="coupon-meta">Incentive: $<?php echo number_format((float)$d['incentive_amount'], 2); ?> per redemption · Expires <?php echo htmlspecialchars($d['expires_at']); ?></div>
        <div class="coupon-stat"><?php echo (int)$d['my_redemption_count']; ?> redemption<?php echo $d['my_redemption_count'] == 1 ? '' : 's'; ?> so far · $<?php echo number_format((float)$d['my_total_earned'], 2); ?> earned</div>
      </div>
      <div class="qr-box">
        <img src="<?php echo htmlspecialchars($qrUrl); ?>" alt="QR code for this coupon">
        <div class="link-box">Share this QR — customers scan it to redeem.</div>
      </div>
    </div>
  <?php endforeach; endif; ?>

  <h2>Coupons I Created</h2>
  <?php if (count($created) === 0): ?>
    <p class="empty">You haven't created any coupons yet. <a href="/coupons/create.php" class="nav-link">Create one →</a></p>
  <?php else: foreach ($created as $c): ?>
    <div class="coupon-card">
      <div class="coupon-info">
        <div class="coupon-title"><?php echo htmlspecialchars($c['offer_title']); ?><span class="status-tag"><?php echo htmlspecialchars($c['status']); ?></span></div>
        <div class="coupon-meta">Incentive: $<?php echo number_format((float)$c['incentive_amount'], 2); ?> per redemption · Expires <?php echo htmlspecialchars($c['expires_at']); ?><?php echo $c['max_redemptions'] !== null ? ' · Cap: ' . (int)$c['max_redemptions'] : ''; ?></div>
        <div class="coupon-stat"><?php echo (int)$c['redemption_count']; ?> redemption<?php echo $c['redemption_count'] == 1 ? '' : 's'; ?> so far · $<?php echo number_format((float)$c['pending_payout'], 2); ?> owed to affiliates (not yet marked paid)</div>
      </div>
    </div>
  <?php endforeach; endif; ?>

  <?php if (count($created) > 0): ?>
    <div class="cta-box">
      Add staff who can confirm redemptions on your behalf (so it's not only you) — <a href="/coupons/staff.php" class="nav-link">manage staff →</a>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
