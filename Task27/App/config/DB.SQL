
-- =====================================
-- 1. USERS TABLE
-- =====================================

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =====================================
-- 2. MENU CATEGORIES TABLE
-- =====================================

CREATE TABLE menu_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);


-- =====================================
-- 3. MENU ITEMS TABLE
-- =====================================

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    name VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (category_id)
        REFERENCES menu_categories(id)
);


-- =====================================
-- 4. BOOKINGS TABLE
-- =====================================

CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    email VARCHAR(150) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    number_of_persons INT NOT NULL,
    booking_datetime DATETIME NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled')
        DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);


-- =====================================
-- 5. CART ITEMS TABLE
-- =====================================

CREATE TABLE cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    menu_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (menu_id)
        REFERENCES menu_items(id)
        ON DELETE CASCADE,

    UNIQUE (user_id, menu_id),

    CHECK (quantity >= 1)
);


-- =====================================
-- 6. TESTIMONIALS TABLE
-- =====================================

CREATE TABLE testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    customer_image VARCHAR(255),
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);


-- =====================================
-- 7. SLIDERS TABLE
-- =====================================

CREATE TABLE sliders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL
);


-- =====================================
-- 8. OFFERS TABLE
-- =====================================

CREATE TABLE offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    offer VARCHAR(255) NOT NULL
);


-- =====================================
-- 9. ABOUT SECTIONS TABLE
-- =====================================

CREATE TABLE about_sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);

-- =====================================
-- 1. MENU CATEGORIES
-- =====================================

INSERT INTO menu_categories (name) VALUES
('Burger'),
('Pizza'),
('Pasta'),
('Fries');


-- =====================================
-- 2. MENU ITEMS
-- =====================================

INSERT INTO menu_items
(category_id, image, name, content, price)
VALUES

-- Burger
(1, 'uploads/menu/burger1.jpg',
 'Classic Burger', 'Beef, lettuce, tomato and cheese', 5.50),

(1, 'uploads/menu/burger2.jpg',
 'Cheese Burger', 'Beef patty with cheddar cheese', 6.00),

-- Pizza
(2, 'uploads/menu/pizza1.jpg',
 'Margherita Pizza', 'Tomato sauce, mozzarella and basil', 7.00),

(2, 'uploads/menu/pizza2.jpg',
 'Pepperoni Pizza', 'Mozzarella cheese and pepperoni', 8.50),

-- Pasta
(3, 'uploads/menu/pasta1.jpg',
 'Alfredo Pasta', 'Creamy sauce with parmesan cheese', 6.50),

(3, 'uploads/menu/pasta2.jpg',
 'Chicken Pasta', 'Pasta with grilled chicken', 7.00),

-- Fries
(4, 'uploads/menu/fries1.jpg',
 'Classic Fries', 'Crispy golden potato fries', 2.50),

(4, 'uploads/menu/fries2.jpg',
 'Cheese Fries', 'French fries topped with cheese', 3.50);


-- =====================================
-- 3. SLIDERS
-- =====================================

INSERT INTO sliders (image, title) VALUES
('uploads/sliders/slide1.jpg',
 'Delicious Food Every Day'),

('uploads/sliders/slide2.jpg',
 'Fresh Ingredients, Amazing Taste'),

('uploads/sliders/slide3.jpg',
 'Enjoy Your Favorite Meals');


-- =====================================
-- 4. OFFERS
-- =====================================

INSERT INTO offers (image, title, offer) VALUES
('uploads/offers/offer1.jpg',
 'Family Meal', '20% OFF'),

('uploads/offers/offer2.jpg',
 'Special Burger', '30% OFF');


-- =====================================
-- 5. ABOUT SECTIONS
-- =====================================

INSERT INTO about_sections
(image, title, description)
VALUES
(
    'uploads/about/about.jpg',
    'About Clever Mind POB',
    'We provide delicious meals prepared with fresh ingredients and passion. Our goal is to deliver an unforgettable dining experience.'
);


-- =====================================
-- 6. TESTIMONIALS
-- =====================================

INSERT INTO testimonials
(customer_name, customer_image, description)
VALUES

('Ahmed Ali', 'uploads/testimonials/ahmed.jpg',
 'Amazing food and excellent service!'),

('Sara Mohammad', 'uploads/testimonials/sara.jpg',
 'The food was delicious and the atmosphere was wonderful.'),

('Omar Khaled', 'uploads/testimonials/omar.jpg',
 'One of the best restaurants. Highly recommended!');


-- =====================================
-- 7. USERS (DEMO DATA)
-- =====================================

-- Demo passwords must be hashed in the application.
-- These are placeholders, not real login credentials.

INSERT INTO users
(name, phone_number,email, password, address)
VALUES

('Ahmed Ali', '0791111111','ahmed@example.com', 'DEMO_HASH_1', 'Amman'),

('Mohammad Saleh', '0792222222','ahmed123@example.com','DEMO_HASH_2', 'Zarqa');


-- =====================================
-- 8. BOOKINGS
-- =====================================

INSERT INTO bookings
(user_id, email, full_name, phone_number,
 number_of_persons, booking_datetime, status)
VALUES

(1, 'ahmed@example.com', 'Ahmed Ali',
 '0791111111', 4, '2026-12-20 19:00:00', 'pending'),

(2, 'mohammad@example.com', 'Mohammad Saleh',
 '0792222222', 2, '2026-12-21 20:00:00', 'confirmed');


-- =====================================
-- 9. CART ITEMS
-- =====================================

INSERT INTO cart_items
(user_id, menu_id, quantity)
VALUES

(1, 1, 2),
(1, 3, 1),
(2, 5, 3);
