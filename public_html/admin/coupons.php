<?php
session_start();
include(__DIR__ . '/../join/logintodatabase.php');

if (!isset($_SESSION['person_id'])) {
    header('Location: /join/?next=' . urlencode('/admin/coupons.php'));
    exit;
}

$user_id = (int) $_SESSION['person_id'];
$userStmt = $conn->prepare("SELECT id, first, email, is_admin FROM people WHERE id = ?");
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc();
$userStmt->close();

if (!$user || !$user['is_admin']) {
    http_response_code(403);
    die('Admin access only.');
}

$message = '';
$coupon_id = isset($_POST['coupon_id']) ? (int) $_POST['coupon_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $coupon_id) {
    $status = $_POST['status'] ?? '';
    $rejection_reason = trim($_POST['rejection_reason'] ?? '');

    if ($status === 'approved') {
        $updateStmt = $conn->prepare("UPDATE coupons SET status = 'approved' WHERE id = ?");
        $updateStmt->bind_param("i", $coupon_id);
        if ($updateStmt->execute()) {
            $message = "✓ Coupon approved.";
        }
        $updateStmt->close();
    } elseif ($status === 'rejected') {
        $updateStmt = $conn->prepare("UPDATE coupons SET status = 'rejected', rejection_reason = ? WHERE id = ?");
        $updateStmt->bind_param("si", $rejection_reason, $coupon_id);
        if ($updateStmt->execute()) {
            $message = "✗ Coupon rejected.";
        }
        $updateStmt->close();
    }
}

$pendingStmt = $conn->prepare("
    SELECT c.*, p.first, p.last, p.email
    FROM coupons c
    JOIN people p ON c.creator_id = p.id
    WHERE c.status = 'pending_approval'
    ORDER BY c.created_at DESC
");
$pendingStmt->execute();
$pending = $pendingStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$pendingStmt->close();

$approvedStmt = $conn->prepare("
    SELECT c.*, p.first, p.last,
           (SELECT COUNT(*) FROM coupon_redemptions r JOIN coupon_distributions d ON d.id = r.distribution_id WHERE d.coupon_id = c.id) AS redemption_count
    FROM coupons c
    JOIN people p ON c.creator_id = p.id
    WHERE c.status = 'approved'
    ORDER BY c.updated_at DESC
");
$approvedStmt->execute();
$approved = $approvedStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$approvedStmt->close();

$rejectedStmt = $conn->prepare("
    SELECT c.*, p.first, p.last
    FROM coupons c
    JOIN people p ON c.creator_id = p.id
    WHERE c.status = 'rejected'
    ORDER BY c.updated_at DESC
");
$rejectedStmt->execute();
$rejected = $rejectedStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$rejectedStmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Coupon Moderation — Mythos Events Admin</title>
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
  .container { max-width: 1000px; margin: 0 auto; }
  h1 { font-family: 'Cinzel', serif; font-size: 28px; font-weight: 900; color: var(--white); margin-bottom: 8px; }
  .subtitle { color: var(--muted); margin-bottom: 30px; font-size: 14px; }
  .message { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #86efac; }
  .tabs { display: flex; gap: 20px; border-bottom: 1px solid var(--purple-dim); margin-bottom: 30px; }
  .tab-btn { background: none; border: none; color: var(--muted); font-family: 'Cinzel', serif; font-size: 13px; letter-spacing: 0.1em; padding: 12px 0; cursor: pointer; border-bottom: 2px solid transparent; }
  .tab-btn.active { color: var(--white); border-bottom-color: var(--gold); }
  .tab-content { display: none; }
  .tab-content.active { display: block; }
  .coupon-card { background: var(--card); border: 1px solid var(--purple-dim); border-radius: 8px; padding: 24px; margin-bottom: 20px; }
  .coupon-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px; }
  .coupon-title { font-family: 'Cinzel', serif; font-size: 16px; font-weight: 700; color: var(--white); }
  .coupon-meta { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin: 16px 0; font-size: 14px; }
  .meta-item { color: var(--muted); }
  .meta-label { font-weight: 600; color: var(--purple-lt); }
  .coupon-extra { color: var(--muted); line-height: 1.7; margin: 16px 0; }
  .coupon-creator { font-size: 13px; color: var(--muted); margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--purple-dim); }
  .coupon-actions { display: flex; gap: 12px; margin-top: 20px; flex-wrap: wrap; }
  .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 0.1em; }
  .btn-approve { background: var(--success); color: var(--midnight); }
  .btn-approve:hover { background: #16a34a; }
  .btn-reject { background: var(--error); color: var(--white); }
  .btn-reject:hover { background: #dc2626; }
  .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 100; align-items: center; justify-content: center; }
  .modal.active { display: flex; }
  .modal-content { background: var(--card); border: 1px solid var(--purple-dim); border-radius: 12px; padding: 28px; max-width: 400px; width: 90%; }
  .modal-title { font-family: 'Cinzel', serif; font-size: 18px; font-weight: 700; color: var(--white); margin-bottom: 16px; }
  .form-group { margin-bottom: 16px; }
  label { display: block; font-size: 12px; letter-spacing: 0.1em; color: var(--purple-lt); margin-bottom: 6px; }
  textarea { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--purple-dim); border-radius: 6px; padding: 10px; color: var(--white); font-family: 'Inter', sans-serif; }
  .modal-actions { display: flex; gap: 12px; margin-top: 20px; }
  .modal-actions button { flex: 1; padding: 10px; border: none; border-radius: 6px; cursor: pointer; }
  .modal-actions .cancel { background: var(--purple-dim); color: var(--white); }
  .modal-actions .confirm { background: var(--error); color: var(--white); }
  .empty { text-align: center; padding: 40px; color: var(--muted); }
  .count-badge { display: inline-block; background: var(--purple); color: var(--white); font-size: 11px; padding: 4px 10px; border-radius: 12px; margin-left: 8px; }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/admin/events.php" class="nav-link">Event Moderation</a>
  <a href="/admin/coupons.php" class="nav-link">Coupon Moderation</a>
  <a href="/join/admin.php" class="nav-link">People Moderation</a>
  <a href="/join/dashboard.php" class="nav-link">My Dashboard</a>
</nav>

<div class="container">
  <h1>Coupon Moderation</h1>
  <p class="subtitle">Review coupons before they're available for affiliates to distribute</p>

  <?php if ($message): ?><div class="message"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

  <div class="tabs">
    <button class="tab-btn active" onclick="switchTab('pending', this)">PENDING <span class="count-badge"><?php echo count($pending); ?></span></button>
    <button class="tab-btn" onclick="switchTab('approved', this)">APPROVED <span class="count-badge"><?php echo count($approved); ?></span></button>
    <button class="tab-btn" onclick="switchTab('rejected', this)">REJECTED <span class="count-badge"><?php echo count($rejected); ?></span></button>
  </div>

  <div id="pending" class="tab-content active">
    <?php if (count($pending) === 0): ?>
      <div class="empty">✓ No pending coupons. All caught up!</div>
    <?php else: foreach ($pending as $c): ?>
      <div class="coupon-card">
        <div class="coupon-header">
          <div class="coupon-title"><?php echo htmlspecialchars($c['offer_title']); ?></div>
          <div style="text-align:right;font-size:12px;color:var(--muted);"><?php echo (new DateTime($c['created_at']))->format('M j, g:ia'); ?></div>
        </div>
        <?php if ($c['extra_text']): ?><div class="coupon-extra"><?php echo htmlspecialchars($c['extra_text']); ?></div><?php endif; ?>
        <div class="coupon-meta">
          <div class="meta-item"><div class="meta-label">INCENTIVE PER REDEMPTION</div>$<?php echo number_format((float)$c['incentive_amount'], 2); ?></div>
          <div class="meta-item"><div class="meta-label">EXPIRES</div><?php echo htmlspecialchars($c['expires_at']); ?></div>
          <div class="meta-item"><div class="meta-label">MAX REDEMPTIONS</div><?php echo $c['max_redemptions'] !== null ? (int)$c['max_redemptions'] : 'No cap'; ?></div>
        </div>
        <div class="coupon-creator"><strong><?php echo htmlspecialchars($c['first'] . ' ' . $c['last']); ?></strong> (<?php echo htmlspecialchars($c['email']); ?>)</div>
        <div class="coupon-actions">
          <button class="btn btn-approve" onclick="approveCoupon(<?php echo (int)$c['id']; ?>)">✓ APPROVE</button>
          <button class="btn btn-reject" onclick="openRejectModal(<?php echo (int)$c['id']; ?>)">✗ REJECT</button>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>

  <div id="approved" class="tab-content">
    <?php if (count($approved) === 0): ?>
      <div class="empty">No approved coupons yet.</div>
    <?php else: foreach ($approved as $c): ?>
      <div class="coupon-card" style="opacity:0.85;">
        <div class="coupon-header">
          <div class="coupon-title"><?php echo htmlspecialchars($c['offer_title']); ?></div>
          <div style="text-align:right;font-size:12px;color:var(--muted);">Live</div>
        </div>
        <div class="coupon-meta">
          <div class="meta-item"><div class="meta-label">CREATOR</div><?php echo htmlspecialchars($c['first'] . ' ' . $c['last']); ?></div>
          <div class="meta-item"><div class="meta-label">REDEMPTIONS</div><?php echo (int)$c['redemption_count']; ?><?php echo $c['max_redemptions'] !== null ? ' / ' . (int)$c['max_redemptions'] : ''; ?></div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>

  <div id="rejected" class="tab-content">
    <?php if (count($rejected) === 0): ?>
      <div class="empty">No rejected coupons yet.</div>
    <?php else: foreach ($rejected as $c): ?>
      <div class="coupon-card" style="opacity:0.6;border-color:var(--error);">
        <div class="coupon-header">
          <div class="coupon-title"><?php echo htmlspecialchars($c['offer_title']); ?></div>
          <div style="text-align:right;font-size:12px;color:var(--error);">Rejected</div>
        </div>
        <div class="coupon-meta">
          <div class="meta-item"><div class="meta-label">CREATOR</div><?php echo htmlspecialchars($c['first'] . ' ' . $c['last']); ?></div>
        </div>
        <?php if ($c['rejection_reason']): ?><div class="coupon-extra" style="color:var(--error);"><strong>Reason:</strong> <?php echo htmlspecialchars($c['rejection_reason']); ?></div><?php endif; ?>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>

<div id="rejectModal" class="modal">
  <div class="modal-content">
    <div class="modal-title">Reject Coupon</div>
    <form method="post">
      <input type="hidden" id="couponId" name="coupon_id" value="">
      <input type="hidden" name="status" value="rejected">
      <div class="form-group">
        <label>REASON (optional)</label>
        <textarea name="rejection_reason" placeholder="Why are you rejecting this coupon?" rows="4"></textarea>
      </div>
      <div class="modal-actions">
        <button type="button" class="cancel" onclick="closeRejectModal()">Cancel</button>
        <button type="submit" class="confirm">Reject</button>
      </div>
    </form>
  </div>
</div>

<script>
function switchTab(tab, btn) {
  document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
  document.getElementById(tab).classList.add('active');
  btn.classList.add('active');
}
function approveCoupon(id) {
  if (confirm('Approve this coupon?')) {
    const form = document.createElement('form');
    form.method = 'post';
    form.innerHTML = '<input type="hidden" name="status" value="approved"><input type="hidden" name="coupon_id" value="' + id + '">';
    document.body.appendChild(form);
    form.submit();
  }
}
function openRejectModal(id) {
  document.getElementById('couponId').value = id;
  document.getElementById('rejectModal').classList.add('active');
}
function closeRejectModal() {
  document.getElementById('rejectModal').classList.remove('active');
}
window.addEventListener('click', function(e) {
  if (e.target === document.getElementById('rejectModal')) closeRejectModal();
});
</script>

</body>
</html>
