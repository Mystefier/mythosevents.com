<?php
// Shared helpers for the coupon system. Included by every page in this folder.
// Kept in one place because the fraud-prevention logic (who can confirm a
// redemption, how codes/tokens are generated) must behave identically
// everywhere it's checked — duplicating it per-page risks the two copies
// drifting apart.

function coupon_generate_token() {
    return bin2hex(random_bytes(24)); // 48 hex chars — not guessable, never the raw coupon/affiliate IDs
}

// Returns a fresh 6-digit code guaranteed not to collide with any other
// currently-valid (unexpired, unused) code in the whole table, so confirm.php
// can look a code up without ambiguity about which distribution it belongs to.
function coupon_generate_unique_code($conn) {
    do {
        $code = (string) random_int(100000, 999999);
        $check = mysqli_prepare($conn, "SELECT id FROM coupon_distributions WHERE current_code = ? AND current_code_expires_at > NOW() AND current_code_used_at IS NULL");
        mysqli_stmt_bind_param($check, "s", $code);
        mysqli_stmt_execute($check);
        $exists = mysqli_stmt_get_result($check)->fetch_assoc();
        mysqli_stmt_close($check);
    } while ($exists);
    return $code;
}

// True if $personId may confirm redemptions for coupons created by $creatorId —
// either they ARE the creator, or they're on that creator's active staff list.
function coupon_can_confirm_for($conn, $personId, $creatorId) {
    if ($personId === $creatorId) {
        return true;
    }
    $stmt = mysqli_prepare($conn, "SELECT id FROM coupon_staff WHERE account_id = ? AND staff_person_id = ? AND status = 'active'");
    mysqli_stmt_bind_param($stmt, "ii", $creatorId, $personId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_stmt_get_result($stmt)->fetch_assoc();
    mysqli_stmt_close($stmt);
    return (bool) $row;
}

function coupon_redemption_count($conn, $couponId) {
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS c FROM coupon_redemptions r JOIN coupon_distributions d ON d.id = r.distribution_id WHERE d.coupon_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $couponId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_stmt_get_result($stmt)->fetch_assoc();
    mysqli_stmt_close($stmt);
    return (int) $row['c'];
}
?>
