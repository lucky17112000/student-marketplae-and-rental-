
// UniHub Admin Registration

const adminForm = document.querySelector(".registration-form");

const validationMessage = document.getElementById("validationMessage");

const clearButton = document.getElementById("clearForm");


// Clear messages when Clear Form button is clicked

clearButton.addEventListener("click", function(event) {
    event.preventDefault();
    adminForm.querySelectorAll("input:not([type=hidden])").forEach(function(input) {
        if (input.type === "checkbox") input.checked = false;
        else input.value = "";
    });

    validationMessage.innerHTML = "";

    const errorMessages = document.querySelectorAll(".error");

    errorMessages.forEach(function(error) {

        error.innerHTML = "";

    });

});


// Clear old terms error when checkbox changes

const termsCheckbox = document.getElementById("terms");

termsCheckbox.addEventListener("change", function() {

    const termsError = document.querySelector(
        "fieldset:last-of-type .error"
    );

    termsError.innerHTML = "";

});

// Client-side form validation. PHP repeats these checks before saving.
adminForm.addEventListener("submit", function(event) {
    var checks = [
        ["fullName", /^[A-Za-z]{2,}(?:\s+[A-Za-z]{2,}){1,3}$/, "Enter 2-4 words using English letters."],
        ["username", /^adm_[A-Za-z0-9_]{3,16}$/, "Username must start with adm_ and contain 3-16 additional characters."],
        ["email", /^[^\s@]+@[^\s@]+\.[^\s@]+$/, "Enter a valid email address."],
        ["phone", /^01[3-9][0-9]{8}$/, "Enter a valid 11-digit Bangladeshi phone number."]
    ];
    var valid = true;
    for (var i = 0; i < checks.length; i++) {
        var input = document.getElementById(checks[i][0]);
        var error = input.parentElement.querySelector(".error");
        if (!checks[i][1].test(input.value.trim())) {
            error.textContent = checks[i][2];
            valid = false;
        } else {
            error.textContent = "";
        }
    }

    var password = document.getElementById("password");
    var confirmPassword = document.getElementById("confirmPassword");
    var passwordError = password.parentElement.querySelector(".error");
    var confirmError = confirmPassword.parentElement.querySelector(".error");
    if (password.value.length < 12 || password.value.length > 72 ||
        !/[A-Z]/.test(password.value) || !/[a-z]/.test(password.value) ||
        !/[0-9]/.test(password.value) || !/[^A-Za-z0-9\s]/.test(password.value) ||
        /\s/.test(password.value)) {
        passwordError.textContent = "Use 12-72 characters with uppercase, lowercase, number and special character; no spaces.";
        valid = false;
    } else {
        passwordError.textContent = "";
    }
    if (!confirmPassword.value || confirmPassword.value !== password.value) {
        confirmError.textContent = "Passwords do not match.";
        valid = false;
    } else {
        confirmError.textContent = "";
    }
    var registrationCode = document.getElementById("registrationCode");
    if (registrationCode.value.trim() === "") {
        registrationCode.parentElement.querySelector(".error").textContent = "Enter the admin registration code.";
        valid = false;
    }
    if (!termsCheckbox.checked) {
        document.querySelector("fieldset:last-of-type .error").textContent = "Accept the Terms and Conditions.";
        valid = false;
    }
    if (!valid) {
        event.preventDefault();
        validationMessage.textContent = "";
    }
});
