<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking confirmation</title>
</head>
<body>
    <script type="application/json" id="receipt-data"><?= json_encode($receipt, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
    <script src="assets/vendor/qr.js?v=15"></script>
    <script src="assets/pdf-file.js?v=22"></script>
    <script src="assets/receipt.js?v=22"></script>
</body>
</html>
