<?php
// Classroom format check based on commonly observed Bangladeshi passport numbers.
// This is not a complete official numbering specification or identity verification.
function passportRule() {
    return [
        "pattern" => "(?:[A-Z][0-9]{7,8}|[A-Z]{2}[0-9]{7})",
        "hint" => "Use 1 letter then 7 or 8 digits, or 2 letters then 7 digits."
    ];
}

function validateDocumentNumber($type, $country, $number, &$errors) {
    if ($type === "") {
        if ($number !== "" || $country !== "") {
            $errors["document_type"] = "Select Bangladesh Passport before entering passport details.";
        }
    } elseif ($type === "passport") {
        if ($country !== "BD") {
            $errors["document_type"] = "Only Bangladesh Passport is supported.";
            return;
        }
        $rule = passportRule();
        if (!preg_match('/^' . $rule["pattern"] . '$/D', $number)) {
            $errors["document_number"] = $rule["hint"];
        }
    } else {
        $errors["document_type"] = "Only Bangladesh Passport is supported.";
    }
}
