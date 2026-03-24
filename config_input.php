<?php
// ── Session check ─────────────────────────────────────────────────────────────
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'volunteer') {  // ✅ was 'donor'
    header("Location: ../login.php");
    exit();
}

$id1 = (int)$_SESSION['id'];
$id2 = $id1;

// ── Volunteer info ────────────────────────────────────────────────────────────
$vol_result = mysqli_query($conn, "SELECT first_name, last_name, email, phone, dob, gender, address, city, state, country, avatar, password FROM volunteers WHERE id = $id1 LIMIT 1");
$volunteer  = mysqli_fetch_assoc($vol_result);
$donor_name = $volunteer['first_name'] . ' ' . $volunteer['last_name'];

// ── Total hours volunteered ───────────────────────────────────────────────────
$total_result = mysqli_query($conn, "SELECT SUM(duration) AS total FROM volunteer_requests WHERE volunteer_id = $id2 AND status = 'completed'");
$total_row_h  = mysqli_fetch_assoc($total_result);
$total_hour   = $total_row_h['total'] ? number_format($total_row_h['total'], 0) : '0';

// ── Total completed tasks ─────────────────────────────────────────────────────
$count_result = mysqli_query($conn, "SELECT COUNT(id) AS total_count FROM volunteer_requests WHERE volunteer_id = $id2 AND status = 'completed'");
$count_row    = mysqli_fetch_assoc($count_result);
$total_count  = $count_row['total_count'] ?? 0;

// ── Total pending requests ────────────────────────────────────────────────────
$pending_result = mysqli_query($conn, "SELECT COUNT(id) AS total_pending FROM volunteer_requests WHERE volunteer_id = $id2 AND status = 'new'");
$pending_row    = mysqli_fetch_assoc($pending_result);
$total_row      = $pending_row['total_pending'] ?? 0;

$availability_result = mysqli_query($conn, "
    SELECT volunteer_name, email, phone, available_date, time_slot, interests, additional_info, created_at
    FROM   volunteer_availability
    WHERE  volunteer_id = $id2
    ORDER  BY id DESC
");
$avail_result = mysqli_fetch_assoc($availability_result);
$avail_row    = $avail_result['available_date'] ?? '';

// ── Recent requests (last 4) ──────────────────────────────────────────────────
$recent_result = mysqli_query($conn, "
    SELECT opportunity_name, event_date
    FROM   volunteer_requests
    WHERE  volunteer_id = $id2 
    AND status IN ('pending', 'completed')
    ORDER  BY id DESC
");

// ── Full history ──────────────────────────────────────────────────────────────
$history_result = mysqli_query($conn, "
    SELECT * FROM volunteer_requests 
    WHERE volunteer_id = $id2 
    AND status IN ('pending', 'completed')
    ORDER BY id DESC
");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['volunteerName'])) {
    $volunteer_name  = $_POST['volunteerName'];
    $email           = $_POST['email'];
    $phone           = $_POST['phone'];
    $available_date  = $_POST['availableDate'];
    $time_slot       = $_POST['timeSlot'];
    $interests       = $_POST['interests'];
    $additional_info = !empty($_POST['additionalInfo']) ? $_POST['additionalInfo'] : '';

    $sql = "INSERT INTO volunteer_availability 
                (volunteer_id, volunteer_name, email, phone, available_date, time_slot, interests, additional_info, created_at)
            VALUES 
                ($id1, '$volunteer_name', '$email', '$phone', '$available_date', '$time_slot', '$interests', '$additional_info', NOW())";

    if (mysqli_query($conn, $sql)) {
        setcookie('success', 'Availability submitted successfully! Thank you. 🎉', time() + 5, '/');
        echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    } else {
        setcookie('error', 'Failed to submit availability: ' . mysqli_error($conn), time() + 5, '/');
        echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
}
?>