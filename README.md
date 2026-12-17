# SKY Market — Multi-Vendor Marketplace (PHP + MySQL, XAMPP)
## Setup
1. Copy this folder to `C:\xampp\htdocs\marketplace`
2. Start Apache + MySQL in XAMPP
3. phpMyAdmin (http://localhost/phpmyadmin) -> Import -> `database.sql`
4. Open http://localhost/marketplace/
If you rename the folder, change BASE in config.php. DB settings are in config.php.
## Demo logins
admin@demo.com / admin123 · vendor@demo.com, tech@demo.com, fashion@demo.com / vendor123 · buyer@demo.com / buyer123
## Structure
config.php | database.sql | index/product/cart/checkout/orders/login/register/logout .php
includes/ (functions, header, footer) | vendor/ (dashboard, product_form, orders) | admin/ | assets/ | uploads/
