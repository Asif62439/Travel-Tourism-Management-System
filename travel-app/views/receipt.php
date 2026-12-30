<!-- Start the confirmed receipt download without displaying a payment panel. -->
<iframe title="Booking receipt download"
        src="index.php?action=receipt&amp;id=<?= (int) $booking["id"] ?>"
        hidden></iframe>
