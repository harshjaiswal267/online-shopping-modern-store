<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<?php include "navbar.php"; ?>

<h2 class="section-title">Contact Us</h2>

<div class="contact-box">
    <form>
        <label>Your Name</label>
        <input type="text" placeholder="Enter your name">

        <label>Email</label>
        <input type="email" placeholder="Enter your email">

        <label>Message</label>
        <textarea rows="5" placeholder="Write your message..."></textarea>

        <button class="submit-btn">Send Message</button>
    </form>
</div>

</body>
</html>
