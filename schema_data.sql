DROP DATABASE IF EXISTS community_link;
CREATE DATABASE community_link;
USE community_link;

DROP TABLE IF EXISTS organisation;
DROP TABLE IF EXISTS volunteer;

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
    profile_picture VARCHAR(255) --filename in subdirectory called volunteer_profiles.
);

-- Note* Generator used to create fake records

-- Insert partner organisations
INSERT INTO organisation (org_name, contact_name, contact_email, contact_phone)
VALUES
    ('Helping Hands Australia', 'Sarah Thompson', 'sarah.thompson@hha.org.au', '0412 345 678'),
    ('Green Earth Initiative', 'Daniel Wright', 'daniel.wright@greenearth.org.au', '0423 987 654'),
    ('Food for All', 'Emily Chen', 'emily.chen@foodforall.org.au', '0401 234 567'),
    ('Community Care Network', 'Michael Johnson', 'm.johnson@ccn.org.au', '0434 876 543');

-- Insert volunteers (profile pictures just filenames in volunteer_profiles/)
INSERT INTO volunteer (first_name, last_name, dob, email, phone, status, profile_picture)
VALUES
    ('Amy', 'Williams', '1995-04-12', 'amy.williams@gmail.com', '0411 222 333', 'active', 'Lab03_Group02/volunteer_profiles/amy_williams.jpg'),
    ('Liam', 'Brown', '2000-09-21', 'liam.brown@gmail.com', '0422 111 444', 'inactive', 'volunteer_profiles/liam_brown.jpg'),
    ('Sophia', 'Nguyen', '1998-02-05', 'sophia.nguyen@gmail.com', '0433 555 666', 'active', 'volunteer_profiles/sophia_nguyen.png'),
    ('Ethan', 'Patel', '1992-07-19', 'ethan.patel@gmail.com', '0409 777 888', 'inactive', 'volunteer_profiles/ethan_patel.png'),
    ('Chloe', 'Smith', '2001-11-30', 'chloe.smith@gmail.com', '0410 999 000', 'active', 'volunteer_profiles/chloe_smith.jpg');
