DRIVEEASE – CAR & BIKE RENTAL SYSTEM
====================================

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8.0+ recommended
- A modern browser

INSTALLATION
1. Extract the DriveEase folder into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel.
3. Start Apache and MySQL.
4. Open http://localhost/phpmyadmin
5. Click Import, choose DriveEase/database.sql, and click Import/Go.
   The SQL file creates the driveease database and sample vehicles.
6. Open:
   http://localhost/DriveEase/

ADMIN LOGIN
Email: admin@driveease.test
Password: Admin@123

CUSTOMER
Create a new account using Register.

IMPORTANT NOTES
- This is an educational semester project, not a production-ready commercial rental platform.
- Booking requests are initially Pending. Admin can confirm/reject them.
- Availability checking prevents overlapping pending/confirmed bookings.
- Customer cancellation is allowed before pickup.
- Payments, identity verification, insurance, deposits, SMS and email notifications are not connected.
- Sample vehicle photos use remote Unsplash image URLs and require an internet connection.
- Change the demo admin password before presenting if you have time.
- If your MySQL root account has a password, update config/database.php.

PRESENTATION DEMO
1. Log in as admin and show dashboard, vehicles and bookings.
2. Register a separate customer account.
3. Book a vehicle for a future date.
4. Return to admin and confirm the booking.
5. Try to book the same vehicle for overlapping dates from another customer.
6. Show that the system blocks the overlapping booking.
7. Cancel a future booking from My Bookings.
