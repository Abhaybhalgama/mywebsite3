<?php
session_start();          // ✅ must be first
ob_start();
include 'config.php';     // ✅ ADD - provides $conn
include 'config_input.php';
?>
<br><br>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    min-height: 100vh;
  }

  .page-wrapper { max-width: 780px; margin: 0 auto; }

  .form-card {
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    border-radius: 16px;
    box-shadow: 0 6px 24px rgba(0,0,0,0.09);
    overflow: hidden;
  }

  .form-card-header {
    background: linear-gradient(90deg, #5ea256, #22c55e);
    padding: 18px 28px;
    color: white;
    font-weight: 700;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .form-card-body { padding: 30px 28px; }
    .avatar-upload {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 2px;
      padding-bottom: 24px;
      border-bottom: 2px solid #f0f7f0;
    }

    .avatar-circle {
      width: 80px;
      height: 50px;
      border-radius: 50%;
      background: linear-gradient(135deg, #5ea256, #22c55e);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      font-weight: 700;
      color: white;
      flex-shrink: 0;
      box-shadow: 0 4px 14px rgba(94,162,86,0.4);
      overflow: hidden;
    }

    .avatar-circle img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .avatar-info h2 {
      font-size: 1.2rem;
      font-weight: 700;
      color: #1a3320;
      margin-bottom: 4px;
    }

    .avatar-info .volunteer-badge {
      display: inline-block;
      background: #e8f5e9;
      color: #3d7a35;
      border: 1.5px solid #a7d7a0;
      border-radius: 20px;
      padding: 3px 12px;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.3px;
    }

  .volunteer-badge {
    display: inline-block;
    background: #e8f5e9;
    color: #3d7a35;
    border: 1.5px solid #a7d7a0;
    border-radius: 20px;
    padding: 3px 12px;
    font-size: 0.75rem;
    font-weight: 600;
  }

  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
  }

  .form-group { display: flex; flex-direction: column; gap: 6px; }
  .form-group.full { grid-column: 1 / -1; }

  label {
    font-size: 0.81rem;
    font-weight: 600;
    color: #1d1e1d;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }

  .view-field {
    width: 100%;
    padding: 11px 14px;
    border: 1.8px solid #d4e8d4;
    border-radius: 9px;
    font-size: 0.92rem;
    color: #1a3320;
    background:white;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 42px;
    display: flex;
    align-items: center;
  }

  .section-divider {
    grid-column: 1 / -1;
    font-size: 0.78rem;
    font-weight: 700;
    color: #5ea256;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    padding: 6px 0 2px;
    border-bottom: 1.5px solid #e0f0e0;
  }

  .form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 26px;
    padding-top: 22px;
    border-top: 2px solid #f0f7f0;
  }

  .btn-save {
    padding: 11px 32px;
    background: #5ea256;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 0.93rem;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    text-decoration: none;
    display: inline-block;
  }

  .btn-save:hover { background: #22c55e; }

  .btn-cancel {
    padding: 11px 26px;
    background: transparent;
    color: #5ea256;
    border: 2px solid #5ea256;
    border-radius: 9px;
    font-size: 0.93rem;
    font-weight: 600;
    cursor: pointer;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transition: 0.2s;
    text-decoration: none;
    margin-right: 420px;
  }

  .btn-cancel:hover { background: #5ea256; color: white; }

  @media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-group.full { grid-column: auto; }
    .section-divider { grid-column: auto; }
    .form-actions { flex-direction: column-reverse; }
    .btn-save, .btn-cancel { width: 100%; text-align: center; }
    .avatar-upload { flex-direction: column; text-align: center; }
  }
</style>

<div class="page-wrapper">
  <div class="form-card">

    <div class="form-card-header">
      Volunteer – Personal Information
    </div>

    <div class="form-card-body">


      <!-- Avatar -->
      <div class="avatar-upload">
          <div class="avatar-circle">
          <img src="<?= ($volunteer['avatar']) ?>" alt="Profile Photo">
          </div>
        <div class="avatar-info">
          <h2><?= htmlspecialchars($volunteer['first_name'] . ' ' . $volunteer['last_name']) ?></h2>
          <span class="volunteer-badge">Volunteer</span>
        </div>
      </div>

      <div class="form-grid">

        <div class="section-divider">Basic Details</div>

        <div class="form-group">
          <label>First Name</label>
          <div class="view-field"><?= ($volunteer['first_name']) ?></div>
        </div>

        <div class="form-group">
          <label>Last Name</label>
          <div class="view-field"><?= ($volunteer['last_name']) ?></div>
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <div class="view-field"><?= ($volunteer['email']) ?></div>
        </div>

        <div class="form-group">
          <label>Phone Number</label>
          <div class="view-field"><?= ($volunteer['phone']) ?></div>
        </div>

        <div class="form-group">
          <label>Date of Birth</label>
          <div class="view-field"><?= ($volunteer['dob']) ?></div>
        </div>

        <div class="form-group">
          <label>Gender</label>
          <div class="view-field"><?= ($volunteer['gender']) ?></div>
        </div>

        <div class="section-divider">Address</div>

        <div class="form-group full">
          <label>Street Address</label>
          <div class="view-field"><?= ($volunteer['address']) ?></div>
        </div>

        <div class="form-group">
          <label>City</label>
          <div class="view-field"><?= ($volunteer['city']) ?></div>
        </div>

        <div class="form-group">
          <label>State</label>
          <div class="view-field"><?= ($volunteer['state']) ?></div>
        </div>

        <div class="form-group">
          <label>Country</label>
          <div class="view-field"><?= ($volunteer['country']) ?></div>
        </div>

      </div>

      <div class="form-actions">
        <a href="dashboard.php" class="btn-cancel"> Back</a>
        <a href="edit.php" class="btn-save">Edit Profile</a>
      </div>

    </div>
  </div>
</div>
<br><br>

<?php
$content = ob_get_clean();
include 'layout.php';
?>