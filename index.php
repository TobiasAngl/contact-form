<?php ini_set('display_errors', 1); error_reporting(E_ALL); ?>
<?php
$name = "";
$email = "";
$message = "";
$success = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name
    if (empty($_POST["name"])) {
        $errors[] = "Name is required.";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    // Validate email
    if (empty($_POST["email"])) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    // Validate message
    if (empty($_POST["message"])) {
        $errors[] = "Message is required.";
    } else {
        $message = htmlspecialchars($_POST["message"]);
    }

    // If no errors, show success
    if (empty($errors)) {
        $success = "Thank you, $name! Your message has been sent.";
        $name = $email = $message = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Contact Us</h1>

        <!-- Show success message -->
        <?php if ($success): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>

        <!-- Show errors -->
        <?php if (!empty($errors)): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo $name; ?>" placeholder="Your name">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>" placeholder="Your email">

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" placeholder="Your message" maxlength="500"><?php echo $message; ?></textarea>
            <small id="counter">500 characters remaining.</small>

            <button type="submit">Send Message</button>
        </form>
    </div>
<script>
    const textarea = document.getElementById("message")
    const counter = document.getElementById("counter")

    textarea.addEventListener("input", function() {
        const remaining = 500 - textarea.value.length;
        counter.textContent = remaining + " characters remaining.";

        if (remaining < 50) {
            counter.style.color = "red";
} else {
    counter.style.color = "gray";
}
        }
);
</script>
</body>
</html>