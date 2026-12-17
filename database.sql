-- SKY Market database (import in phpMyAdmin)
CREATE DATABASE IF NOT EXISTS marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE marketplace;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS order_items, orders, products, categories, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL, role ENUM('buyer','vendor','admin') NOT NULL DEFAULT 'buyer',
  status ENUM('approved','pending','blocked') NOT NULL DEFAULT 'approved', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE) ENGINE=InnoDB;
CREATE TABLE products(
  id INT AUTO_INCREMENT PRIMARY KEY, vendor_id INT NOT NULL, category_id INT NULL, name VARCHAR(150) NOT NULL,
  description TEXT, price DECIMAL(10,2) NOT NULL, stock INT NOT NULL DEFAULT 0, image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(vendor_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE orders(
  id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, total DECIMAL(10,2) NOT NULL, address TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE order_items(
  id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL, vendor_id INT NOT NULL,
  qty INT NOT NULL, price DECIMAL(10,2) NOT NULL, status ENUM('pending','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY(vendor_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Demo data: admin@demo.com/admin123, vendor@demo.com/vendor123 (also tech@demo.com, fashion@demo.com), buyer@demo.com/buyer123
INSERT INTO users(id,name,email,password,role,status) VALUES
(1,'Admin','admin@demo.com','$2y$10$Hcctm7ExGqnC/4nkhANI6uWKd3NUUpFsK4EuUh4ECd3dhLC5e/Hma','admin','approved'),
(2,'Home & Food Store','vendor@demo.com','$2y$10$doMzX1/TOsubRN25lGvXKulYyeq8HMR.NqYRL8ne9ZAHulZzL.C2S','vendor','approved'),
(3,'Demo Buyer','buyer@demo.com','$2y$10$NMnwGHj/.gv39QJArL7c2uTmJGQNQ4wJi3PTlZVMORUpXcU7DLSWO','buyer','approved'),
(4,'Tech Hub','tech@demo.com','$2y$10$doMzX1/TOsubRN25lGvXKulYyeq8HMR.NqYRL8ne9ZAHulZzL.C2S','vendor','approved'),
(5,'Fashion Plaza','fashion@demo.com','$2y$10$doMzX1/TOsubRN25lGvXKulYyeq8HMR.NqYRL8ne9ZAHulZzL.C2S','vendor','approved');
INSERT INTO categories(name) VALUES ('💻 Electronics'),('👗 Fashion'),('🏠 Home'),('📚 Books'),('🍯 Food'),('💄 Beauty'),('⚽ Sports'),('🧸 Toys');
INSERT INTO products(vendor_id,category_id,name,description,price,stock,image) VALUES
(4,1,'Wireless Headphones','Bluetooth headphones with deep bass and 20 hour battery.',2500.00,15,'sky_1.svg'),(4,1,'Smart Watch','Track steps, heart rate and notifications on your wrist.',4200.00,10,'sky_2.svg'),(4,1,'Laptop 15 inch','Fast laptop with 8GB RAM and 256GB SSD for work and study.',38000.00,5,'sky_3.svg'),(4,1,'Smartphone','Large display, dual camera and all day battery.',22000.00,12,'sky_4.svg'),(4,1,'Bluetooth Speaker','Portable waterproof speaker with powerful sound.',1800.00,20,'sky_5.svg'),(5,2,'Leather Shoes','Comfortable handmade leather shoes.',3200.00,8,'sky_6.svg'),(5,2,'Running Sneakers','Light and breathable sneakers for everyday wear.',2800.00,18,'sky_7.svg'),(5,2,'Denim Jacket','Classic denim jacket, durable and stylish.',2400.00,14,'sky_8.svg'),(5,2,'Ladies Handbag','Elegant handbag with spacious compartments.',1900.00,9,'sky_9.svg'),(5,2,'Sunglasses','UV protection sunglasses with modern frame.',900.00,25,'sky_10.svg'),(2,3,'Coffee Set (Jebena)','Traditional Ethiopian coffee set with cups.',1200.00,20,'sky_11.svg'),(2,3,'Table Lamp','Warm LED desk lamp for reading and decor.',650.00,22,'sky_12.svg'),(2,3,'Cooking Pot Set','Non-stick pots set for the whole kitchen.',1500.00,11,'sky_13.svg'),(2,3,'Sofa Cushions','Soft decorative cushions, set of 4.',2100.00,16,'sky_14.svg'),(2,4,'Novel Collection','Bestselling novels bundle, 5 books.',450.00,30,'sky_15.svg'),(2,4,'Notebook Set','Hard cover notebooks, pack of 3.',220.00,50,'sky_16.svg'),(2,4,'Art Pencils','Professional drawing pencil set, 24 colors.',300.00,40,'sky_17.svg'),(2,5,'Ethiopian Coffee Beans','Freshly roasted Yirgacheffe coffee beans, 1kg.',650.00,35,'sky_18.svg'),(2,5,'Pure Honey','Natural highland honey, 1 liter.',800.00,28,'sky_19.svg'),(2,5,'Berbere Spice','Authentic hand mixed Ethiopian berbere, 500g.',350.00,45,'sky_20.svg'),(2,5,'Fresh Fruit Basket','Seasonal fresh fruits, delivered fresh.',700.00,12,'sky_21.svg'),(2,6,'Perfume','Long lasting fragrance for men and women.',1500.00,17,'sky_22.svg'),(2,6,'Lipstick Set','Matte lipstick set, 5 shades.',400.00,33,'sky_23.svg'),(2,7,'Football','Official size 5 match football.',700.00,26,'sky_24.svg'),(2,7,'Yoga Mat','Non-slip eco friendly yoga mat.',900.00,19,'sky_25.svg'),(2,7,'Mountain Bicycle','21 speed mountain bike with alloy frame.',9500.00,6,'sky_26.svg'),(2,8,'Teddy Bear','Super soft plush teddy bear, 60cm.',600.00,24,'sky_27.svg'),(2,8,'Puzzle Game','500 piece puzzle for kids and family.',350.00,30,'sky_28.svg');
-- Demo orders (so dashboards show data)
INSERT INTO orders(id,user_id,total,address,created_at) VALUES
(1,3,6900.00,'Arba Minch, Sikela',DATE_SUB(NOW(),INTERVAL 6 DAY)),(2,3,38000.00,'Arba Minch, Secha',DATE_SUB(NOW(),INTERVAL 4 DAY)),
(3,3,4550.00,'Arba Minch, Shecha',DATE_SUB(NOW(),INTERVAL 3 DAY)),(4,3,13650.00,'Arba Minch, Sikela',DATE_SUB(NOW(),INTERVAL 1 DAY)),(5,3,2550.00,'Arba Minch, Secha',NOW());
INSERT INTO order_items(order_id,product_id,vendor_id,qty,price,status) VALUES
(1,1,4,1,2500.00,'delivered'),(1,6,5,1,3200.00,'delivered'),(1,11,2,1,1200.00,'delivered'),
(2,3,4,1,38000.00,'delivered'),(3,2,4,1,4200.00,'shipped'),(3,20,2,1,350.00,'shipped'),
(4,26,2,1,9500.00,'shipped'),(4,7,5,1,2800.00,'pending'),(4,15,2,1,450.00,'pending'),(4,25,2,1,900.00,'pending'),
(5,18,2,1,650.00,'pending'),(5,9,5,1,1900.00,'pending');
