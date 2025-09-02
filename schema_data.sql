DROP TABLE IF EXISTS volunteer_event;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS volunteer;
DROP TABLE IF EXISTS organisation;
DROP TABLE IF EXISTS users;


CREATE TABLE organisation ( -- partner organisations
   org_id INT AUTO_INCREMENT PRIMARY KEY,
   org_name VARCHAR(100) NOT NULL,
   contact_name VARCHAR(100),
   contact_email VARCHAR(100),
   contact_phone VARCHAR(20)
);

CREATE TABLE volunteer (
    volunteer_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    dob DATE,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status ENUM('inactive','active') DEFAULT 'inactive',
    profile_picture VARCHAR(255) /*filename in subdirectory called volunteer_profiles.*/
);

CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    location VARCHAR(150),
    description TEXT,
    date DATE NOT NULL,
    org_id INT,
    FOREIGN KEY (org_id) REFERENCES organisation(org_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE users (
   user_id INT AUTO_INCREMENT PRIMARY KEY,
   username VARCHAR(50) NOT NULL UNIQUE,
   password VARCHAR(255) NOT NULL
);

CREATE TABLE volunteer_event (
    volunteer_id INT,
    event_id INT,
    PRIMARY KEY (volunteer_id, event_id),
    FOREIGN KEY (volunteer_id) REFERENCES volunteer(volunteer_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(event_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Note* Generator used to create fake records


-- Insert partner organisations
INSERT INTO organisation (org_name, contact_name, contact_email, contact_phone)
VALUES
    ('Helping Hands Australia', 'Sarah Thompson', 'sarah.thompson@hha.org.au', '0412 345 678'),
    ('Green Earth Initiative', 'Daniel Wright', 'daniel.wright@greenearth.org.au', '0423 987 654'),
    ('Food for All', 'Emily Chen', 'emily.chen@foodforall.org.au', '0401 234 567'),
    ('Community Care Network', 'Michael Johnson', 'm.johnson@ccn.org.au', '0434 876 543'),

    -- new data
    ('Food for Animal', 'Stacey Houston', 'euismod@aol.couk', '1-473-463-8853'),
    ('Blue Earth Initiative', 'Alex Williams', 'porttitor.tellus@aol.net', '1-576-313-1278'),
    ('Water for All', 'Acton Pittman', 'porttitor.tellus@protonmail.org', '1-616-260-5266'),
    ('Candy for All', 'Jayme Coleman', 'nec.leo@hotmail.com', '1-314-862-9461'),
    ('Chocolate for All', 'Sawyer Hicks', 'lectus.pede@icloud.ca', '1-238-651-7364'),
    ('Red Mars Initiative', 'Hilel Trevino', 'vel.venenatis@icloud.edu', '1-227-748-4714');
-- Insert volunteers (profile pictures just filenames in volunteer_profiles/)
INSERT INTO volunteer (first_name, last_name, dob, email, phone, status, profile_picture)
VALUES
    ('Amy', 'Williams', '1995-04-12', 'amy.williams@gmail.com', '0411 222 333', 'active', 'Lab03_Group02/volunteer_profiles/amy_williams.jpg'),
    ('Liam', 'Brown', '2000-09-21', 'liam.brown@gmail.com', '0422 111 444', 'inactive', 'volunteer_profiles/liam_brown.jpg'),
    ('Sophia', 'Nguyen', '1998-02-05', 'sophia.nguyen@gmail.com', '0433 555 666', 'active', 'volunteer_profiles/sophia_nguyen.png'),
    ('Ethan', 'Patel', '1992-07-19', 'ethan.patel@gmail.com', '0409 777 888', 'inactive', 'volunteer_profiles/ethan_patel.png'),
    ('Chloe', 'Smith', '2001-11-30', 'chloe.smith@gmail.com', '0410 999 000', 'active', 'volunteer_profiles/chloe_smith.jpg'),

    -- new data
    ('Emma', 'Johnson', '1998-05-12', 'emma.johnson@outlook.com', '0421 888 111', 'active', 'volunteer_profiles/emma_johnson.jpg'),
    ('Liam', 'Williams', '2000-09-25', 'liam.williams@protonmail.com', '0432 777 222', 'inactive', 'volunteer_profiles/liam_williams.jpg'),
    ('Olivia', 'Brown', '1997-03-18', 'olivia.brown@yahoo.com', '0443 666 333', 'active', 'volunteer_profiles/olivia_brown.jpg'),
    ('Noah', 'Jones', '2002-07-04', 'noah.jones@gmail.com', '0454 555 444', 'active', 'volunteer_profiles/noah_jones.jpg'),
    ('Ava', 'Garcia', '1999-11-10', 'ava.garcia@icloud.com', '0465 444 555', 'inactive', 'volunteer_profiles/ava_garcia.jpg');


-- Insert sample events
INSERT INTO events (title, location, description, date, org_id)
VALUES
    ('Community Clean-Up Day', 'Central Park, Sydney',
     'Join us for a day of cleaning and restoring our community park.',
     '2025-09-15', 2), -- Green Earth Initiative

    ('Food Drive for Families', 'Town Hall, Melbourne',
     'Help us collect and distribute food supplies to families in need.',
     '2025-10-05', 3), -- Food for All

    ('Charity Fun Run', 'Botanic Gardens, Brisbane',
     '5km fun run to raise funds for health and wellness programs.',
     '2025-11-01', 1); -- Helping Hands Australia

-- Insert sample users
INSERT INTO users (username, password)
VALUES
    ('amy_w', 'password123'),
    ('liam_b', 'hunter2'),
    ('sophia_n', 's0ph!aPass'),
    ('chloe_s', 'chloeSecure'),

    -- new data
    ('Colton Cabrera', 'XVN55AOJ1XX'),
    ('Quintessa Silva', 'SWC42LVJ9TM'),
    ('Kaitlin Clements', 'FXR12WPX4AZ'),
    ('Tate Wallace', 'SEB63DQO4LY'),
    ('Roth Holmes', 'PCM35UKT2LA'),
    ( 'Jennifer Peck', 'SEW88SKS0XB');
-- Sample data (who signed up for which event)
INSERT INTO volunteer_event (volunteer_id, event_id)
VALUES
    (1, 1), -- Amy Williams → Community Clean-Up Day
    (3, 2), -- Sophia Nguyen → Food Drive
    (5, 3), -- Chloe Smith → Charity Fun Run
    (2, 1), -- Liam Brown → Community Clean-Up Day
    (4, 4); -- Ethan Patel → Volunteer Training