
<?php

// Make sure the page is accessed through form submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit();
}

// 1. Receive form information
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

// 2. Validate the submitted information
if ($name === "" || $email === "" || $subject === "" || $message === "") {

    $error = "Please fill in all fields.";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $error = "Please enter a valid email address.";

} else {

    $success = "Thank you, " .
               htmlspecialchars($name, ENT_QUOTES, "UTF-8") .
               "! Your message has been received.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Response | Hiwot</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <main class="contact-hero">

        <?php if (isset($error)): ?>

            <h1>Oops!</h1>

            <p>
                <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
            </p>

            <a href="contact.php" class="discover-button">
                Go Back
            </a>

        <?php else: ?>

            <h1>Thank You!</h1>

            <p><?php echo $success; ?></p>

            <a href="index.php" class="discover-button">
                Back to Home
            </a>

        <?php endif; ?>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/script.js"></script>

</body>
</html>
