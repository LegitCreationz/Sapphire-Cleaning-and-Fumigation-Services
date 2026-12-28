SAPPHIRE CLEANING & FUMIGATION SERVICES
Website starter project — PHP, MySQL, HTML, CSS and JavaScript

BUSINESS DETAILS ALREADY ADDED
Phone / WhatsApp: +234 810 804 2822
Location: Port Harcourt, Rivers State, Nigeria
Business name: Sapphire Cleaning & Fumigation Services

REQUIREMENTS
- XAMPP (or another PHP 8+ and MySQL/MariaDB hosting environment)
- A modern web browser

INSTALLATION WITH XAMPP
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Extract this project folder into your XAMPP htdocs folder.
4. Open http://localhost/phpmyadmin in your browser.
5. Choose Import and select database/sapphire.sql.
6. Click Import/Go.
7. Check config/database.php. The default XAMPP database username is usually root and password is blank.
8. Visit http://localhost/Sapphire-Cleaning-and-Fumigation-Services/

CREATE AN ADMIN ACCOUNT (IMPORTANT)
1. First register a normal customer account on the website.
2. Open phpMyAdmin and select the sapphire_cleaning database.
3. Open the SQL tab and run this statement, replacing the email with the email used at registration:

   UPDATE customers SET is_admin = 1 WHERE email = 'your-admin-email@example.com';

4. Log out.
5. Open:
   http://localhost/Sapphire-Cleaning-and-Fumigation-Services/admin/login.php
6. Log in with the same email and password you registered with.

HOW THE WEBSITE WORKS
- Visitors can browse Home, Services, Our Work, About and Contact.
- A visitor creates a customer account before booking.
- Customer passwords are stored using PHP password_hash().
- Customers can submit service requests and view their bookings.
- An administrator can view all bookings and update their status.
- The WhatsApp buttons open a chat with the supplied business number.

CUSTOMISE BEFORE PUBLISHING
- Replace sample testimonial wording with real, permissioned customer reviews.
- Replace gallery placeholders with genuine before-and-after project photos.
- Confirm all services, operating hours, service areas and pricing with the business.
- Add the exact business address if you want it displayed publicly.
- Configure a proper hosting database username/password.
- Use HTTPS on the live website.
- Create the administrator account using the steps above, then use a strong unique password.
- Keep PHP, MySQL and hosting software updated.

IMPORTANT NOTES
- Booking requests are stored as pending until an administrator confirms them.
- The sample project gallery uses illustrative stock photos, not verified Sapphire projects.
- The testimonials are clearly sample text and must be replaced before launch.
- This starter version does not process online payments.
- Do not use the default XAMPP database settings on a public production server.
- For fumigation work, ensure the business follows applicable safety rules and uses appropriately trained personnel and approved products.


IMAGE PATH UPDATE
-----------------
All website illustrations are now bundled locally in assets/images/. The pages no longer depend on Unsplash or another external image host, so the visuals should load when running the project on XAMPP without internet access. These are illustrative graphics; replace them with genuine Sapphire project photographs when available.


UPDATE NOTES
- Customer and admin pages now resolve shared CSS/JS and footer/navigation links relative to the project root.
- Service imagery now uses Unsplash-hosted photographic image URLs and therefore requires an internet connection to display.
- Gallery imagery is illustrative stock photography, not proof of Sapphire completed projects. Replace it with genuine company project photos when available.
