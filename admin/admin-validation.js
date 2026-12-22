function validateLogin() {
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var error = document.getElementById("login-error");
    if (email.indexOf("@") < 1 || password === "") {
        error.textContent = "Enter your email and password.";
        return false;
    }
    error.textContent = "";
    return true;
}
function filterRows() {
    var query = document.getElementById("table-search").value.toLowerCase();
    var rows = document.querySelectorAll("#data-table tbody tr");
    for (var i = 0; i < rows.length; i++) {
        rows[i].style.display = rows[i].textContent.toLowerCase().includes(query) ? "" : "none";
    }
}
function validatePassword() {
    var password = document.getElementById("new-password").value;
    var confirm = document.getElementById("confirm-password").value;
    if (password.length < 12 || password.length > 72 || password !== confirm) {
        document.getElementById("password-error").textContent = "Passwords must match and contain 12-72 characters.";
        return false;
    }
    return true;
}
