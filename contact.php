<?php
ob_start();
?>

<br><br>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    min-height: 100vh;
    padding: 40px 24px;
  }

  .page-wrapper { max-width: 780px; margin: 0 auto; }

  .form-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 6px 24px rgba(0,0,0,0.09);
    overflow: hidden;
    margin-bottom: 24px;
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

  .alert {
    padding: 12px 16px;
    border-radius: 9px;
    font-size: 0.88rem;
    font-weight: 600;
    margin-bottom: 20px;
  }

  .alert-success { background: #e8f5e9; color: #2e7d32; border: 1.5px solid #a5d6a7; }
  .alert-error   { background: #fdecea; color: #c62828; border: 1.5px solid #ef9a9a; }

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
    color: #4a6b4c;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }

  input[type="text"],
  input[type="email"],
  textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1.8px solid #d4e8d4;
    border-radius: 9px;
    font-size: 0.92rem;
    color: #1a3320;
    background: #f8fdf8;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
  }

  input:focus, textarea:focus {
    border-color: #5ea256;
    background: white;
    box-shadow: 0 0 0 3px rgba(94,162,86,0.15);
  }

  textarea { resize: vertical; min-height: 110px; }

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

  /* ── Contact info items ── */
  .info-list { display: flex; flex-direction: column; gap: 16px; }

  .info-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 14px;
    background: #f8fdf8;
    border: 1.8px solid #d4e8d4;
    border-radius: 9px;
  }

  .info-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #5ea256, #22c55e);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1rem;
    flex-shrink: 0;
  }

  .info-content h4 {
    font-size: 0.85rem;
    font-weight: 700;
    color: #1a3320;
    margin-bottom: 3px;
  }

  .info-content p {
    font-size: 0.83rem;
    color: #7a927c;
    line-height: 1.5;
  }

  /* ── FAQ ── */
  .faq-item {
    border: 1.8px solid #d4e8d4;
    border-radius: 9px;
    margin-bottom: 10px;
    overflow: hidden;
  }

  .faq-question {
    padding: 12px 14px;
    font-size: 0.88rem;
    font-weight: 600;
    color: #1a3320;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fdf8;
  }

  .faq-question span { color: #5ea256; font-size: 1rem; }

  .faq-answer {
    display: none;
    padding: 10px 14px;
    font-size: 0.83rem;
    color: #7a927c;
    line-height: 1.6;
    border-top: 1.5px solid #e0f0e0;
    background: white;
  }

  .faq-answer.open { display: block; }

  /* ── Buttons ── */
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
  }

  .btn-cancel:hover { background: #5ea256; color: white; }

  @media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-group.full { grid-column: auto; }
    .section-divider { grid-column: auto; }
    .form-actions { flex-direction: column-reverse; }
    .btn-save, .btn-cancel { width: 100%; text-align: center; }
  }
</style>

<div class="page-wrapper">

  <!-- Contact Form -->
  <div class="form-card">
    <div class="form-card-header">&#9993; Contact &amp; Support</div>
    <div class="form-card-body">


      <form action="contact.php" method="POST">
        <div class="form-grid">

          <div class="section-divider">Your Details</div>

          <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name"
                   value="<?= htmlspecialchars($user_name) ?>" required>
          </div>

          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="your@email.com"
                   value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" required>
          </div>

          <div class="section-divider">Message</div>

          <div class="form-group full">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="What is this about?" required>
          </div>

          <div class="form-group full">
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Describe your issue or question..." required></textarea>
          </div>

        </div>

        <div class="form-actions">
          <a href="javascript:history.back()" class="btn-cancel">Cancel</a>
          <button type="submit" class="btn-save">&#9993; Send Message</button>
        </div>
      </form>

    </div>
  </div>

  <!-- Contact Info -->
  <div class="form-card">
    <div class="form-card-header">&#128222; Contact Information</div>
    <div class="form-card-body">
      <div class="info-list">
        <div class="info-item">
          <div class="info-icon">&#128205;</div>
          <div class="info-content">
            <h4>Office Address</h4>
            <p>RK University, School of Engineering<br>Rajkot - 360020, Gujarat</p>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon">&#128222;</div>
          <div class="info-content">
            <h4>Phone Support</h4>
            <p>+91 98765 43210<br>Mon–Fri, 9:00 AM – 6:00 PM</p>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon">&#9993;</div>
          <div class="info-content">
            <h4>Email Support</h4>
            <p>support@sevasetu.org<br>volunteer@sevasetu.org</p>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon">&#128336;</div>
          <div class="info-content">
            <h4>Response Time</h4>
            <p>Within 24–48 hours</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- FAQ -->
  <div class="form-card">
    <div class="form-card-header">&#10067; Frequently Asked Questions</div>
    <div class="form-card-body">

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">
          How do I log my volunteer hours?
          <span>+</span>
        </div>
        <div class="faq-answer">Go to "My Activities" and click "Log Hours", or use the Quick Actions on your dashboard.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">
          How long does approval take?
          <span>+</span>
        </div>
        <div class="faq-answer">Hours are typically approved within 24–48 hours. You will receive a notification once approved.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">
          Can I edit my logged hours?
          <span>+</span>
        </div>
        <div class="faq-answer">You can edit or delete pending hours. Once approved, please contact support for any changes.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">
          How do I register for events?
          <span>+</span>
        </div>
        <div class="faq-answer">Visit the "Events" page, browse available opportunities, and click "Register" on any event.</div>
      </div>

    </div>
  </div>

</div>
<br><br>

<script>
  function toggleFAQ(el) {
    var answer = el.nextElementSibling;
    var span   = el.querySelector('span');
    answer.classList.toggle('open');
    span.textContent = answer.classList.contains('open') ? '−' : '+';
  }
</script>



<br><br>
  <style>
    /* * { box-sizing: border-box; margin: 0; padding: 0; } */


    .page-wrapper {
      max-width: 780px;
      margin: 0 auto;
    }

    /* ── Card ── */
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

    .form-card-body {
      padding: 30px 28px;
    }

    /* ── Avatar ── */
    .avatar-upload {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 26px;
      padding-bottom: 24px;
      border-bottom: 2px solid #f0f7f0;
    }

    .avatar-circle {
      width: 80px;
      height: 80px;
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
    }

    .avatar-upload-info p {
      font-size: 0.84rem;
      color: #7a927c;
      margin-bottom: 8px;
    }

    .upload-btn {
      display: inline-block;
      padding: 7px 18px;
      background: #e8f5e9;
      color: #3d7a35;
      border: 1.8px solid #a7d7a0;
      border-radius: 8px;
      font-size: 0.83rem;
      font-weight: 600;
      cursor: pointer;
      transition: 0.2s;
    }

    .upload-btn:hover {
      background: #5ea256;
      color: white;
      border-color: #5ea256;
    }

    /* ── Grid ── */
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-group.full {
      grid-column: 1 / -1;
    }

    /* ── Labels ── */
    label {
      font-size: 0.81rem;
      font-weight: 600;
      color: #212421;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }

    /* ── Inputs ── */
    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="date"],
    input[type="url"],
    select,
    textarea {
      width: 100%;
      padding: 11px 14px;
      border: 1.8px solid #d4e8d4;
      border-radius: 9px;
      font-size: 0.92rem;
      color: #1a3320;
      background:white;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
      outline: none;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: #5ea256;
      background: white;
      box-shadow: 0 0 0 3px rgba(94,162,86,0.15);
    }

    textarea {
      resize: vertical;
      min-height: 88px;
    }

    select {
      cursor: pointer;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%235ea256' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 38px;
    }

    /* ── Divider label ── */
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

    /* ── Buttons ── */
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
    }

    .btn-cancel:hover { background: #5ea256; color: white; }

    /* ── Responsive ── */
    @media (max-width: 600px) {
      .form-grid { grid-template-columns: 1fr; }
      .form-group.full { grid-column: auto; }
      .section-divider { grid-column: auto; }
      .form-actions { flex-direction: column-reverse; }
      .btn-save, .btn-cancel { width: 100%; text-align: center; }
      .avatar-upload { flex-direction: column; text-align: center; }
    }
.is-invalid {
  border-color: #e53935 ;
}

.is-valid {
  border-color: #5ea256;
}

.small.text-danger {
  font-size: 0.78rem;
  font-weight: 600;
  color: #c62828;
  margin-top: 4px;
  display: block;
}
  </style>
  <script src="validation.js">

  </script>

