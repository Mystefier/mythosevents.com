<?php
// Public, no login required — this is what a customer sees after scanning
// an affiliate's QR code. It must NEVER write a redemption by itself; it only
// displays a short-lived code that venue staff type into confirm.php. See
// _lib.php for why that split matters.
include(__DIR__ . '/../join/logintodatabase.php');
include(__DIR__ . '/_lib.php');

$token = $_GET['token'] ?? '';
$distribution = null;
$coupon = null;
$errorMessage = '';

if ($token === '') {
    $errorMessage = 'No coupon specified.';
} else {
    $stmt = mysqli_prepare($conn, "
        SELECT d.id AS distribution_id, d.status AS distribution_status,
               c.id AS coupon_id, c.offer_title, c.extra_text, c.expires_at, c.max_redemptions, c.status AS coupon_status
        FROM coupon_distributions d
        JOIN coupons c ON c.id = d.coupon_id
        WHERE d.redemption_token = ?
    ");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $row = mysqli_stmt_get_result($stmt)->fetch_assoc();
    mysqli_stmt_close($stmt);

    if (!$row) {
        $errorMessage = 'This coupon link isn\'t valid.';
    } elseif ($row['distribution_status'] !== 'active' || $row['coupon_status'] !== 'approved') {
        $errorMessage = 'This coupon is no longer active.';
    } elseif (strtotime($row['expires_at']) < strtotime('today')) {
        $errorMessage = 'This coupon has expired.';
    } elseif ($row['max_redemptions'] !== null && coupon_redemption_count($conn, $row['coupon_id']) >= (int) $row['max_redemptions']) {
        $errorMessage = 'This coupon has reached its redemption limit.';
    } else {
        $distribution = $row;
        $code = coupon_generate_unique_code($conn);
        $update = mysqli_prepare($conn, "UPDATE coupon_distributions SET current_code = ?, current_code_expires_at = DATE_ADD(NOW(), INTERVAL 5 MINUTE), current_code_used_at = NULL WHERE id = ?");
        mysqli_stmt_bind_param($update, "si", $code, $row['distribution_id']);
        mysqli_stmt_execute($update);
        mysqli_stmt_close($update);
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Redeem Coupon — Mythos Events</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --midnight: #0D0B1A; --card: #201C32; --purple: #6B3FA0; --purple-lt: #9B6FD0;
    --purple-dim: rgba(107,63,160,0.25); --gold: #E8C547; --lilac: #C4A8E8; --white: #FFFFFF; --muted: rgba(196,168,232,0.6);
  }
  body {
    background: var(--midnight); color: var(--lilac); font-family: 'Inter', sans-serif;
    min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; text-align: center;
  }
  .card { background: var(--card); border: 1px solid var(--purple-dim); border-radius: 16px; padding: 36px 28px; max-width: 420px; width: 100%; }
  .eyebrow { font-family: 'Cinzel Decorative', serif; font-size: 10px; letter-spacing: 0.3em; color: var(--purple-lt); margin-bottom: 14px; }
  h1 { font-family: 'Cinzel', serif; font-size: 22px; color: var(--white); margin-bottom: 10px; }
  .extra { color: var(--muted); font-size: 14px; margin-bottom: 28px; }
  .code { font-family: 'Cinzel', serif; font-size: 48px; letter-spacing: 0.1em; color: var(--gold); margin: 18px 0; }
  .instructions { font-size: 14px; color: var(--muted); margin-bottom: 8px; }
  .timer { font-size: 12px; color: var(--purple-lt); }
  .error { color: #fca5a5; font-size: 15px; }
</style>
</head>
<body>
  <div class="card">
    <?php if ($errorMessage): ?>
      <div class="eyebrow">Mythos Events</div>
      <p class="error"><?php echo htmlspecialchars($errorMessage); ?></p>
    <?php else: ?>
      <div class="eyebrow">Your Coupon</div>
      <h1><?php echo htmlspecialchars($distribution['offer_title']); ?></h1>
      <?php if ($distribution['extra_text']): ?><div class="extra"><?php echo htmlspecialchars($distribution['extra_text']); ?></div><?php endif; ?>
      <p class="instructions">Show this screen to staff to redeem:</p>
      <div class="code"><?php echo htmlspecialchars(rtrim(chunk_split($code, 3, ' '))); ?></div>
      <p class="timer">This code is only good for 5 minutes. If it expires, just reload this page for a new one.</p>
    <?php endif; ?>
  </div>
</body>
</html>
