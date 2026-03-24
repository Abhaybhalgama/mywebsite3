<?php
session_start();          // ✅ must be first
ob_start();
include 'config.php';
include 'config_input.php';
?>
 <style>
        history {
            width: 90px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            color: #2d5016;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
      .recent-activity h3 {
            color: #2d5016;
            margin-bottom: 50px;
            margin-top: 50px;
            font-size: 35px;
            text-align: center;
        }

        .activity-item {
            padding: 15px;
            border-left: 4px solid #5ea256;
            background: #f8f9fa;
            margin-bottom: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
            margin-top: 30px;
           padding-left: 20px;
        }

        .activity-item:last-child {
            margin-bottom: 0;
        }

        .activity-date {
            color: #999;
            font-size: 0.85em;
            margin-bottom: 5px;
        }

        .activity-text {
            color: #333;
            font-weight: 500;
        }


 </style>
<div class="history">
    <div class="recent-activity">
        <h3>Volunteer History</h3>

        <?php if (mysqli_num_rows($history_result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($history_result)): ?>
                <div class="activity-item">
                    <div class="activity-date">
                        <?= date('F d, Y', strtotime($row['event_date'])) ?>
                    </div>
                    <div class="activity-text">
                        <strong><?= htmlspecialchars($row['opportunity_name']) ?></strong>
                        <?php if (!empty($row['organization'])): ?>
                            From: <?= htmlspecialchars($row['organization']) ?>
                        <?php endif; ?><br>
                        <?php if (!empty($row['location'])): ?>
                            Location: <?= htmlspecialchars($row['location']) ?><br>
                        <?php endif; ?>
                        <span style="color: #5ea256; font-weight: 600;">Status: <?= ucfirst(htmlspecialchars($row['status'])) ?></span>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-data">No Activity yet. <a href="request.php" style="color:#5ea256;font-weight:700;">Browse volunteer opportunities →</a></div>
        <?php endif; ?>

    </div>
</div>
</div><br><br>
<?php
$content = ob_get_clean();
include 'layout.php';
?>
