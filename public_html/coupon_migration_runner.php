<?php
// Deploy, visit once (with ?key=run), then DELETE this file.
if (!isset($_GET['key']) || $_GET['key'] !== 'run-coupons-migration-2026') {
    http_response_code(403);
    die('Forbidden');
}

$dbname = "db9dh4gg0yfw3q";
include('join/logintodatabase.php');

$statements = [
    "CREATE TABLE IF NOT EXISTS `coupons` (
      `id`                INT AUTO_INCREMENT PRIMARY KEY,
      `creator_id`        INT NOT NULL,
      `offer_title`       VARCHAR(255) NOT NULL,
      `extra_text`        TEXT DEFAULT NULL,
      `incentive_amount`  DECIMAL(8,2) NOT NULL,
      `expires_at`        DATE NOT NULL,
      `max_redemptions`   INT DEFAULT NULL,
      `status`            ENUM('pending_approval','approved','rejected','paused') NOT NULL DEFAULT 'pending_approval',
      `rejection_reason`  TEXT DEFAULT NULL,
      `created_at`        DATETIME DEFAULT CURRENT_TIMESTAMP,
      `updated_at`        DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      KEY `idx_creator` (`creator_id`),
      KEY `idx_status` (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS `coupon_staff` (
      `id`               INT AUTO_INCREMENT PRIMARY KEY,
      `account_id`       INT NOT NULL,
      `staff_person_id`  INT NOT NULL,
      `status`           ENUM('active','revoked') NOT NULL DEFAULT 'active',
      `created_at`       DATETIME DEFAULT CURRENT_TIMESTAMP,
      UNIQUE KEY `uq_account_staff` (`account_id`, `staff_person_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS `coupon_distributions` (
      `id`                      INT AUTO_INCREMENT PRIMARY KEY,
      `coupon_id`               INT NOT NULL,
      `affiliate_id`            INT NOT NULL,
      `redemption_token`        VARCHAR(48) NOT NULL UNIQUE,
      `current_code`            VARCHAR(8) DEFAULT NULL,
      `current_code_expires_at` DATETIME DEFAULT NULL,
      `current_code_used_at`    DATETIME DEFAULT NULL,
      `status`                  ENUM('active','revoked') NOT NULL DEFAULT 'active',
      `created_at`              DATETIME DEFAULT CURRENT_TIMESTAMP,
      UNIQUE KEY `uq_coupon_affiliate` (`coupon_id`, `affiliate_id`),
      KEY `idx_token` (`redemption_token`),
      KEY `idx_current_code` (`current_code`, `current_code_expires_at`, `current_code_used_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS `coupon_redemptions` (
      `id`                      INT AUTO_INCREMENT PRIMARY KEY,
      `distribution_id`         INT NOT NULL,
      `confirmed_by_person_id`  INT NOT NULL,
      `payout_amount`           DECIMAL(8,2) NOT NULL,
      `payout_status`           ENUM('pending','paid') NOT NULL DEFAULT 'pending',
      `redeemed_at`             DATETIME DEFAULT CURRENT_TIMESTAMP,
      KEY `idx_distribution` (`distribution_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
];

$results = [];
foreach ($statements as $statement) {
    if (mysqli_query($conn, $statement)) {
        $results[] = ['ok', htmlspecialchars(substr($statement, 0, 80)) . '…'];
    } else {
        $results[] = ['err', htmlspecialchars(mysqli_error($conn)) . ' — ' . htmlspecialchars(substr($statement, 0, 80)) . '…'];
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Migration</title>
<style>body{font-family:monospace;padding:24px;}li{margin:4px 0;}.ok{color:green;}.err{color:red;}</style>
</head><body>
<h2>Coupons Migration</h2>
<ul>
<?php foreach ($results as [$status, $msg]): ?>
  <li class="<?php echo $status; ?>"><?php echo $status === 'ok' ? '✓' : '✗'; ?> <?php echo $msg; ?></li>
<?php endforeach; ?>
</ul>
<p><strong>Done. Delete this file now.</strong></p>
</body></html>
