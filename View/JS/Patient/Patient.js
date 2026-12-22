// Dedicated Patient Portal JS: Form Validation, AJAX CheckUser, AJAX+JSON Stock Search & Request Delete

const escapeHtml = (text) => {
    const div = document.createElement("div");
    div.textContent = text ?? "";
    return div.innerHTML;
};

const showPatientNote = (ok, message) => {
    const note = document.getElementById("patientAjaxNote");
    if (!note) return;
    note.className = "alert " + (ok ? "alert-success" : "alert-error");
    note.textContent = message;
    note.style.display = "block";
};

// 1. JS Validation: Patient Registration Form
function validatePatientRegister() {
    let valid = true;
    const setErr = (id, msg) => {
        const el = document.getElementById(id);
        if (el) el.textContent = msg;
        if (msg !== "") valid = false;
    };

    const name = document.getElementById("Name").value.trim();
    const phone = document.getElementById("Phone").value.trim();
    const email = document.getElementById("Email").value.trim();
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value;

    setErr("err_Name", /^[a-zA-Z][a-zA-Z .]{2,49}$/.test(name) ? "" : "Name must be 3-50 letters, spaces or dots");
    setErr("err_Phone", /^(?:\+88|88)?01[3-9]\d{8}$/.test(phone) ? "" : "Enter a valid Bangladeshi phone (e.g. 01712345678)");
    setErr("err_Email", /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? "" : "Enter a valid email address");
    setErr("userresponse", /^[a-zA-Z0-9_]{4,20}$/.test(username) ? "" : "Username must be 4-20 chars (letters, numbers, _)");
    setErr("err_password", /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(password)
        ? ""
        : "Password needs 8+ chars with upper, lower, number & special char");

    return valid;
}

// 2. JS Validation: Patient Login Form
function validatePatientLogin() {
    let valid = true;
    const uErr = document.getElementById("err_login_user");
    const pErr = document.getElementById("err_login_pass");
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value;

    if (!/^[a-zA-Z0-9_]{4,20}$/.test(username)) {
        if (uErr) uErr.textContent = "Username must be 4-20 chars (letters, numbers, _)";
        valid = false;
    } else if (uErr) uErr.textContent = "";

    if (password.length < 8) {
        if (pErr) pErr.textContent = "Password must be at least 8 characters";
        valid = false;
    } else if (pErr) pErr.textContent = "";

    return valid;
}

// 3. JS Validation: Post Blood Request Form
function validateRequestForm() {
    const bank = document.getElementById("blood_bank_id").value;
    const units = parseInt(document.getElementById("units").value, 10);
    const err = document.getElementById("err_request_form");

    if (bank === "") {
        if (err) err.textContent = "Please select a Blood Bank.";
        return false;
    }
    if (isNaN(units) || units < 1 || units > 10) {
        if (err) err.textContent = "Units must be between 1 and 10.";
        return false;
    }
    if (err) err.textContent = "";
    return true;
}

// 4. AJAX: Live Username Availability Check (Registration)
function CheckUser() {
    const username = document.getElementById("username").value;
    const response = document.getElementById("userresponse");

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            response.innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "../../../Controller/Patient/PatientRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}

// 5. AJAX + JSON: Live Search Blood Stock across Blood Banks
function searchBloodStock() {
    const group = document.getElementById("searchGroup").value;
    const keyword = document.getElementById("searchKeyword").value.trim();
    const tbody = document.getElementById("stockTableBody");

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            tbody.innerHTML = "";

            if (!res.ok || res.data.length === 0) {
                tbody.innerHTML = "<tr><td colspan='6'>No matching blood stock found.</td></tr>";
                return;
            }

            res.data.forEach((item) => {
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${escapeHtml(item.bank_name)}</td>
                    <td>${escapeHtml(item.bank_location)}</td>
                    <td>${escapeHtml(item.bank_phone)}</td>
                    <td><strong>${escapeHtml(item.blood_group)}</strong></td>
                    <td>${item.units} unit(s)</td>
                    <td><a class="btn btn-sm btn-primary" href="PostRequest.php?bank_id=${item.blood_bank_id}&group=${encodeURIComponent(item.blood_group)}">Request</a></td>
                `;
                tbody.appendChild(tr);
            });
        }
    };
    const url = `../../../Controller/Patient/PatientController.php?ajax=search_stock&blood_group=${encodeURIComponent(group)}&keyword=${encodeURIComponent(keyword)}`;
    xhttp.open("GET", url, true);
    xhttp.send();
}

// 6. AJAX + JSON: Delete Own Pending Blood Request
function deletePatientRequest(reqId) {
    if (!confirm("Delete request #" + reqId + "?")) return;

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            showPatientNote(res.ok, res.message);
            if (res.ok) setTimeout(() => location.reload(), 600);
        }
    };
    xhttp.open("POST", "../../../Controller/Patient/PatientController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("ajax=delete_request&request_id=" + encodeURIComponent(reqId));
}
