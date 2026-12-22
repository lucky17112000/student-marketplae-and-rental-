// /validation
const regForm = document.getElementById("regForm");
const passwordForm = document.getElementById("passwordForm");

function checkPassword() {
    const password = document.getElementById("password").value;
    const confirm = document.getElementById("confirm_password").value;

    if (password.length < 8 || password.length > 72 || !/\d/.test(password)) {
        return "Use 8-72 characters and at least one number.";
    }

    if (password !== confirm) {
        return "Passwords do not match.";
    }

    return "";
}

// /registration
function validateRegistration() {
    const name = document.getElementById("fullname").value.trim();
    const username = document.getElementById("username").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const department = document.getElementById("department").value.trim();
    const studentId = document.getElementById("student_id").value.trim();
    let error = "";

    if (!/^[A-Za-z ]{2,100}$/.test(name)) {
        error = "Name must contain letters and spaces.";
    } else if (!/^[A-Za-z0-9_]{4,20}$/.test(username)) {
        error = "Enter a username of 4-20 letters, numbers or underscores.";
    } else if (!/^[^\s@]+@student\.aiub\.edu$/i.test(email)) {
        error = "Enter your AIUB student email.";
    } else if (!/^01[3-9]\d{8}$/.test(phone)) {
        error = "Enter a valid Bangladeshi mobile number.";
    } else if (department && !/^[A-Za-z &.\-]+$/.test(department)) {
        error = "Enter a valid department.";
    } else if (!/^\d{2}-\d{5}-\d$/.test(studentId)) {
        error = "Use student ID format 22-12345-1.";
    } else {
        error = checkPassword();
    }

    document.getElementById("formMessage").textContent = error;
    return error;
}

if (regForm) {
    regForm.addEventListener("input", validateRegistration);
    regForm.addEventListener("submit", function(event) {
        if (validateRegistration()) {
            event.preventDefault();
        }
    });
}

// /password
if (passwordForm) {
    passwordForm.addEventListener("input", function() {
        document.getElementById("formMessage").textContent = checkPassword();
    });

    passwordForm.addEventListener("submit", function(event) {
        const error = checkPassword();
        document.getElementById("formMessage").textContent = error;

        if (error) {
            event.preventDefault();
        }
    });
}

// /search
const search = document.getElementById("search");

if (search) {
    search.addEventListener("input", function() {
        const value = search.value.toLowerCase();
        const rows = document.querySelectorAll("#records tbody tr");

        rows.forEach(function(row) {
            row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
        });
    });
}
