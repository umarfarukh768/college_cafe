-- =============================================
--  Campus Brew - College Cafe Database Setup
--  Run this in phpMyAdmin or MySQL command line
-- =============================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS campus_cafe;
USE campus_cafe;

-- Step 2: Orders table
CREATE TABLE IF NOT EXISTS orders (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  student_name  VARCHAR(100)   NOT NULL,
  roll_no       VARCHAR(30)    NOT NULL,
  phone         VARCHAR(15)    NOT NULL,
  item_name     VARCHAR(100)   NOT NULL,
  quantity      INT            NOT NULL DEFAULT 1,
  total_price   DECIMAL(8,2)   NOT NULL DEFAULT 0.00,
  special_notes TEXT,
  status        ENUM('Pending','Completed','Cancelled') DEFAULT 'Pending',
  order_date    DATETIME       DEFAULT CURRENT_TIMESTAMP
);

-- Step 3: Feedback / Contact messages table
CREATE TABLE IF NOT EXISTS feedback (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100)   NOT NULL,
  email         VARCHAR(100)   NOT NULL,
  message       TEXT           NOT NULL,
  submitted_at  DATETIME       DEFAULT CURRENT_TIMESTAMP
);

-- Step 4: (Optional) Insert sample orders for testing
INSERT INTO orders (student_name, roll_no, phone, item_name, quantity, total_price, special_notes, status) VALUES
('Rahul Sharma',  'CS2021001', '9876543210', 'Masala Chai',   2, 40.00,  'Less sugar',      'Pending'),
('Priya Patel',   'EC2022034', '8765432109', 'Cold Coffee',   1, 50.00,  '',                'Completed'),
('Amit Kumar',    'ME2023012', '7654321098', 'Veg Sandwich',  2, 80.00,  'No onion please', 'Pending'),
('Sneha Singh',   'CS2021019', '9988776655', 'Maggi Noodles', 1, 35.00,  'Extra spicy',     'Completed'),
('Rohan Verma',   'IT2022045', '9123456780', 'Paneer Burger', 1, 60.00,  '',                'Pending');

-- Step 5: Sample feedback
INSERT INTO feedback (name, email, message) VALUES
('Neha Gupta', 'neha@college.edu', 'Great service! The samosas are amazing.'),
('Vikram Das', 'vikram@college.edu', 'Please add more South Indian items.');

-- Done! Your database is ready.
SELECT 'Database setup complete!' AS message;
