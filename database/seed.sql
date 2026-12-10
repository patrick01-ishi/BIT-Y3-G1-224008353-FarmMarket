-- Seed data. All demo accounts use the password: Password123!
USE farm_market;
INSERT INTO users (username, email, password_hash, role) VALUES
('admin',   'admin@farmmarket.rw',   '$2b$10$5ni8vHJxXh0iTXh.L2cC6OMiPf.QCmRhMU//zPZpPzwTXcwxgBxRK', 'admin'),
('jean',    'jean@farmmarket.rw',    '$2b$10$5ni8vHJxXh0iTXh.L2cC6OMiPf.QCmRhMU//zPZpPzwTXcwxgBxRK', 'farmer'),
('mukamana','mukamana@farmmarket.rw','$2b$10$5ni8vHJxXh0iTXh.L2cC6OMiPf.QCmRhMU//zPZpPzwTXcwxgBxRK', 'farmer'),
('alice',   'alice@farmmarket.rw',   '$2b$10$5ni8vHJxXh0iTXh.L2cC6OMiPf.QCmRhMU//zPZpPzwTXcwxgBxRK', 'buyer'),
('bob',     'bob@farmmarket.rw',     '$2b$10$5ni8vHJxXh0iTXh.L2cC6OMiPf.QCmRhMU//zPZpPzwTXcwxgBxRK', 'buyer');

INSERT INTO farmers (full_name, phone, location, user_id) VALUES
('Jean Baptiste Nsengiyumva', '0788000001', 'Musanze', 2),
('Immaculee Mukamana',        '0788000002', 'Huye', 3);

INSERT INTO produce (farmer_id, name, quantity_kg, price_per_kg, available) VALUES
(1, 'Irish potatoes', 500.00, 350.00, 1),
(1, 'Carrots',        120.00, 500.00, 1),
(1, 'Cabbage',         80.00, 300.00, 1),
(2, 'Tomatoes',       200.00, 700.00, 1),
(2, 'Maize',          900.00, 400.00, 1),
(2, 'Beans',            0.00, 1100.00, 0);

INSERT INTO orders (produce_id, buyer_id, quantity_kg, total, status) VALUES
(1, 4, 50.00, 17500.00, 'Confirmed'),
(4, 4, 10.00,  7000.00, 'Pending'),
(5, 5, 100.00, 40000.00,'Delivered');

-- Orders 1 and 3 are already paid; order 2 (Pending) is unpaid so you can try "Pay now" as alice.
INSERT INTO payments (order_id, method, payer_phone, amount, reference, status) VALUES
(1, 'MTN MoMo',      '0788111111', 17500.00, 'FM-20261201-A1B2C3', 'Paid'),
(3, 'Airtel Money',  '0733222222', 40000.00, 'FM-20261201-D4E5F6', 'Paid');
