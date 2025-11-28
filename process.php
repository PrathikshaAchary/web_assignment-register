<?php
function get_value($key) {
    return isset($_POST[$key]) ? htmlspecialchars($_POST[$key]) : '';
}

$fullName = get_value('fullName');
$email    = get_value('email');
$phone    = get_value('phone');
$dob      = get_value('dob');
$gender   = get_value('gender');
$course   = get_value('course');
$address  = get_value('address');
$city     = get_value('city');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-page">
<header>
    <div class="container">
        <h1 class="logo">Application Submitted</h1>
    </div>
</header>

<main class="container">
    <section class="card result-card">

        <?php if ($fullName && $email && $phone && $course): ?>

            <h2>Thank you, <?php echo $fullName; ?>!</h2>

            <p class="subtitle">Your application has been received successfully.</p>

            <!-- Centered, bigger table -->
            <div class="result-table-wrapper">
                <table class="result-table">
                    <tr>
                        <th>Full Name</th>
                        <td><?php echo $fullName; ?></td>
                    </tr>
                    <tr>
                        <th>Email Address</th>
                        <td><?php echo $email; ?></td>
                    </tr>
                    <tr>
                        <th>Phone Number</th>
                        <td><?php echo $phone; ?></td>
                    </tr>
                    <tr>
                        <th>Date of Birth</th>
                        <td><?php echo $dob ?: 'Not provided'; ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?php echo $gender ?: 'Not specified'; ?></td>
                    </tr>
                    <tr>
                        <th>Course Applied</th>
                        <td><?php echo $course; ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td><?php echo $address ? nl2br($address) : 'Not provided'; ?></td>
                    </tr>
                    <tr>
                        <th>City / Town</th>
                        <td><?php echo $city ?: 'Not provided'; ?></td>
                    </tr>
                </table>
            </div>

            <!-- Back + Save buttons -->
            <div class="back-btn-wrapper">
                <a href="index.html" class="btn secondary back-btn">Back to Application Form</a>
            </div>

            <div class="save-btn-wrapper">
                <button onclick="window.print()" class="btn primary save-btn">Save</button>
            </div>

        <?php else: ?>

            <h2>Incomplete Submission</h2>
            <p class="subtitle">Please go back and fill all required fields.</p>

        <?php endif; ?>

    </section>
</main>

<footer class="footer-colored">
    <p>Thank you for registration 🎉✨</p>
</footer>

</body>
</html>
