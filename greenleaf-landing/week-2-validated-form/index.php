<?php
session_start();

// Generate CSRF Token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$successMsg = '';
$oldData = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // 1. Verify CSRF Token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token.");
    }

    // 2. Sanitize Inputs (Prevent XSS)
    $name = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email = trim(htmlspecialchars($_POST['email'] ?? ''));
    $phone = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $message = trim(htmlspecialchars($_POST['message'] ?? ''));

    // Retain old data for the form
    $oldData = compact('name', 'email', 'phone', 'message');

    // 3. Strict Server-Side Validation
    if (empty($name)) {
        $errors['name'] = "Full name is required.";
    } elseif (strlen($name) < 3) {
        $errors['name'] = "Name must be at least 3 characters long.";
    }

    if (empty($email)) {
        $errors['email'] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email format.";
    }

    if (empty($phone)) {
        $errors['phone'] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9\+\-\s]{10,20}$/", $phone)) {
        $errors['phone'] = "Please enter a valid phone number (digits and dashes only).";
    }

    if (empty($message)) {
        $errors['message'] = "Message cannot be empty.";
    } elseif (strlen($message) < 10) {
        $errors['message'] = "Message must be at least 10 characters.";
    }

    // 4. If no errors, save to JSON
    if (empty($errors)) {
        $newLead = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'submitted_at' => date('Y-m-d H:i:s')
        ];

        // Read existing data
        $file = 'leads.json';
        $leads = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
        
        // Append and save
        $leads[] = $newLead;
        file_put_contents($file, json_encode($leads, JSON_PRETTY_PRINT));

        $successMsg = "Thank you, {$name}! Your inquiry has been securely submitted.";
        $oldData = ['name' => '', 'email' => '', 'phone' => '', 'message' => '']; // Clear form
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | GreenLeaf Boutique</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="form-container">
        <div class="form-header">
            <h2>Get in Touch</h2>
            <p>Have a question about our sustainable collection? Let us know.</p>
        </div>

        <?php if ($successMsg): ?>
            <div class="alert success"><?= $successMsg ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <!-- Hidden CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="input-group <?= isset($errors['name']) ? 'has-error' : '' ?>">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?= $oldData['name'] ?>">
                <?php if (isset($errors['name'])): ?><span class="error-msg"><?= $errors['name'] ?></span><?php endif; ?>
            </div>

            <div class="input-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
                <label for="email">Email Address</label>
                <input type="text" id="email" name="email" value="<?= $oldData['email'] ?>">
                <?php if (isset($errors['email'])): ?><span class="error-msg"><?= $errors['email'] ?></span><?php endif; ?>
            </div>

            <div class="input-group <?= isset($errors['phone']) ? 'has-error' : '' ?>">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?= $oldData['phone'] ?>" placeholder="e.g. 0300-1234567">
                <?php if (isset($errors['phone'])): ?><span class="error-msg"><?= $errors['phone'] ?></span><?php endif; ?>
            </div>

            <div class="input-group <?= isset($errors['message']) ? 'has-error' : '' ?>">
                <label for="message">Your Message</label>
                <textarea id="message" name="message" rows="4"><?= $oldData['message'] ?></textarea>
                <?php if (isset($errors['message'])): ?><span class="error-msg"><?= $errors['message'] ?></span><?php endif; ?>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>

</body>
</html>