<?php
session_start();          // ✅ must be first
ob_start();
include 'config.php';     // ✅ ADD
include 'config_input.php';
?>
<style>

/* Form Styles */
.form-container {
    background: var(--white);
    padding: 3rem;
    border-radius: 24px;
    box-shadow: var(--card-shadow);
    max-width: 800px;
    margin:  auto;
    border:solid #0d8406;
}

.form-group {
    margin-bottom: 2rem;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.75rem;
    font-size: 1rem;
    border: #0d8406;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 1rem;
    border: 2px solid var(--soft-gray);
    border-radius: 12px;
    font-family: 'Manrope', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: var(--white);
    background-color: #fff;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--secondary-green);
    box-shadow: 0 0 0 4px rgba(32, 176, 85, 0.556);

}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}
button[type="submit"] {
  width: 50%;
  background-color: #28a745;    /* Bootstrap-like green */
  color: white;
  padding: 12px 20px;
  font-size: 1.1rem;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  font-weight: 600;
}

button[type="submit"]:hover {
  background-color: #218838;  /* Darker green on hover */
}

</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="validation.js"></script>

<br>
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


<main class="dashboard-container" style="color: #2d5016;">
        <div class="welcome-section">
            <h2 align='center' >Set Your Availability</h2>
            <p  align='center' >Let us know when you're free to volunteer</p>
        </div>

<div class="form-container">

<form id="availabilityForm" method="post">

    <div class="form-group mb-3">
        <label>Your Name</label>
        <input type="text" class="form-control"
               name="volunteerName"
               value="<?=($volunteer['first_name'] . ' ' . $volunteer['last_name']) ?>"
               data-validation="required,min"
               data-min="2" readonly>
        <div id="volunteerName_error" class="text-danger small"></div>
    </div>

    <div class="form-group mb-3">
        <label>Email Address</label>
        <input type="text" class="form-control"
               name="email"
               value="<?=($volunteer['email']) ?>"
               data-validation="required,email" readonly>
        <div id="email_error" class="text-danger small"></div>
    </div>

    <div class="form-group mb-3">
        <label>Phone Number</label>
        <input type="text" class="form-control"
               name="phone"
               value="<?=($volunteer['phone']) ?>"
               data-validation="required,min,number"
               data-min="10" readonly>
        <div id="phone_error" class="text-danger small"></div>
    </div>

    <div class="form-group mb-3">
        <label>Available Date</label>
        <input type="date" class="form-control"
               name="availableDate"
               data-validation="required,date">
        <div id="availableDate_error" class="text-danger small"></div>
    </div>

    <div class="form-group mb-3">
        <label>Preferred Time Slot</label>
        <select class="form-control"
                name="timeSlot"
                data-validation="required,select">
            <option value="">Select a time slot</option>
            <option value="morning">Morning</option>
            <option value="afternoon">Afternoon</option>
            <option value="evening">Evening</option>
            <option value="fullday">Full Day</option>
        </select>
        <div id="timeSlot_error" class="text-danger small"></div>
    </div>

    <div class="form-group mb-3">
        <label>Areas of Interest</label>
        <select class="form-control"
                name="interests"
                data-validation="required,select">
            <option value="">Select your interest</option>
            <option value="education">Education</option>
            <option value="environment">Environment</option>
            <option value="healthcare">Healthcare</option>
            <option value="elderly">Senior Care</option>
            <option value="animals">Animal Welfare</option>
            <option value="food">Food Distribution</option>
            <option value="other">Other</option>
        </select>
        <div id="interests_error" class="text-danger small"></div>
    </div>

    <div class="form-group mb-3">
        <label>Additional Information</label>
        <textarea class="form-control"
                  name="additionalInfo"
                  placeholder="Optional..."
                  data-validation="max"
                  data-max="500"></textarea>
        <div id="additionalInfo_error" class="text-danger small"></div>
    </div>

    <button type="submit"  id="btn" style="margin-left: 150px;">
        Submit Availability
    </button>

</form>
</div>

<br>
<?php
$content = ob_get_clean();
include 'layout.php';
?>
