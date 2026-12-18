<?php
session_start();
include(__DIR__ . '/../join/logintodatabase.php');
include(__DIR__ . '/_lib.php');

if (!isset($_SESSION['person_id'])) {
    header('Location: /join/?next=' . urlencode('/coupons/create.php'));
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
    die('Your account needs to be approved before you can create a coupon.');
}

$error = '';
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $offerTitle = trim($_POST['offer_title'] ?? '');
    $extraText = trim($_POST['extra_text'] ?? '');
    $incentiveAmount = isset($_POST['incentive_amount']) ? (float) $_POST['incentive_amount'] : 0;
    $expiresAt = $_POST['expires_at'] ?? '';
    $hasCap = isset($_POST['has_cap']) && $_POST['has_cap'] === '1';
    $maxRedemptions = $hasCap && isset($_POST['max_redemptions']) ? (int) $_POST['max_redemptions'] : null;

    if ($offerTitle === '') {
        $error = 'Please describe what the coupon offers.';
    } elseif ($incentiveAmount <= 0) {
        $error = 'The incentive per redemption must be greater than zero.';
    } elseif ($expiresAt === '' || strtotime($expiresAt) === false || strtotime($expiresAt) < strtotime('today')) {
        $error = 'Please choose a valid expiration date in the future.';
    } elseif ($hasCap && $maxRedemptions !== null && $maxRedemptions < 1) {
        $error = 'The redemption cap must be at least 1, or left unchecked for no cap.';
    } else {
        $insert = mysqli_prepare($conn, "INSERT INTO coupons (creator_id, offer_title, extra_text, incentive_amount, expires_at, max_redemptions, status) VALUES (?, ?, ?, ?, ?, ?, 'pending_approval')");
        mysqli_stmt_bind_param($insert, "issdsi", $personId, $offerTitle, $extraText, $incentiveAmount, $expiresAt, $maxRedemptions);
        if (mysqli_stmt_execute($insert)) {
            $submitted = true;
        } else {
            $error = 'Something went wrong saving your coupon. Please try again.';
        }
        mysqli_stmt_close($insert);
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create a Coupon — Mythos Events</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --midnight:   #0D0B1A;
    --card:       #201C32;
    --purple:     #6B3FA0;
    --purple-lt:  #9B6FD0;
    --purple-dim: rgba(107,63,160,0.25);
    --gold:       #E8C547;
    --lilac:      #C4A8E8;
    --white:      #FFFFFF;
    --muted:      rgba(196,168,232,0.6);
    --success:    #22c55e;
    --error:      #ef4444;
  }
  body { background: var(--midnight); color: var(--lilac); font-family: 'Inter', sans-serif; font-size: 15px; line-height: 1.6; min-height: 100vh; padding: 20px; }
  nav { display: flex; gap: 20px; margin-bottom: 30px; align-items: center; border-bottom: 1px solid var(--purple-dim); padding-bottom: 15px; }
  .nav-logo { font-family: 'Cinzel', serif; font-weight: 900; font-size: 18px; color: var(--white); text-decoration: none; }
  .nav-logo span { color: var(--gold); }
  .nav-link { font-size: 13px; color: var(--muted); text-decoration: none; }
  .nav-link:hover { color: var(--white); }
  .container { max-width: 600px; margin: 0 auto; }
  h1 { font-family: 'Cinzel', serif; font-size: 26px; font-weight: 900; color: var(--white); margin-bottom: 8px; }
  .subtitle { color: var(--muted); margin-bottom: 30px; font-size: 14px; }
  .card { background: var(--card); border: 1px solid var(--purple-dim); border-radius: 8px; padding: 24px; }
  .form-group { margin-bottom: 18px; }
  label { display: block; font-size: 12px; letter-spacing: 0.08em; color: var(--purple-lt); margin-bottom: 6px; }
  .hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
  input[type=text], input[type=number], input[type=date], textarea {
    width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--purple-dim); border-radius: 6px;
    padding: 10px; color: var(--white); font-family: 'Inter', sans-serif; font-size: 14px;
  }
  input:focus, textarea:focus { border-color: var(--purple-lt); background: rgba(107,63,160,0.1); outline: none; }
  textarea { min-height: 90px; resize: vertical; }
  .checkbox-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
  .checkbox-row input { width: auto; }
  .btn { padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-family: 'Cinzel', serif; font-size: 13px; letter-spacing: 0.08em; background: var(--purple); color: var(--white); }
  .btn:hover { background: var(--purple-lt); }
  .message { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
  .message.error { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; }
  .message.success { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #86efac; }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/coupons/index.php" class="nav-link">Browse Coupons</a>
  <a href="/coupons/mine.php" class="nav-link">My Coupons</a>
  <a href="/join/dashboard.php" class="nav-link">My Dashboard</a>
</nav>

<div class="container">
  <h1>Create a Coupon</h1>
  <p class="subtitle">Affiliates can pick this up and distribute it once it's approved. You'll owe the incentive amount per redemption they bring in.</p>

  <?php if ($submitted): ?>
    <div class="message success">✓ Submitted — this goes live for affiliates once an admin approves it.</div>
    <a href="/coupons/mine.php" class="nav-link">See your coupons →</a>
  <?php else: ?>
    <?php if ($error): ?><div class="message error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <div class="card">
      <form method="post" id="couponForm">
        <div class="form-group">
          <label>WHAT IS OFFERED</label>
          <input type="text" name="offer_title" placeholder="e.g. $5 off cover, free appetizer with any entree" value="<?php echo htmlspecialchars($_POST['offer_title'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label>EXTRA TEXT <span style="font-weight:400;color:var(--muted);">(fine print, optional)</span></label>
          <textarea name="extra_text" placeholder="Any restrictions, limits, or details customers should know"><?php echo htmlspecialchars($_POST['extra_text'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
          <label>INCENTIVE PER REDEMPTION ($)</label>
          <input type="number" step="0.01" min="0.01" name="incentive_amount" placeholder="2.00" value="<?php echo htmlspecialchars($_POST['incentive_amount'] ?? ''); ?>">
          <div class="hint">What you pay the affiliate team for each time this coupon gets redeemed.</div>
        </div>
        <div class="form-group">
          <label>EXPIRATION DATE</label>
          <input type="date" name="expires_at" value="<?php echo htmlspecialchars($_POST['expires_at'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <div class="checkbox-row">
            <input type="checkbox" id="hasCap" name="has_cap" value="1" onchange="document.getElementById('capField').style.display = this.checked ? 'block' : 'none';" <?php echo (isset($_POST['has_cap'])) ? 'checked' : ''; ?>>
            <label for="hasCap" style="margin-bottom:0;">Limit the total number of redemptions</label>
          </div>
          <div id="capField" style="display: <?php echo isset($_POST['has_cap']) ? 'block' : 'none'; ?>;">
            <input type="number" min="1" name="max_redemptions" placeholder="e.g. 50" value="<?php echo htmlspecialchars($_POST['max_redemptions'] ?? ''); ?>">
            <div class="hint">Once this many redemptions are confirmed, the coupon stops working. Leave unchecked for no cap — your expiration date is then the only limit.</div>
          </div>
        </div>
        <button type="submit" class="btn">Submit for Review</button>
      </form>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
