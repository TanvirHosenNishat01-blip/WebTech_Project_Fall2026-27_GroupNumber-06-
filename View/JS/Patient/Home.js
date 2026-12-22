// Home & Common Login JS: Live AJAX MySQL stats/stock preview, interactive stepper, Common Login validation

let HOME_STOCK = [];

const STEP_NOTES = {
    1: "Step 1: Blood Bank updates available blood units in MySQL and broadcasts urgent shortage notices.",
    2: "Step 2: Patient filters live stock via AJAX + JSON and posts a Pending blood request to a Blood Bank.",
    3: "Step 3: Admin reviews Pending requests and clicks Verify so fraudulent requests are filtered out.",
    4: "Step 4: Blood Bank clicks Fulfill on the Verified request — status becomes Fulfilled and stock auto-deducts!"
};

const escHtml = (str) => {
    const d = document.createElement("div");
    d.textContent = str ?? "";
    return d.innerHTML;
};

// Load live MySQL stats and available stock via AJAX + JSON on index.html
function loadHomeData() {
    const grid = document.getElementById("homeStockGrid");
    if (!grid) return;

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            if (!res.ok) return;

            document.getElementById("statBanks").textContent = res.stats.bloodbanks ?? 0;
            document.getElementById("statUnits").textContent = res.stats.total_units ?? 0;
            document.getElementById("statPatients").textContent = res.stats.patients ?? 0;
            document.getElementById("statAlerts").textContent = res.stats.broadcasts ?? 0;

            HOME_STOCK = res.stock || [];
            filterHomeStock("ALL", null);
        }
    };
    xhttp.open("GET", "Controller/HomeController.php", true);
    xhttp.send();
}

// Highlight clicked workflow step and matching Role Card
function activateStep(stepNum, roleKey) {
    document.querySelectorAll(".step-btn").forEach((btn) => btn.classList.remove("active"));
    const stepBtn = document.getElementById("step-" + stepNum);
    if (stepBtn) stepBtn.classList.add("active");

    const note = document.getElementById("workflowNote");
    if (note) note.textContent = STEP_NOTES[stepNum] || "";

    document.querySelectorAll(".portal-card").forEach((c) => c.classList.remove("highlighted"));
    const targetCard = document.getElementById("card-" + roleKey);
    if (targetCard) targetCard.classList.add("highlighted");
}

// Click a Role Card to go directly to that role's Login page
function selectRoleCard(roleKey, url) {
    document.querySelectorAll(".portal-card").forEach((c) => c.classList.remove("highlighted"));
    const card = document.getElementById("card-" + roleKey);
    if (card) card.classList.add("highlighted");
    window.location.href = url;
}

// Filter homepage blood availability preview cards
function filterHomeStock(group, pillBtn) {
    if (pillBtn) {
        document.querySelectorAll(".bg-pill").forEach((b) => b.classList.remove("active"));
        pillBtn.classList.add("active");
    }

    const grid = document.getElementById("homeStockGrid");
    if (!grid) return;

    const filtered = group === "ALL"
        ? HOME_STOCK.slice(0, 8)
        : HOME_STOCK.filter((item) => item.blood_group === group);

    if (filtered.length === 0) {
        grid.innerHTML = "<p style='text-align:center;color:#64748b;grid-column:1/-1;'>No available stock found for " + escHtml(group) + ".</p>";
        return;
    }

    grid.innerHTML = filtered.map((item) => `
        <div class="stock-chip">
            <div>
                <strong style="font-size:14px;color:#0f172a;">${escHtml(item.bank_name)}</strong><br>
                <small style="color:#64748b;">${escHtml(item.bank_location)} &bull; ${item.units} unit(s)</small>
            </div>
            <div class="bg-badge">${escHtml(item.blood_group)}</div>
        </div>
    `).join("");
}

// JS Form Validation for Common Login page
function validateCommonLogin() {
    let valid = true;
    const uErr = document.getElementById("err_login_user");
    const pErr = document.getElementById("err_login_pass");
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value;

    if (!/^[a-zA-Z0-9_]{4,20}$/.test(username)) {
        if (uErr) uErr.textContent = "Username must be 4-20 chars (letters, numbers, _)";
        valid = false;
    } else if (uErr) {
        uErr.textContent = "";
    }

    if (password.length < 8) {
        if (pErr) pErr.textContent = "Password must be at least 8 characters";
        valid = false;
    } else if (pErr) {
        pErr.textContent = "";
    }
    return valid;
}

document.addEventListener("DOMContentLoaded", loadHomeData);
