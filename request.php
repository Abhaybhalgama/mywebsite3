<?php
session_start();              // ✅ must be first
ob_start();
include 'config.php';         // ✅ Database connection
include 'config_input.php';   // ✅ Session check & $id1

$volunteer_id = $id1;

// ── Handle accept action — change new to pending ──
if (isset($_GET['accept']) && is_numeric($_GET['accept'])) {
    $request_id = (int)$_GET['accept'];
    $update = mysqli_query($conn, "UPDATE volunteer_requests SET status = 'pending' WHERE id = $request_id AND volunteer_id = $volunteer_id");
    if ($update) {
        setcookie('success', 'Opportunity accepted successfully! It has been moved to your history.', time() + 5, '/');
    } else {
        setcookie('error', 'Failed to accept opportunity. Please try again.', time() + 5, '/');
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ── Fetch only NEW requests for this volunteer ──
$result = mysqli_query($conn, "SELECT * FROM volunteer_requests WHERE volunteer_id = $volunteer_id AND status = 'new'");
?>

<link rel="stylesheet" href="../style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<br><br>
<main class="dashboard-container" style="color:#2d5016;">
    <div class="welcome-section">
        <h2 align='center'>Volunteer Opportunities</h2>
    </div>

    <!-- ── Alerts ── -->
    <?php if (isset($_COOKIE['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> <?= $_COOKIE['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php setcookie('success', '', time() - 1, '/'); ?>
    <?php endif; ?>

    <?php if (isset($_COOKIE['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> <?= $_COOKIE['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php setcookie('error', '', time() - 1, '/'); ?>
    <?php endif; ?>

    <div class="stats-grid">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="stat-card">
                    <h3 class="stat-title"><?= htmlspecialchars($row['opportunity_name']) ?></h3>

                    <?php if (!empty($row['organization'])): ?>
                        <p class="stat-description"><strong>Organization:</strong> <?= htmlspecialchars($row['organization']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($row['event_date'])): ?>
                        <p class="stat-description"><strong>Date:</strong> <?= htmlspecialchars($row['event_date']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($row['duration'])): ?>
                        <p class="stat-description"><strong>Duration:</strong> <?= htmlspecialchars($row['duration']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($row['location'])): ?>
                        <p class="stat-description"><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($row['description'])): ?>
                        <p class="stat-description" style="margin-top: 1rem;"><?= htmlspecialchars($row['description']) ?></p>
                    <?php endif; ?>

                    <a href="?accept=<?= $row['id'] ?>"
                       class="btn btn-primary"
                       style="display:inline-block; margin-top:14px; text-decoration:none; color:white; padding:8px 18px; border-radius:8px;">
                        Accept Opportunity
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:#888; grid-column: 1/-1;">No new opportunities found.</p>
        <?php endif; ?>
    </div>

    <div style="text-align: center; margin-top: 2rem;">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</main>
<br>

<script>
// Auto-hide alerts after 4 seconds
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(function() { alert.style.display = 'none'; }, 500);
    });
}, 4000);
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>

<style>
    h2 {
        font-family: sans-serif;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
        padding: 10px;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .stat-card h3 {
        color: #479812;
        margin-bottom: 10px;
        font-size: 1.3em;
    }

    .stat-card p {
        color: #666;
        line-height: 1.6;
    }

    .btn {
        background-color: #5ea256;
        margin-top: 14px;
    }
</style>