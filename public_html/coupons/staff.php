<?php
session_start();
include(__DIR__ . '/../join/logintodatabase.php');

if (!isset($_SESSION['person_id'])) {
    header('Location: /join/?next=' . urlencode('/coupons/staff.php'));
    exit;
}

$personId = (int) $_SESSION['person_id'];
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $email = trim($_POST['email'] ?? '');
        $lookup = mysqli_prepare($conn, "SELECT id, first, last FROM people WHERE email = ?");
        mysqli_stmt_bind_param($lookup, "s", $email);
        mysqli_stmt_execute($lookup);
        $found = mysqli_stmt_get_result($lookup)->fetch_assoc();
        mysqli_stmt_close($lookup);

        if (!$found) {
            $message = 'No Mythos Events account found with that email — they need to join first.';
            $messageType = 'error';
        } elseif ((int) $found['id'] === $personId) {
            $message = 'You don\'t need to add yourself — you can already confirm your own coupons.';
            $messageType = 'error';
        } else {
            $insert = mysqli_prepare($conn, "INSERT INTO coupon_staff (account_id, staff_person_id, status) VALUES (?, ?, 'active') ON DUPLICATE KEY UPDATE status = 'active'");
            mysqli_stmt_bind_param($insert, "ii", $personId, $found['id']);
            mysqli_stmt_execute($insert);
            mysqli_stmt_close($insert);
            $message = htmlspecialchars($found['first'] . ' ' . $found['last']) . ' can now confirm redemptions for your coupons.';
            $messageType = 'success';
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'revoke' && isset($_POST['staff_person_id'])) {
        $staffId = (int) $_POST['staff_person_id'];
        $revoke = mysqli_prepare($conn, "UPDATE coupon_staff SET status = 'revoked' WHERE account_id = ? AND staff_person_id = ?");
        mysqli_stmt_bind_param($revoke, "ii", $personId, $staffId);
        mysqli_stmt_execute($revoke);
        mysqli_stmt_close($revoke);
        $message = 'Removed.';
        $messageType = 'success';
    }
}

$staffStmt = mysqli_prepare($conn, "SELECT p.id, p.first, p.last, p.email FROM coupon_staff cs JOIN people p ON p.id = cs.staff_person_id WHERE cs.account_id = ? AND cs.status = 'active' ORDER BY p.first");
mysqli_stmt_bind_param($staffStmt, "i", $personId);
mysqli_stmt_execute($staffStmt);
$staffList = mysqli_stmt_get_result($staffStmt)->fetch_all(MYSQLI_ASSOC);
mysqli_stmt_close($staffStmt);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Staff — Mythos Events</title>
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
  .container { max-width: 500px; margin: 0 auto; }
  h1 { font-family: 'Cinzel', serif; font-size: 24px; font-weight: 900; color: var(--white); margin-bottom: 8px; }
  .subtitle { color: var(--muted); margin-bottom: 26px; font-size: 14px; }
  .card { background: var(--card); border: 1px solid var(--purple-dim); border-radius: 8px; padding: 24px; margin-bottom: 24px; }
  label { display: block; font-size: 12px; letter-spacing: 0.08em; color: var(--purple-lt); margin-bottom: 6px; }
  input[type=email] { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--purple-dim); border-radius: 6px; padding: 10px; color: var(--white); font-family: 'Inter', sans-serif; font-size: 14px; }
  input:focus { border-color: var(--purple-lt); outline: none; }
  .btn { margin-top: 12px; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 0.08em; background: var(--purple); color: var(--white); }
  .btn:hover { background: var(--purple-lt); }
  .btn-revoke { background: transparent; color: #fca5a5; border: 1px solid rgba(239,68,68,0.4); padding: 6px 14px; font-size: 11px; }
  .staff-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--purple-dim); }
  .staff-row:last-child { border-bottom: none; }
  .message { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
  .message.error { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; }
  .message.success { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #86efac; }
  .empty { color: var(--muted); font-size: 14px; }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/coupons/mine.php" class="nav-link">My Coupons</a>
  <a href="/coupons/confirm.php" class="nav-link">Confirm a Redemption</a>
  <a href="/join/dashboard.php" class="nav-link">My Dashboard</a>
</nav>

<div class="container">
  <h1>Manage Staff</h1>
  <p class="subtitle">Anyone you add here can confirm redemptions for all your coupons — useful for actual staff at a venue, not just you.</p>

  <?php if ($message): ?><div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div><?php endif; ?>

  <div class="card">
    <form method="post">
      <input type="hidden" name="action" value="add">
      <label>ADD STAFF BY EMAIL</label>
      <input type="email" name="email" placeholder="staff@example.com" required>
      <div style="font-size:12px;color:var(--muted);margin-top:6px;">They need an existing Mythos Events account.</div>
      <button type="submit" class="btn">Add Staff</button>
    </form>
  </div>

  <div class="card">
    <?php if (count($staffList) === 0): ?>
      <p class="empty">No staff added yet — it's just you for now.</p>
    <?php else: foreach ($staffList as $s): ?>
      <div class="staff-row">
        <span><?php echo htmlspecialchars($s['first'] . ' ' . $s['last']); ?> <span style="color:var(--muted);font-size:13px;">(<?php echo htmlspecialchars($s['email']); ?>)</span></span>
        <form method="post" style="margin:0;">
          <input type="hidden" name="action" value="revoke">
          <input type="hidden" name="staff_person_id" value="<?php echo (int) $s['id']; ?>">
          <button type="submit" class="btn-revoke">Remove</button>
        </form>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>

</body>
</html>
