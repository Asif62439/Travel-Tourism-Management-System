TravelGo - Hotel Booking page (MVC)

Setup (XAMPP)
1. Copy the hotel-app folder into C:\xampp\htdocs.
2. Start Apache and MySQL, then import database.sql in phpMyAdmin.
3. Open http://localhost/hotel-app/
If your MySQL login differs, edit models/Database.php.

MVC
index.php (router) -> controllers/HotelController.php -> models/Hotel.php -> views/

Where each requirement is
AJAX + JSON      assets/app.js, searchHotelsJson() in the controller
Session          auth.php (CSRF), recently viewed hotels, booking confirmation
Cookies          theme, "remember my details" (stored as JSON)
PHP validation   bookHotel() in the controller
Associative array getRoomTypes(), getHotels(), $errors, $old, $data
SQL tables       admins, customers, hotels, bookings
