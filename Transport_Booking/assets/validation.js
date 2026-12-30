// Account form validation
function validateForm() {
    let name = document.getElementById("name").value.trim();
    let username = document.getElementById("username").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let password = document.getElementById("password").value;

    let valid = true;

    document.getElementById("nameError").textContent = "";
    document.getElementById("usernameError").textContent = "";
    document.getElementById("emailError").textContent = "";
    document.getElementById("phoneError").textContent = "";
    document.getElementById("passwordError").textContent = "";

    if (!/^[a-zA-Z ]{3,100}$/.test(name)) {
        document.getElementById("nameError").textContent =
            "Use at least three letters (letters and spaces only).";
        valid = false;
    }

    if (!/^[A-Za-z0-9_]{3,50}$/.test(username)) {
        document.getElementById("usernameError").textContent =
            "Use 3 to 50 letters, numbers or underscores.";
        valid = false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById("emailError").textContent =
            "Enter a valid email address.";
        valid = false;
    }

    if (!/^01[3-9][0-9]{8}$/.test(phone)) {
        document.getElementById("phoneError").textContent =
            "Enter a valid Bangladesh phone number.";
        valid = false;
    }

    if (password.length < 6 || password.length > 8) {
        document.getElementById("passwordError").textContent =
            "Use a password of 6 to 8 characters.";
        valid = false;
    }

    return valid;
}


// Ajax json request

function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();

    xhr.open("GET", url, true);

    xhr.onload = function () {
        if (xhr.status !== 200) {
            onError();
            return;
        }

        try {
            let data = JSON.parse(xhr.responseText);
            onSuccess(data);
        } catch (error) {
            onError();
        }
    };

    xhr.onerror = onError;
    xhr.send();
}


// Username availability check

function checkUsername() {
    let input = document.getElementById("username");
    let message = document.getElementById("usernameMessage");
    let requestNumber = 0;

    input.addEventListener("input", function () {
        requestNumber++;
        message.textContent = "";
    });

    input.addEventListener("blur", function () {
        let username = input.value.trim();
        let current = ++requestNumber;

        if (!/^[A-Za-z0-9_]{3,50}$/.test(username)) return;

        let url = "../Controller/check_username.php?value=" +
            encodeURIComponent(username);

        requestJSON(url, function (data) {
            if (current !== requestNumber) return;

            message.textContent = data.exists ?
                "Already exists." : "Available.";

        }, function () {
            if (current === requestNumber)
                message.textContent = "Could not check.";
        });
    });
}


// Transport form validation

function $(id) {
    return document.getElementById(id);
}

function show(spanId, message) {
    $(spanId).textContent = message;
    return message === "";
}

function required(id, spanId, message) {
    let value = $(id).value.trim();

    if (value === "") {
        show(spanId, message);
        return null;
    }

    return value;
}

function checkTransportType() {
    let value = required("transportType", "typeError",
        "*Please select transport type");

    if (value === null) return false;

    return show("typeError", "");
}

function checkTransportClass() {
    let value = required("transportClass", "classError",
        "*Please select class");

    if (value === null) return false;

    return show("classError", "");
}

function checkFrom() {
    let value = required("from", "fromError",
        "*Please select departure");

    if (value === null) return false;

    return show("fromError", "");
}

function checkTo() {
    let value = required("to", "toError",
        "*Please select destination");

    if (value === null) return false;

    if (value === $("from").value) {
        return show("toError",
            "*Departure and destination cannot be same");
    }

    return show("toError", "");
}

function validateDate() {
    let value = required("travelDate", "dateError",
        "*Please select travel date");

    if (value === null) return false;

    let today = new Date();

    let currentDate = today.getFullYear() + "-" +
        String(today.getMonth() + 1).padStart(2, "0") + "-" +
        String(today.getDate()).padStart(2, "0");

    return show("dateError",
        value < currentDate ? "*Travel date cannot be in the past" : "");
}

function validatePassengers() {
    let value = required("passengers", "pNumError",
        "*Please enter number of passengers");

    if (value === null) return false;

    return show("pNumError",
        /^[1-5]$/.test(value) ? "" : "*Enter 1 to 5 passengers");
}

function validateName() {
    let value = required("fullName", "nameError",
        "*Please enter your name");

    if (value === null) return false;

    if (!/^[a-zA-Z ]+$/.test(value)) {
        return show("nameError", "*Only letters are allowed");
    }

    return show("nameError",
        value.length < 3 ? "*Name must contain at least three letters" : "");
}

function validateEmail() {
    let value = required("email", "emailError",
        "*Please enter email");

    if (value === null) return false;

    return show("emailError",
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) ?
            "" : "*Please enter a valid email");
}

function validatePhone() {
    let value = required("phone", "phoneError",
        "*Please enter phone number");

    if (value === null) return false;

    if (!/^[0-9]+$/.test(value)) {
        return show("phoneError", "*Only numbers are allowed");
    }

    if (!/^01[3-9][0-9]{8}$/.test(value)) {
        return show("phoneError",
            "*Please enter a valid 11-digit Bangladesh phone number");
    }

    return show("phoneError", "");
}

function checkNationality() {
    let value = required("nationality", "nationError",
        "*Please select nationality");

    if (value === null) return false;

    return show("nationError", "");
}

function validateNid() {
    let value = required("nid", "nidError",
        "*Please enter NID/Passport number");

    if (value === null) return false;

    return show("nidError",
        /^[0-9]{8,10}$/.test(value) ? "" : "*Enter 8 to 10 digits");
}

function checkPayment() {
    let payment = $("payment").value;

    return show("payError",
        payment !== "" ? "" : "*Please select payment method");
}

function checkTerms() {
    return show("termError",
        $("terms").checked ? "" : "*Please accept Terms and Conditions");
}


// Main transport form validation

function validateTransportForm() {
    let errors = [];

    if (!checkTransportType()) errors.push("Transport type");
    if (!checkTransportClass()) errors.push("Class");
    if (!checkFrom()) errors.push("Departure");
    if (!checkTo()) errors.push("Destination");
    if (!validateDate()) errors.push("Date");
    if (!validatePassengers()) errors.push("Passengers");
    if (!validateName()) errors.push("Name");
    if (!validateEmail()) errors.push("Email");
    if (!validatePhone()) errors.push("Phone");
    if (!checkNationality()) errors.push("Nationality");
    if (!validateNid()) errors.push("NID");
    if (!checkPayment()) errors.push("Payment");
    if (!checkTerms()) errors.push("Terms");

    return errors.length === 0;
}


// Existing booking check

let bookingRequestNumber = 0;

function checkExistingBooking() {
    let current = ++bookingRequestNumber;
    let nid = $("nid").value.trim();
    let date = $("travelDate").value;

    $("bookingMessage").textContent = "";

    if (!/^[0-9]{8,10}$/.test(nid) || date === "") return;

    let url = "../Controller/check_booking.php?nid=" +
        encodeURIComponent(nid) + "&date=" +
        encodeURIComponent(date);

    requestJSON(url, function (data) {
        if (current !== bookingRequestNumber) return;

        if (data.exists) {
            $("bookingMessage").textContent =
                "This NID already has a booking on that date.";
        }

    }, function () {
        if (current === bookingRequestNumber) {
            $("bookingMessage").textContent =
                "Could not check existing booking.";
        }
    });
}


// Booking search

function initializeBookingSearch() {
    $("bookingSearch").addEventListener("input", function () {
        let search = this.value.trim();

        if (search === "") {
            $("searchResults").innerHTML = "";
            return;
        }

        requestJSON("../Controller/search.php?search=" +
            encodeURIComponent(search), function (data) {

            let output = "";

            data.forEach(function (booking) {
                output += "<p>Booking No: " + booking.id +
                    " | " + booking.transport_type +
                    " | " + booking.from_city + " to " +
                    booking.to_city +
                    " | " + booking.travel_date + "</p>";
            });

            $("searchResults").innerHTML =
                output || "No bookings found.";

        }, function () {
            $("searchResults").textContent =
                "Could not search bookings.";
        });
    });
}


document.addEventListener("DOMContentLoaded", function () {

    // Account page
    if ($("username") && $("usernameMessage")) {
        checkUsername();
    }

    // Transport booking page
    if ($("fullName") && $("nid")) {

        $("fullName").addEventListener("input", validateName);
        $("email").addEventListener("input", validateEmail);
        $("phone").addEventListener("input", validatePhone);
        $("nid").addEventListener("input", validateNid);
        $("nid").addEventListener("blur", checkExistingBooking);

        $("transportType").addEventListener("change", checkTransportType);
        $("transportClass").addEventListener("change", checkTransportClass);
        $("from").addEventListener("change", checkFrom);
        $("to").addEventListener("change", checkTo);

        $("from").addEventListener("change", function () {
            if ($("to").value !== "") checkTo();
        });

        $("travelDate").addEventListener("change", validateDate);
        $("travelDate").addEventListener("change", checkExistingBooking);
        $("passengers").addEventListener("change", validatePassengers);
        $("nationality").addEventListener("change", checkNationality);
        $("terms").addEventListener("change", checkTerms);

        $("payment").addEventListener("change", checkPayment);
    }

    // Booking search page
    if ($("bookingSearch") && $("searchResults")) {
        initializeBookingSearch();
    }

    

});
