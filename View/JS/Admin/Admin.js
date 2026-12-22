// Dedicated Admin Portal JS: Form Validation, AJAX CheckUser, AJAX+JSON Search & Moderation

const escapeHtml = (text) => {
    const div = document.createElement("div");
    div.textContent = text ?? "";
    return div.innerHTML;
};

const showAdminNote = (ok, message) => {
    const note = document.getElementById("adminAjaxNote");
    if (!note) return;
    note.className = "alert " + (ok ? "alert-success" : "alert-error");
    note.textContent = message;
    note.style.display = "block";
};

// 1. JS Validation: Admin Registration Form
function validateAdminRegister() {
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
    setErr("err_Phone", /^(?:\+88|88)?01[3-9]\d{8}$/.test(phone) ? "" : "Enter a valid Bangladeshi phone (e.g. 01912345678)");
    setErr("err_Email", /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? "" : "Enter a valid email address");
    setErr("userresponse", /^[a-zA-Z0-9_]{4,20}$/.test(username) ? "" : "Username must be 4-20 chars (letters, numbers, _)");
    setErr("err_password", /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(password)
        ? ""
        : "Password needs 8+ chars with upper, lower, number & special char");

    return valid;
}

// 2. JS Validation: Admin Login Form
function validateAdminLogin() {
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

// 3. AJAX: Live Username Availability Check (Registration)
function CheckUser() {
    const username = document.getElementById("username").value;
    const response = document.getElementById("userresponse");

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            response.innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "../../../Controller/Admin/AdminRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}

// 4. AJAX + JSON: Live Search & Filter Patient Requests
function searchAdminRequests() {
    const search = document.getElementById("reqSearch").value.trim();
    const status = document.getElementById("reqStatus").value;
    const tbody = document.getElementById("adminReqBody");

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            tbody.innerHTML = "";

            if (!res.ok || res.data.length === 0) {
                tbody.innerHTML = "<tr><td colspan='8'>No blood requests found.</td></tr>";
                return;
            }

            res.data.forEach((r) => {
                const pendingBtns = r.status === "Pending"
                    ? `<button class="btn btn-sm btn-success" onclick="adminRequestAction('verify_request', ${r.id})">Verify</button>
                       <button class="btn btn-sm btn-warning" onclick="adminRequestAction('reject_request', ${r.id})">Reject</button>`
                    : "";
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>#${r.id}</td>
                    <td>${escapeHtml(r.patient_name)}</td>
                    <td>${escapeHtml(r.bank_name)}</td>
                    <td><strong>${escapeHtml(r.blood_group)}</strong></td>
                    <td>${r.units}</td>
                    <td>${escapeHtml(r.urgency)}</td>
                    <td><span class="badge badge-${escapeHtml(r.status)}">${escapeHtml(r.status)}</span></td>
                    <td>
                        ${pendingBtns}
                        <button class="btn btn-sm btn-danger" onclick="adminRequestAction('delete_request', ${r.id})">Delete</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }
    };
    const url = `../../../Controller/Admin/AdminController.php?ajax=search_requests&search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}`;
    xhttp.open("GET", url, true);
    xhttp.send();
}

// 5. AJAX + JSON: Verify, Reject, or Delete Request
function adminRequestAction(action, reqId) {
    if (action === "delete_request" && !confirm("Delete request #" + reqId + "?")) return;

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            showAdminNote(res.ok, res.message);
            if (res.ok) setTimeout(() => location.reload(), 600);
        }
    };
    xhttp.open("POST", "../../../Controller/Admin/AdminController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("ajax=" + encodeURIComponent(action) + "&request_id=" + encodeURIComponent(reqId));
}

// 6. AJAX + JSON: Live Search & Filter Users
function searchAdminUsers() {
    const search = document.getElementById("userSearch").value.trim();
    const role = document.getElementById("userRole").value;
    const tbody = document.getElementById("adminUserBody");

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            tbody.innerHTML = "";

            if (!res.ok || res.data.length === 0) {
                tbody.innerHTML = "<tr><td colspan='8'>No users match your search.</td></tr>";
                return;
            }

            res.data.forEach((u) => {
                const actionHtml = u.role !== "Admin"
                    ? `<button class="btn btn-sm ${u.status === "Active" ? "btn-warning" : "btn-success"}" onclick="adminUserAction('toggle_user', ${u.id})">
                           ${u.status === "Active" ? "Suspend" : "Activate"}
                       </button>
                       <button class="btn btn-sm btn-danger" onclick="adminUserAction('delete_user', ${u.id})">Delete</button>`
                    : `<span style="color:#64748b;font-size:12px;">Admin</span>`;

                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>#${u.id}</td>
                    <td>${escapeHtml(u.name)}</td>
                    <td>${escapeHtml(u.username)}</td>
                    <td><strong>${escapeHtml(u.role)}</strong></td>
                    <td>${escapeHtml(u.phone)}</td>
                    <td>${escapeHtml(u.location)}</td>
                    <td><span class="badge badge-${escapeHtml(u.status)}">${escapeHtml(u.status)}</span></td>
                    <td>${actionHtml}</td>
                `;
                tbody.appendChild(tr);
            });
        }
    };
    const url = `../../../Controller/Admin/AdminController.php?ajax=search_users&search=${encodeURIComponent(search)}&role=${encodeURIComponent(role)}`;
    xhttp.open("GET", url, true);
    xhttp.send();
}

// 7. AJAX + JSON: Toggle User Status or Delete User
function adminUserAction(action, userId) {
    if (action === "delete_user" && !confirm("Delete user #" + userId + " and all related data?")) return;

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            showAdminNote(res.ok, res.message);
            if (res.ok) setTimeout(() => location.reload(), 600);
        }
    };
    xhttp.open("POST", "../../../Controller/Admin/AdminController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("ajax=" + encodeURIComponent(action) + "&user_id=" + encodeURIComponent(userId));
}

// 8. AJAX + JSON: Resolve/Reopen or Delete Broadcast
function adminBroadcastAction(action, bid) {
    if (action === "delete_broadcast" && !confirm("Delete broadcast #" + bid + "?")) return;

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            showAdminNote(res.ok, res.message);
            if (res.ok) setTimeout(() => location.reload(), 600);
        }
    };
    xhttp.open("POST", "../../../Controller/Admin/AdminController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("ajax=" + encodeURIComponent(action) + "&broadcast_id=" + encodeURIComponent(bid));
}
