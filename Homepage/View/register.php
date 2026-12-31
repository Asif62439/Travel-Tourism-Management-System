<?php
require_once "../auth.php";
$errors = $_SESSION["errors"] ?? []; $old = $_SESSION["old"] ?? [];
unset($_SESSION["errors"], $_SESSION["old"]);
require "header.php";
?>
<div class="container">

        <div class="image-section">
                     <img src="https://thumbs.dreamstime.com/b/happy-travel-woman-vacation-concept-funny-traveler-enjoy-her-trip-ready-to-adventure-happy-travel-woman-vacation-concept-118679424.jpg" alt="Beautiful Travel Destination">

            <div class="image-text">
                <h2>Explore The World</h2>
                <p>Your journey begins here!</p>
            </div>
        </div>

        <div class="form">

            <h1>Create Your Tourist Account</h1>
            <p class="subtitle">Join us and make your travel dreams come true.</p>

            <p id="message" class="error"><?= e(implode(" ", $errors)) ?></p>
<form id="registrationForm" action="../Controller/register.php" method="post" onsubmit="return validateForm()"
            novalidate>
<input type="hidden" name="csrf" value="<?= csrf() ?>">

    
                <h2>Personal Information</h2>

                <label for="name">Name:</label>
                <input type="text" id="name" name="name"
                placeholder="Enter Your Name" required value="<?= e($old["name"] ?? "") ?>">

                <label for="email">Email:</label>
                <input type="email" id="email" name="email"
                placeholder="Enter Your Email" required value="<?= e($old["email"] ?? "") ?>">

                <label for="age">Age:</label>
                <input type="number" id="age" name="age"
                min="1" placeholder="Enter Your Age" required value="<?= e($old["age"] ?? "") ?>">

                <label for="dob">Date of Birth:</label>
                <input type="date" id="dob" name="dob" required value="<?= e($old["dob"] ?? "") ?>">

                <label>Gender:</label>

                <div class="options">
                
                    <input type="radio" id="male" name="gender" value="Male" required <?= ($old["gender"] ?? "") === "Male" ? "checked" : "" ?>>
                    <label for="male">Male</label>

                    <input type="radio" id="female" name="gender" value="Female" <?= ($old["gender"] ?? "") === "Female" ? "checked" : "" ?>>
                    <label for="female">Female</label>

                    <input type="radio" id="other" name="gender" value="Other" <?= ($old["gender"] ?? "") === "Other" ? "checked" : "" ?>>
                    <label for="other">Other</label>
                </div>

                <label for="destination">Destination:</label>

                <select id="destination" name="destination" required>
<option value="">Select Destination</option>
<?php foreach (DESTINATIONS as $o) { ?><option <?= ($old["destination"] ?? "") === $o ? "selected" : "" ?>><?= e($o) ?></option><?php } ?>
</select>


                
                <h2 class="class3">Travel Preference</h2>

                <label>Preferred Travel Type:</label>

                <div class="options">
                    <input type="radio" id="adventure" name="travelType" value="Adventure" required <?= ($old["travelType"] ?? "") === "Adventure" ? "checked" : "" ?>>
                    <label for="adventure">Adventure</label>

                    <input type="radio" id="family" name="travelType" value="Family" <?= ($old["travelType"] ?? "") === "Family" ? "checked" : "" ?>>
                    <label for="family">Family</label>

                    <input type="radio" id="honeymoon" name="travelType" value="Honeymoon" <?= ($old["travelType"] ?? "") === "Honeymoon" ? "checked" : "" ?>>
                    <label for="honeymoon">Honeymoon</label>

                    <input type="radio" id="solo" name="travelType" value="Solo" <?= ($old["travelType"] ?? "") === "Solo" ? "checked" : "" ?>>
                    <label for="solo">Solo</label>

                    <input type="radio" id="luxury" name="travelType" value="Luxury" <?= ($old["travelType"] ?? "") === "Luxury" ? "checked" : "" ?>>
                    <label for="luxury">Luxury</label>
                </div>

                <label for="travelDate">Preferred Travel Date:</label>
                <input type="date" id="travelDate" name="travelDate" required value="<?= e($old["travelDate"] ?? "") ?>">

                <h2 class="class4">Account Information</h2>

                <label for="username">Username:</label>
                <input type="text" id="username" name="username"
                placeholder="Enter Username" required value="<?= e($old["username"] ?? "") ?>">
<span id="userMessage"></span>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password"
                placeholder="Enter Password" minlength="6" required>

                <label for="confirmPassword">Confirm Password:</label>
                <input type="password" id="confirmPassword"
                name="confirmPassword" placeholder="Confirm Password" required>

                <div class="terms">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I agree to the Terms & Conditions.</label>
                </div>

                <h2 class="class5">Emergency Contact</h2>

                <label for="contactName">Contact Name:</label>
                <input type="text" id="contactName" name="contactName"
                placeholder="Enter Emergency Contact Name" required value="<?= e($old["contactName"] ?? "") ?>">

                <label for="relationship">Relationship:</label>

                <select id="relationship" name="relationship" required>
<option value="">Select Relationship</option>
<?php foreach (RELATIONS as $o) { ?><option <?= ($old["relationship"] ?? "") === $o ? "selected" : "" ?>><?= e($o) ?></option><?php } ?>
</select>

                <label for="emergencyPhone">Emergency Phone:</label>
                <input type="tel" id="emergencyPhone" name="emergencyPhone"
                placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" required value="<?= e($old["emergencyPhone"] ?? "") ?>">

                <h2>Address</h2>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" maxlength="200" required value="<?= e($old["address"] ?? "") ?>">

                <label for="city">City:</label>
                <input type="text" id="city" name="city" maxlength="50" required value="<?= e($old["city"] ?? "") ?>">

                <label for="country">Country:</label>
                <input type="text" id="country" name="country" maxlength="50" required value="<?= e($old["country"] ?? "") ?>">

                <h2>Booking Preference</h2>

                <label for="hotelType">Hotel Type:</label>
                <select id="hotelType" name="hotelType" required>
<option value="">Select</option>
<?php foreach (HOTEL_TYPES as $o) { ?><option <?= ($old["hotelType"] ?? "") === $o ? "selected" : "" ?>><?= e($o) ?></option><?php } ?>
</select>

                <label for="transportType">Transport:</label>
                <select id="transportType" name="transportType" required>
<option value="">Select</option>
<?php foreach (TRANSPORT_TYPES as $o) { ?><option <?= ($old["transportType"] ?? "") === $o ? "selected" : "" ?>><?= e($o) ?></option><?php } ?>
</select>

                <label for="budget">Budget (Tk):</label>
                <input type="number" id="budget" name="budget" min="1" max="10000000" required value="<?= e($old["budget"] ?? "") ?>">

                <div class="button-group">
                    <button type="submit">Create Account</button>
                    <button type="reset" class="reset-btn">Reset</button>
                </div>

                

                <p class="login">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

            </form>

        </div>
    </div>

<?php require "footer.php"; ?>
