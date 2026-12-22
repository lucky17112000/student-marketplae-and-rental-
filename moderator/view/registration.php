<?php
// /registration
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "Moderator Registration";
require __DIR__ . "/header.php";
?>

<form id="regForm" method="post" action="index.php?page=registration">
    <?php token(); ?>
    <input type="hidden" name="action" value="register">

    <h3>Personal Information</h3>

    <label for="fullname">Full Name</label>
    <input type="text" id="fullname" name="fullname"
        maxlength="100" value="<?php echo h(field("fullname")); ?>" required>

    <label for="username">Username</label>
    <input type="text" id="username" name="username"
        minlength="4" maxlength="20" value="<?php echo h(field("username")); ?>" required>

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email"
        placeholder="name@student.aiub.edu" maxlength="100"
        value="<?php echo h(field("email")); ?>" required>

    <label for="phone">Phone Number</label>
    <input type="tel" id="phone" name="phone" maxlength="11"
        placeholder="01XXXXXXXXX" value="<?php echo h(field("phone")); ?>" required>

    <label for="department">Department (optional)</label>
    <input type="text" id="department" name="department"
        maxlength="80" value="<?php echo h(field("department")); ?>">

    <label for="student_id">Student ID</label>
    <input type="text" id="student_id" name="student_id"
        maxlength="15" value="<?php echo h(field("student_id")); ?>" required>

    <h3>Account Security</h3>

    <label for="registration_code">Moderator Registration Code</label>
    <input type="password" id="registration_code" name="registration_code" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password"
        minlength="8" maxlength="72" placeholder="8+ characters, upper/lowercase, number and symbol" required>

    <label for="confirm_password">Confirm Password</label>
    <input type="password" id="confirm_password" name="confirm_password" required>

    <h3>Terms and Conditions</h3>
    <label class="check">
        <input type="checkbox" name="terms" required>
        I agree to the terms and will moderate fairly.
    </label>

    <p id="formMessage" class="error" role="alert"></p>
    <div class="buttons">
        <button type="submit">Register</button>
        <button type="reset" class="secondary">Clear Form</button>
    </div>
</form>

<p class="links">Already registered? <a href="index.php?page=login">Login Here</a></p>

<?php require __DIR__ . "/footer.php"; ?>
