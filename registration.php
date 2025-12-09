<?php
$name = $email = "";
$errors = [];
$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // ----------------------
    // VALIDATION
    // ----------------------

    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // ----------------------
    // SAVE USER IF NO ERRORS
    // ----------------------
    if (empty($errors)) {

        $usersFile = "users.json";

        // Create file if missing
        if (!file_exists($usersFile)) {
            file_put_contents($usersFile, "[]");
        }

        // Read existing users
        $jsonData = file_get_contents($usersFile);
        $usersArray = json_decode($jsonData, true);

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // New user data
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Add user to list
        $usersArray[] = $newUser;

        // Write back to JSON
        file_put_contents($usersFile, json_encode($usersArray, JSON_PRETTY_PRINT));

        $success = "Registration successful!";
        $name = $email = "";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>User Registration</h2>
<!--     <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?> -->
    <form method="POST">
        <div class="input-group">
            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
            <small class="error"><?= $errors['name'] ?? "" ?></small>
        </div>
        <div class="input-group">
            <label>Email:</label>
            <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
            <small class="error"><?= $errors['email'] ?? "" ?></small>
        </div>

        <div class="input-group">
            <label>Password:</label>
            <input type="password" name="password">
            <small class="error"><?= $errors['password'] ?? "" ?></small>
        </div>
        <div class="input-group">
            <label>Confirm Password:</label>
            <input type="password" name="confirm_password">
            <small class="error"><?= $errors['confirm_password'] ?? "" ?></small>
        </div>
        <button class="btn">Register</button>
    </form>
</div>
</body>
</html>