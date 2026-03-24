<?php
session_start();          
ob_start();
include 'config.php';
include 'config_input.php';  
?>

<style>
/* Container styling consistent with donor/volunteer form */
.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 24px;
    box-shadow: var(--card-shadow);
    color: #145214;
    font-family: 'Manrope', sans-serif;

}

h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 2rem;
    color: #0d8406;
}

h3 {
    color: #145214;
    margin-top: 25px;
    margin-bottom: 15px;
    font-weight: 600;
    border-bottom: 2px solid #145214;
    padding-bottom: 5px;
    font-size: 1.2rem;
}

p {
    line-height: 1.6;
    margin-bottom: 15px;
    font-size: 1rem;
}

ul {
    list-style-type: disc;
    margin-left: 20px;
    margin-bottom: 20px;
}

a.btn {
    display: inline-block;
    background: #28a745;
    color: white;
    padding: 12px 30px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease;
    margin-top: 25px;
    margin-left: 260px;
}

a.btn:hover {
    background: #218838;
}
</style>

<div class="container" style="border: #0d8406 solid; background-color: white">
    <h2>Volunteer Help & Support</h2>

    <h3>Getting Started</h3>
    <p>Welcome to the volunteer dashboard! Here are some tips to help you navigate and make the most of your volunteering experience.</p>
    <ul>
        <li>Use the <strong>Set Your Availability</strong> page to let us know when you’re free to help.</li>
        <li>Check your <strong>Pending Requests</strong> regularly to find new volunteer opportunities.</li>
        <li>Keep track of your hours and completed tasks in the dashboard overview.</li>
    </ul>

    <h3>Submitting Your Availability</h3>
    <p>To submit your availability:</p>
    <ul>
        <li>Go to the "Set Your Availability" form.</li>
        <li>Fill in all required fields marked with a red asterisk.</li>
        <li>Select dates that are today or in the future (past dates are not accepted).</li>
        <li>Choose your preferred time slot and area of interest.</li>
        <li>Click the <em>Submit Availability</em> button to send your information.</li>
    </ul>

    <h3>Common Questions</h3>
    <p><strong>Q:</strong> How do I change my contact details?<br>
       <strong>A:</strong> Currently, please contact support via email to update your contact info.</p>

    <p><strong>Q:</strong> What happens after I submit availability?<br>
       <strong>A:</strong> Our team will review your submission and contact you with available volunteer opportunities matching your preferences.</p>

    <p><strong>Q:</strong> Can I volunteer for multiple areas?<br>
       <strong>A:</strong> Yes! Feel free to update your interests anytime via the profile or availability page.</p>

    <h3>Need More Help?</h3>
    <p>If you have any questions or issues, please contact our volunteer support team at:</p>
    <p><strong>Email:</strong> support@volunteerhelp.org<br>
       <strong>Phone:</strong> (123) 456-7890</p>

    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>
