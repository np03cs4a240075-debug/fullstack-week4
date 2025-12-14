<?php

$nameErr = $emailErr = $passErr = $confirmErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm_password"]);

    $isValid = true;

    // Validation
    if (empty($name)) {
        $nameErr = "Name is required.";
        $isValid = false;
    }

    if (empty($email)) {
        $emailErr = "Email is required.";
        $isValid = false;
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
        $isValid = false;
    }

    if (strlen($password) < 6) {
        $passErr = "Password must be at least 6 characters.";
        $isValid = false;
    }

    if ($password !== $confirm) {
        $confirmErr = "Passwords do not match.";
        $isValid = false;
    }

    // Save in JSON if valid
    if ($isValid) {

        $file = "users.json";

        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        $data = file_get_contents($file);
        $users = json_decode($data, true);

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        $users[] = $newUser;

        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

        echo "<h2 style='color:green; text-align:center;'>Registration Successful!</h2>";
        echo "<p style='text-align:center;'><a href='index.html'>Go Back</a></p>";
        exit();
    }

    // Show errors
    echo "<h2 style='text-align:center; color:red;'>Registration Failed</h2><ul>";
    if ($nameErr) echo "<li>$nameErr</li>";
    if ($emailErr) echo "<li>$emailErr</li>";
    if ($passErr) echo "<li>$passErr</li>";
    if ($confirmErr) echo "<li>$confirmErr</li>";
    echo "</ul><p style='text-align:center;'><a href='index.html'>Try Again</a></p>";
}
?>
