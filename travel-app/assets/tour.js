function showBooking(packageName) {
    let booking = document.getElementById("booking");
    let form = booking.getElementsByTagName("form")[0];
    let message = document.getElementById("booking-note");

    form.reset();
    // A server-rendered validation retry has old defaults. Start a fresh
    // registration rather than restoring those rejected values.
    ["traveler", "phone", "email", "request", "date", "document_type", "document_number"].forEach(function (id) {
        document.getElementById(id).value = "";
    });
    document.getElementsByName("payment").forEach(function (option) {
        option.checked = false;
    });
    document.getElementById("remember").checked = form.dataset.remember === "yes";
    document.querySelector("#booking button[type=submit]").disabled = false;
    updateDocumentNumber();

    document.getElementById("package").value = packageName;
    document.getElementById("guests").value = "1";

    message.textContent = "Fill in the form to submit your demo booking.";
    message.classList.remove("field-error");
    form.querySelectorAll(".field-error").forEach(function (error) {
        if (error !== message) { error.hidden = true; }
    });
    updateTotal();
    message.style.color = "";

    booking.hidden = false;
    booking.scrollIntoView();
}

function showError(field, errorText) {
    let message = document.getElementById("booking-note");

    message.textContent = errorText;
    message.style.color = "#ff8080";
    field.focus();

    return false;
}

// Client-side checks give quick feedback. The PHP model always checks again.
function validateForm() {
    const name = document.getElementById("traveler");
    const phone = document.getElementById("phone");
    const email = document.getElementById("email");
    const request = document.getElementById("request");
    const pkg = document.getElementById("package");
    const date = document.getElementById("date");
    const guests = document.getElementById("guests");

    // Basic input validation: regular expressions, if conditions, HTML validity.
    const fullName = name.value.trim();
    if (!/^[\p{L}\p{M} .'-]{2,100}$/u.test(fullName) || !/\p{L}/u.test(fullName)) {
        return showError(name, "Enter a valid full name (2–100 characters).");
    }
    if (!/^(\+?88)?01[3-9][0-9]{8}$/.test(phone.value.trim())) {
        return showError(phone, "Enter a valid Bangladesh mobile number, such as 01712345678.");
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim()) ||
        email.value.trim().length > 190 || !email.validity.valid) {
        return showError(email, "Enter a valid email address.");
    }
    if (!/^.{0,1200}$/su.test(request.value.trim())) {
        return showError(request, "Special request must be 1200 characters or fewer.");
    }
    const selected = pkg.options[pkg.selectedIndex];
    const price = selected ? Number(selected.dataset.price) : 0;
    if (pkg.value === "" || !Number.isFinite(price) || price <= 0) {
        return showError(pkg, "Select a valid tour package.");
    }
    // type=date, required, min and max are already set in booking.php.
    if (!date.validity.valid || !/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/.test(date.value) ||
        date.value < date.min || date.value > "9999-12-31") {
        return showError(date, "Choose today or a later valid travel date.");
    }
    if (!/^[0-9]+$/.test(guests.value) || Number(guests.value) < 1 || Number(guests.value) > 20) {
        return showError(guests, "Enter a whole number from 1 to 20 travelers.");
    }
    if (!document.querySelector('input[name="payment"]:checked')) {
        return showError(document.getElementsByName("payment")[0], "Select a payment method.");
    }
    if (!validatePassport()) {
        return false;
    }
    messageForSubmit();
    return true;
}

// Optional passport: check the number and file only when one is selected.
function validatePassport() {
    const type = document.getElementById("document_type");
    const number = document.getElementById("document_number");
    const image = document.getElementById("document_image");
    const file = image.files[0];

    if (type.value === "") {
        if (number.value.trim() !== "" || file) {
            return showError(type, "Select Bangladesh Passport before entering details or uploading.");
        }
        return true;
    }
    if (type.value !== "passport") {
        return showError(type, "Select Bangladesh Passport or None.");
    }
    const pattern = new RegExp("^" + number.dataset.pattern + "$");
    if (!pattern.test(number.value.trim().toUpperCase())) {
        return showError(number, number.dataset.hint);
    }
    if (!file) {
        if (type.dataset.current !== "passport") {
            return showError(image, "Choose a document image.");
        }
        return true; // Editing: keep the existing image.
    }
    const extension = file.name.match(/[.](jpg|jpeg|png)$/i);
    const mime = extension && extension[1].toLowerCase() === "png" ? "image/png" : "image/jpeg";
    if (!extension || file.size < 1 || file.size > 2 * 1024 * 1024 ||
        (file.type !== "" && file.type !== mime)) {
        return showError(image, "Choose a JPG or PNG image up to 2 MB.");
    }
    return true;
}

function messageForSubmit() {
    let message = document.getElementById("booking-note");
    message.textContent = "Submitting booking...";
    message.style.color = "";
    document.querySelector("#booking button[type=submit]").disabled = true;
}

window.addEventListener("pageshow", function () {
    document.querySelector("#booking button[type=submit]").disabled = false;
    let message = document.getElementById("booking-note");
    if (message.textContent === "Submitting booking...") {
        message.textContent = "Review the form before submitting.";
    }
});

function updateTotal() {
    let packageField = document.getElementById("package");
    let selected = packageField.options[packageField.selectedIndex];
    let guestValue = document.getElementById("guests").value;
    let guests = Number(guestValue);
    let price = 0;
    if (selected) {
        price = Number(selected.dataset.price);
    }
    let total = document.getElementById("estimated-total");
    let validPrice = Number.isFinite(price) && price > 0;
    let validGuests = /^[0-9]+$/.test(guestValue) && Number.isInteger(guests) &&
        guests >= 1 && guests <= 20;

    if (validPrice && validGuests) {
        total.textContent = "Estimated total: BDT " + (price * guests).toLocaleString("en-BD");
    } else {
        total.textContent = "";
    }
}

function updateDocumentNumber() {
    let selected = document.getElementById("document_type").value === "passport";
    let number = document.getElementById("document_number");
    let image = document.getElementById("document_image");

    document.getElementById("document-number-row").hidden = !selected;
    document.getElementById("document-image-row").hidden = !selected;
    number.disabled = !selected;
    image.disabled = !selected;
    number.required = selected;

    if (!selected) {
        number.value = "";
        image.value = "";
    }
}

document.getElementById("document_type").addEventListener("change", function () {
    document.getElementById("document_number").value = "";
    updateDocumentNumber();
});
updateDocumentNumber();

// Preserve the original instant Book now interaction.
document.querySelectorAll(".book-now").forEach(function (link) {
    link.addEventListener("click", function (event) {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) { return; }
        if (document.querySelector("#booking form").dataset.editing === "yes") { return; }
        event.preventDefault();
        showBooking(link.dataset.package);
    });
});

// Leave the registration form hidden when navigating around the page.
document.querySelectorAll(".top .brand, .nav a, #packages a, .hero .btn, .bottom a[href*=\"#\"]").forEach(function (link) {
    link.addEventListener("click", function (event) {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) { return; }
        document.getElementById("booking").hidden = true;
    });
});

document.getElementById("package").addEventListener("change", updateTotal);
document.getElementById("guests").addEventListener("input", updateTotal);
updateTotal();

if (location.hash === "#booking" && !document.getElementById("booking").hidden) {
    document.getElementById("booking").scrollIntoView();
}
