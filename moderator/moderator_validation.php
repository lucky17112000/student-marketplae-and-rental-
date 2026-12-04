<?php
$errors = [];

function cleanInput($value) {
    return trim($value);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: moderator_reg.html");
    exit();
}

$fullname = isset($_POST["fullname"]) ? cleanInput($_POST["fullname"]) : "";
$username = isset($_POST["username"]) ? cleanInput($_POST["username"]) : "";
$email = isset($_POST["email"]) ? cleanInput($_POST["email"]) : "";
$phone = isset($_POST["phone"]) ? cleanInput($_POST["phone"]) : "";
$department = isset($_POST["department"]) ? cleanInput($_POST["department"]) : "";
$student_id = isset($_POST["student_id"]) ? cleanInput($_POST["student_id"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";
$confirm_password = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";
$terms = isset($_POST["terms"]) ? $_POST["terms"] : "";

//Full name,letters and spaces only
if (empty($fullname)) {
    $errors[] = "Full Name cannot be empty.";
} elseif (!preg_match("/^[A-Za-z ]+$/", $fullname)) {
    $errors[] = "Full Name should contain letters and spaces only.";
}

//Username, inimum 4 characters
if (empty($username)) {
    $errors[] = "Username cannot be empty.";
} elseif (strlen($username) < 4) {
    $errors[] = "Username must be at least 4 characters long.";
}

//Email and valid email format
if (empty($email)) {
    $errors[] = "Email cannot be empty.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

//11 digits
if (empty($phone)) {
    $errors[] = "Phone number cannot be empty.";
} elseif (!ctype_digit($phone) || strlen($phone) !== 11) {
    $errors[] = "Phone number must contain exactly 11 digits.";
}

// Department-optional
if (!empty($department) && !preg_match("/^[A-Za-z &.-]+$/", $department)) {
    $errors[] = "Department can contain letters, spaces, &, dots and hyphens only.";
}

// 6. Student ID-5 to 15 characters,digits and dashes only
if (empty($student_id)) {
    $errors[] = "Student ID cannot be empty.";
} elseif (strlen($student_id) < 5 || strlen($student_id) > 15 ||
          !preg_match("/^[0-9-]+$/", $student_id)) {
    $errors[] = "Student ID must be 5-15 characters and contain digits or dashes only.";
}

// 7. Password-minimum 6 characters 
if (empty($password)) {
    $errors[] = "Password cannot be empty.";
} elseif (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters long.";
} elseif (!preg_match("/[0-9]/", $password)) {
    $errors[] = "Password must contain at least one number.";
}

// 8. Confirm password must match
if (empty($confirm_password)) {
    $errors[] = "Please confirm your password.";
} elseif (strcmp($password, $confirm_password) !== 0) {
    $errors[] = "Passwords do not match.";
}

// 9. Terms and conditions 
if (empty($terms) || $terms !== "on") {
    $errors[] = "You must agree to the Terms and Conditions.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderator Registration Validation - UniHub</title>
    <link rel="stylesheet" href="reg_Css.css">
    <style>
        .result-box { margin-top: 18px; padding: 18px; border-radius: 8px; }
        .error-box { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        .success-box { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .result-box ul { margin: 10px 0 0 20px; }
        .back-link { display: inline-block; margin-top: 20px; color: #0d9488; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Moderator Registration</h1>
        <p class="tagline"><em>Student Marketplace and Rental</em></p>

        <?php if (!empty($errors)) { ?>
            <div class="result-box error-box">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } else { ?>
            <div class="result-box success-box">
                <strong>Registration information is valid!</strong>
                <p>All moderator registration fields passed server-side validation.</p>
            </div>
        <?php } ?>

        <a class="back-link" href="moderator_reg.html">← Back to Registration Form</a>
    </div>
</body>
</html>
