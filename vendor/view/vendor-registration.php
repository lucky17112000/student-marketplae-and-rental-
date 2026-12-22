<?php
require_once "../controller/RegistrationController.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Vendor Registration | Student Marketplace and Rental</title>

  <link rel="stylesheet" href="../vendor-style.css" />
  <link
    rel="stylesheet"
    type="text/css"
    href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css" />
</head>

<body>
  <header class="site-header">
    <h1 class="site-title">Student Marketplace and Rental</h1>
    <p class="site-tagline">Your Campus, Your Marketplace</p>
    <hr class="header-divider" />
  </header>

  <main>
    <h2>Vendor Registration</h2>

    <p>
      Create Your Vendor Account To Sell Products and Offer Rental Services.
    </p>
    <?php
    if ($success == true) {
      echo "Vendor registration successful!";
    }
    ?>

    <form action="" method="post">
      <!-- All input fields -->
    </form>

    <form
      action="vendor-registration.php"
      method="POST"
      onsubmit="return validateVendorForm();"
      enctype="multipart/form-data"
      novalidate>
      <!-- Personal Information -->
      <fieldset>
        <legend>Personal Information</legend>

        <span class="card-tooltip" title="Enter your personal information">?</span>

        <p>
          <label for="full-name">Full Name:</label><br />
          <input
            type="text"
            id="full-name"
            name="fullName"
            placeholder="Enter Your Full Name"
            value="<?php echo htmlspecialchars($fullName ?? ''); ?>" />
          <span class="error-message" id="nameError">
            <?php echo htmlspecialchars($errors["fullName"] ?? " "); ?>
          </span>
        </p>

        <p>
          <label for="email">Email Address:</label><br />
          <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter Your Email"
            value="<?php echo htmlspecialchars($email ?? ''); ?>"
            required />
          <span id="emailError" class="error-message">
            <?php echo htmlspecialchars($errors["email"] ?? ""); ?>
          </span>
        </p>

        <p>
          <label for="phone">Phone Number:</label><br />
          <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="Enter Your Phone Number"
            value="<?php echo htmlspecialchars($phone ?? ''); ?>"
            required />
          <span id="phoneError" class="error-message">
            <?php echo htmlspecialchars($errors["phone"] ?? ""); ?>
          </span>
        </p>

        <p>
          <label for="student-id">Student ID (Optional):</label><br />
          <input
            type="text"
            id="student-id"
            name="studentId"
            placeholder="Enter Your Student ID"
            value="<?php echo htmlspecialchars($studentId ?? ''); ?>" />
          <span id="studentIdError" class="error-message">
            <?php echo htmlspecialchars($errors["studentId"] ?? ""); ?>
          </span>
        </p>

        <p>
          <label for="profile-photo">Profile Photo</label>
          <input type="file" id="profile-photo" name="myfile" accept=".jpg,.jpeg,.png">
          <span id="fileError" class="error-message">
            <?php echo htmlspecialchars($errors["file"] ?? ""); ?>
          </span>
        </p>
      </fieldset>

      <!-- Business Information -->
      <fieldset>
        <legend>Business Information</legend>

        <span class="card-tooltip" title="Enter your business information">?</span>

        <p>
          <label for="business-name">Business Name:</label><br />
          <input
            type="text"
            id="business-name"
            name="businessName"
            placeholder="Enter Your Business Name"
            value="<?php echo htmlspecialchars($businessName ?? ''); ?>"
            required />
          <span id="businessNameError" class="error-message">
            <?php echo htmlspecialchars($errors["businessName"] ?? ""); ?>
          </span>
        </p>

        <p>
          <label for="vendor-type">Select Vendor Type:</label><br />
          <select id="vendor-type" name="vendorType" required>
            <option value="">-- Select Vendor Type --</option>
            <option value="product-seller">Product Seller</option>
            <option value="rental-provider">Rental Provider</option>
            <option value="both">Seller and Rental Provider</option>
          </select>

          <span id="vendorTypeError" class="error-message">
            <?php echo htmlspecialchars($errors["vendorType"] ?? ""); ?>
          </span>
        </p>

        <p>
          <label for="product-category">Main Product Category:</label><br />
          <select id="product-category" name="productCategory" required>
            <option value="">-- Select Category --</option>
            <option value="electronics">Electronics</option>
            <option value="books-notes">Books and Notes</option>
            <option value="clothing">Clothing</option>
            <option value="furniture">Furniture</option>
            <option value="vehicles">Vehicles</option>
            <option value="accessories">Accessories</option>
            <option value="others">Others</option>
          </select>
          <span id="productcategoryError" class="error-message">
            <?php echo htmlspecialchars($errors["productCategory"] ?? ""); ?>
          </span>
        </p>

        <p>
          <label for="address">Business Address:</label><br />
          <textarea
            id="address"
            name="address"
            rows="4"
            placeholder="Enter Your Business Address"
            required></textarea>
          <span id="textAreaError" class="error-message">
            <?php echo htmlspecialchars($errors["address"] ?? ""); ?>
          </span>
        </p>

        <p>
          <label for="description">Business Description:</label><br />
          <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Describe Your Products or Rental Services"></textarea>
          <span id="descriptionError" class="error-message">
            <?php echo htmlspecialchars($errors["description"] ?? ""); ?>
          </span>
        </p>
      </fieldset>

      <!-- Account Security -->
      <fieldset>
        <legend>Account Security</legend>

        <span class="card-tooltip" title="Create a secure password">?</span>

        <p>
          <label for="password">Password:</label><br />
          <input
            type="password"
            id="password"
            name="password"
            minlength="8"
            placeholder="Minimum 8 characters"
            required />
          <span id="passwordError" class="error-message">
            <?php echo htmlspecialchars($errors["password"] ?? ""); ?>
          </span>
        </p>

        <p>
          <label for="confirm-password">Confirm Password:</label><br />
          <input
            type="password"
            id="confirm-password"
            name="confirmPassword"
            minlength="8"
            placeholder="Repeat Your Password"
            required />
          <span id="confirmPasswordError" class="error-message">
            <?php echo htmlspecialchars($errors["confirmPassword"] ?? ""); ?>
          </span>
        </p>
      </fieldset>

      <!-- Terms and Conditions -->
      <fieldset>
        <legend>Terms and Conditions</legend>

        <span class="card-tooltip" title="Please accept the terms to register">?</span>

        <p>
          <input type="checkbox" id="terms" name="terms" required />
          <label for="terms">
            I agree to the Terms and Conditions and confirm that the
            information provided is correct.
          </label>
          <span id="termsError" class="error-message">
            <?php echo htmlspecialchars($errors["terms"] ?? ""); ?>
          </span>
        </p>
      </fieldset>

      <!-- Form Buttons -->
      <br />

      <button type="submit" name="submit">Register As Vendor</button>
      <button type="reset">Clear Form</button>
    </form>
  </main>

  <!-- Footer -->
  <footer>
    <hr />

    <p>
      Already have a vendor account?
      <a href="../common/login/login.html" target="_blank">Login Here</a>
    </p>

    <p>&copy; 2026 Student Marketplace and Rental</p>
  </footer>
  <!-- toast  -->
  <script
    type="text/javascript"
    src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
  <!-- toast -->
  <script src="vendor-validation.js"></script>
  <script src="validation-utilities.js"></script>
  <script src="main.js"></script>
  <script src="realtime-validation.js"></script>
</body>

</html>