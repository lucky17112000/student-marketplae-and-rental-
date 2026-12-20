const form = document.querySelector("form");
form.noValidate = true;

const studentIdRow = document.getElementById("studentId").closest("tr");

const usernameRow = document.createElement("tr");
usernameRow.innerHTML = `
    <td><label for="username">Username:</label></td>
    <td><input type="text" id="username" name="username" placeholder="3-20 characters (letters, numbers, _)" maxlength="20"></td>
`;
studentIdRow.parentNode.insertBefore(usernameRow, studentIdRow);

const departmentRow = document.createElement("tr");
departmentRow.innerHTML = `
    <td><label for="department">Department / Faculty:</label></td>
    <td>
        <select id="department" name="department">
            <option value="">-- Select Department / Faculty --</option>
            <option value="FST">FST (Computer Science & Technology)</option>
            <option value="FE">FE (Engineering)</option>
            <option value="FBA">FBA (Business Administration)</option>
            <option value="FASS">FASS (Arts & Social Sciences)</option>
        </select>
    </td>
`;
studentIdRow.insertAdjacentElement("afterend", departmentRow);

const fieldIds = ["fullName", "username", "studentId", "department", "university", "email", "phone", "password", "confirmPassword"];

fieldIds.forEach(function (id) {
    const errorDiv = document.createElement("div");
    errorDiv.id = id + "Error";
    errorDiv.style.cssText = "color: #dc2626; font-size: 12px; font-weight: bold; margin-top: 4px;";
    document.getElementById(id).parentNode.appendChild(errorDiv);
});

const successDiv = document.createElement("div");
successDiv.id = "successMessage";
successDiv.style.cssText = "color: #059669; font-size: 16px; font-weight: bold; text-align: center; margin-bottom: 12px;";
form.parentNode.insertBefore(successDiv, form);

const universityDomains = {
    "aiub": "aiub.edu",
    "american international university-bangladesh": "aiub.edu",
    "nsu": "northsouth.edu",
    "north south university": "northsouth.edu",
    "brac": "bracu.ac.bd",
    "brac university": "bracu.ac.bd",
    "iub": "iub.edu.bd",
    "du": "du.ac.bd",
    "dhaka university": "du.ac.bd",
    "buet": "buet.ac.bd"
};

let registeredUsernames = ["rahim_24", "student_01", "tanvir_99", "admin_tradenest"];

function showError(id, message) {
    document.getElementById(id + "Error").innerHTML = message;
}

function clearMessages() {
    fieldIds.forEach(function (id) {
        document.getElementById(id + "Error").innerHTML = "";
    });
    successDiv.innerHTML = "";
}

function validateRegistration(event) {
    event.preventDefault();
    clearMessages();

    let fullName = document.getElementById("fullName").value.trim();
    let username = document.getElementById("username").value.trim();
    let studentId = document.getElementById("studentId").value.trim();
    let department = document.getElementById("department").value;
    let university = document.getElementById("university").value.trim().toLowerCase();
    let email = document.getElementById("email").value.trim().toLowerCase();
    let phone = document.getElementById("phone").value.trim();
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirmPassword").value;

    let isValid = true;

    const nameRegex = /^[A-Za-z\s]+$/;
    const usernameRegex = /^[A-Za-z0-9_]{3,20}$/;
    const studentIdRegex = /^[0-9]{2}-[0-9]{5}-[0-9]$/;
    const emailRegex = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    const phoneRegex = /^01[0-9]{9}$/;
    const hasNumber = /[0-9]/;

    if (fullName === "") {
        showError("fullName", "Name cannot be empty.");
        isValid = false;
    } else if (!nameRegex.test(fullName)) {
        showError("fullName", "Name should contain only letters.");
        isValid = false;
    }

    if (username === "") {
        showError("username", "Username cannot be empty.");
        isValid = false;
    } else if (!usernameRegex.test(username)) {
        showError("username", "Username must be 3-20 characters (letters, numbers, underscore only).");
        isValid = false;
    } else if (registeredUsernames.includes(username.toLowerCase())) {
        showError("username", "This username already exists. Please choose another.");
        isValid = false;
    }

    if (studentId !== "" && !studentIdRegex.test(studentId)) {
        showError("studentId", "Invalid Student ID format (Use XX-XXXXX-X, e.g. 20-47722-3).");
        isValid = false;
    }

    if (department === "") {
        showError("department", "Please select a Department or Faculty.");
        isValid = false;
    }

    let expectedDomain = universityDomains[university];

    if (university === "") {
        showError("university", "University name cannot be empty.");
        isValid = false;
    } else if (!expectedDomain) {
        showError("university", "Enter an approved university: AIUB, NSU, BRAC, IUB, DU or BUET.");
        isValid = false;
    }

    if (email === "") {
        showError("email", "University Email cannot be empty.");
        isValid = false;
    } else if (!emailRegex.test(email)) {
        showError("email", "Enter a valid email address.");
        isValid = false;
    } else if (expectedDomain && !email.endsWith("@" + expectedDomain) && !email.endsWith("." + expectedDomain)) {
        showError("email", "Email domain must match the selected university (" + expectedDomain + ").");
        isValid = false;
    }

    if (phone === "") {
        showError("phone", "Phone number cannot be empty.");
        isValid = false;
    } else if (!phoneRegex.test(phone)) {
        showError("phone", "Phone number must be 11 numeric digits starting with 01.");
        isValid = false;
    }

    if (password === "") {
        showError("password", "Password cannot be empty.");
        isValid = false;
    } else if (password.length < 6 || !hasNumber.test(password)) {
        showError("password", "Password is too weak (Min 6 characters and at least one number).");
        isValid = false;
    }

    if (confirmPassword === "") {
        showError("confirmPassword", "Please confirm your password.");
        isValid = false;
    } else if (password !== confirmPassword) {
        showError("confirmPassword", "Passwords do not match.");
        isValid = false;
    }

    if (isValid) {
        registeredUsernames.push(username.toLowerCase());
        successDiv.innerHTML = "Registration Successful!";
        form.reset();
    }
}

form.addEventListener("submit", validateRegistration);

document.querySelector('button[type="reset"]').addEventListener("click", clearMessages);

fieldIds.forEach(function (id) {
    document.getElementById(id).addEventListener("change", function () {
        showError(id, "");
        successDiv.innerHTML = "";
    });
});