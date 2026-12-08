CREATE DATABASE IF NOT EXISTS wallies_burgers
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE wallies_burgers;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    surname VARCHAR(100) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(140) NOT NULL,
    description TEXT,
    category VARCHAR(70) NOT NULL DEFAULT 'Burgers',
    price DECIMAL(8,2) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(190) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    delivery_address TEXT NOT NULL,
    notes TEXT,
    subtotal DECIMAL(9,2) NOT NULL,
    delivery_fee DECIMAL(8,2) NOT NULL DEFAULT 2.00,
    total DECIMAL(9,2) NOT NULL,
    status ENUM('pending', 'preparing', 'ready', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX index_orders_user (user_id),
    INDEX index_orders_status (status),
    CONSTRAINT orders_user_id_fk
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED DEFAULT NULL,
    product_name VARCHAR(140) NOT NULL,
    unit_price DECIMAL(8,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    line_total DECIMAL(9,2) NOT NULL,
    CONSTRAINT order_items_order_id_fk
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,
    CONSTRAINT order_items_product_id_fk
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO products
    (name, description, category, price, image_path, is_featured)
VALUES
    ('The Wallies Classic', 'Juicy beef patty, cheddar, lettuce, tomato and our house sauce.', 'Burgers', 7.50, 'https://images.unsplash.com/photo-1703219338500-90f646e60c1b?auto=format&fit=crop&w=1200&q=85', 1),
    ('Double Trouble', 'Two beef patties, double cheese, pickles and smoky sauce.', 'Burgers', 9.90, 'https://images.unsplash.com/photo-1561758033-d89a9ad46330?auto=format&fit=crop&w=1200&q=85', 1),
    ('Crispy Chicken Club', 'Crunchy chicken, fresh lettuce, slaw and creamy pepper mayo.', 'Chicken', 8.20, 'https://images.unsplash.com/photo-1703219342329-fce8488cf443?auto=format&fit=crop&w=1200&q=85', 1),
    ('BBQ Stack', 'Grilled beef, caramelised onion, cheddar and BBQ sauce.', 'Burgers', 8.90, 'https://images.unsplash.com/photo-1479388891567-3c137b61de97?auto=format&fit=crop&w=1200&q=85', 0),
    ('Hot Honey Chicken', 'Crispy chicken with a sweet heat glaze and crunchy slaw.', 'Chicken', 8.50, 'https://images.unsplash.com/photo-1671522635501-f03491b207e6?auto=format&fit=crop&w=1200&q=85', 0),
    ('Wallies Veggie', 'Grilled vegetable patty, tomato, lettuce and herb dressing.', 'Vegetarian', 7.20, 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?auto=format&fit=crop&w=1200&q=85', 0),
    ('Classic Fries', 'Golden fries with a little sea salt.', 'Sides', 2.50, 'https://images.unsplash.com/photo-1688978181542-87a886a16fbe?auto=format&fit=crop&w=1200&q=85', 0),
    ('Loaded Fries', 'Golden fries with cheese sauce, spring onion and house seasoning.', 'Sides', 4.50, 'https://images.unsplash.com/photo-1688978181542-87a886a16fbe?auto=format&fit=crop&w=1200&q=85', 0),
    ('Onion Rings', 'Crunchy onion rings with a side of dip.', 'Sides', 3.50, NULL, 0),
    ('Chocolate Shake', 'Thick chocolate milkshake, made for slow sips.', 'Drinks', 3.80, 'https://images.unsplash.com/photo-1595255673620-8b962c73ce8b?auto=format&fit=crop&w=1200&q=85', 0),
    ('Strawberry Shake', 'Creamy strawberry shake with a fruity finish.', 'Drinks', 3.80, 'https://images.unsplash.com/photo-1595255673620-8b962c73ce8b?auto=format&fit=crop&w=1200&q=85', 0),
    ('Apple Pie Bites', 'Warm little pastry bites with cinnamon sugar.', 'Desserts', 3.20, NULL, 0);
