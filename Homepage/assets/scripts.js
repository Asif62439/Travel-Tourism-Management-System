function validateForm() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let age = document.getElementById("age").value;
    let dob = document.getElementById("dob").value;
    let gender = document.querySelector('input[name="gender"]:checked');
    let destination = document.getElementById("destination").value;
    let travelType = document.querySelector('input[name="travelType"]:checked');
    let travelDate = document.getElementById("travelDate").value;
    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirmPassword").value;
    let terms = document.getElementById("terms").checked;
    let contactName = document.getElementById("contactName").value.trim();
    let relationship = document.getElementById("relationship").value;
    let phone = document.getElementById("emergencyPhone").value.trim();
    let errors = [];

    if (name.length < 2) errors.push("Name needs at least 2 characters.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Invalid email.");
    if (age === "" || Number(age) < 1) errors.push("Enter a valid age.");
    if (dob === "") errors.push("Enter your date of birth.");
    if (!gender) errors.push("Select a gender.");
    if (destination === "") errors.push("Select a destination.");
    if (!travelType) errors.push("Select a travel type.");
    if (travelDate === "") errors.push("Select your travel date.");
    if (!/^[A-Za-z0-9_]{3,50}$/.test(username)) errors.push("Invalid username.");
    if (password.length < 6) errors.push("Use at least 6 password characters.");
    if (!/[A-Z]/.test(password)) errors.push("Password needs an uppercase letter.");
    if (!/[!@#$%^&*]/.test(password)) errors.push("Password needs a special character.");
    if (password !== confirm) errors.push("Passwords do not match.");
    if (!terms) errors.push("Accept the Terms & Conditions.");
    if (contactName === "") errors.push("Emergency contact name is required.");
    if (relationship === "") errors.push("Select a relationship.");
    if (!/^01[0-9]{9}$/.test(phone)) errors.push("Enter a valid Bangladesh phone number.");

    let message = document.getElementById("message");
    message.textContent = errors.join(" ");
    if (errors.length) message.scrollIntoView({ block: "center" });
    return errors.length === 0;
}

// A reusable AJAX GET request that expects JSON.
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError(); return; }
        onSuccess(data);
    };
    xhr.onerror = onError;
    xhr.send();
}

function checkAvailability(inputId, messageId) {
    let input = document.getElementById(inputId);
    if (!input) return;
    let message = document.getElementById(messageId);
    let requestNumber = 0;
    input.addEventListener("input", function () {
        requestNumber++;
        message.textContent = "";
    });
    input.addEventListener("blur", function () {
        let value = input.value.trim();
        let current = ++requestNumber;
        if (value === "") return;
        let url = "../Controller/check.php?username=" + encodeURIComponent(value);
        requestJSON(url, function (data) {
            if (current !== requestNumber) return;
            message.textContent = data.exists ? "Already exists." : "Available.";
        }, function () {
            if (current === requestNumber) message.textContent = "Could not check.";
        });
    });
}
checkAvailability("username", "userMessage");

// Live search: show matching tourists without reloading the dashboard.
let searchBox = document.getElementById("search");
if (searchBox) {
    let results = document.getElementById("results");
    let timer;
    let requestNumber = 0;
    searchBox.addEventListener("input", function () {
        let value = searchBox.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        results.textContent = "";
        if (value === "") return;
        timer = setTimeout(function () {
            requestJSON("../Controller/search.php?q=" + encodeURIComponent(value),
                function (tourists) {
                    if (current !== requestNumber) return;
                    results.textContent = tourists.length ? "Live matches:" : "No matches.";
                    for (let tourist of tourists) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "../View/update.php?id=" + encodeURIComponent(tourist.id);
                        link.textContent = tourist.name + " (" + tourist.username + ")";
                        item.appendChild(link);
                        results.appendChild(item);
                    }
                }, function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                });
        }, 250);
    });
}