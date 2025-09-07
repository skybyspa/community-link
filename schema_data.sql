DROP TABLE IF EXISTS volunteer_event;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS volunteers;
DROP TABLE IF EXISTS organisations;
DROP TABLE IF EXISTS messages;

-- Organisations table
CREATE TABLE organisations (
    -- Assumptions: The org id is a surrogate key, not an external identifier
                               org_id INT AUTO_INCREMENT PRIMARY KEY,
                               org_name VARCHAR(100) NOT NULL,
                               contact_name VARCHAR(100),
                               contact_email VARCHAR(100),
                               contact_phone VARCHAR(20)
);

-- Volunteers table
CREATE TABLE volunteers (
                            volunteer_id INT AUTO_INCREMENT PRIMARY KEY,
                            full_name VARCHAR(100) NOT NULL,
                            email VARCHAR(100) NOT NULL,
                            phone VARCHAR(20),
                            skills TEXT,
                            profile_picture VARCHAR(255),
                            status ENUM('inactive','active') DEFAULT 'inactive'
);

-- Events table
CREATE TABLE events (
                        event_id INT AUTO_INCREMENT PRIMARY KEY,
                        title VARCHAR(150) NOT NULL,
                        location VARCHAR(150),
                        description TEXT,
                        date DATE NOT NULL,
                        org_id INT
);

-- Users table
CREATE TABLE users (
                       user_id INT AUTO_INCREMENT PRIMARY KEY,
                       username VARCHAR(50) NOT NULL,
                       password VARCHAR(255) NOT NULL,
                       role ENUM('volunteer','admin') DEFAULT 'volunteer',
                       volunteer_id INT
);

-- Volunteer_Event table (junction table)
CREATE TABLE volunteer_event (
                                 volunteer_id INT,
                                 event_id INT,
                                 PRIMARY KEY (volunteer_id, event_id)
);

CREATE TABLE messages (
                          message_id           INT AUTO_INCREMENT PRIMARY KEY,
                          full_name    VARCHAR(100) NOT NULL ,
                          email        VARCHAR(255) NOT NULL,
                          phone        VARCHAR(50) NOT NULL ,
                          message      TEXT         NOT NULL,
                          replied      ENUM('Not replied', 'Replied')   NOT NULL DEFAULT 'Not replied'
);




-- Foreign keys
ALTER TABLE events
    ADD CONSTRAINT fk_events_org
        FOREIGN KEY (org_id) REFERENCES organisations(org_id)
            ON DELETE CASCADE
            ON UPDATE CASCADE;

ALTER TABLE volunteer_event
    ADD CONSTRAINT fk_volunteer_event_volunteer
        FOREIGN KEY (volunteer_id) REFERENCES volunteers(volunteer_id)
            ON DELETE CASCADE
            ON UPDATE CASCADE;

ALTER TABLE volunteer_event
    ADD CONSTRAINT fk_volunteer_event_event
        FOREIGN KEY (event_id) REFERENCES events(event_id)
            ON DELETE CASCADE
            ON UPDATE CASCADE;


ALTER TABLE users
    ADD CONSTRAINT fk_users_volunteers
        FOREIGN KEY (volunteer_id) REFERENCES volunteers(volunteer_id)
            ON DELETE CASCADE
            ON UPDATE CASCADE;

-- *NOTE generator was used to create fake records

-- Organisations
INSERT INTO organisations (org_name, contact_name, contact_email, contact_phone)
VALUES
    ('Helping Hands Australia', 'Sarah Thompson', 'sarah.thompson@hha.org.au', '0412 345 678'),
    ('Green Earth Initiative', 'Daniel Wright', 'daniel.wright@greenearth.org.au', '0423 987 654'),
    ('Food for All', 'Emily Chen', 'emily.chen@foodforall.org.au', '0401 234 567'),
    ('Community Care Network', 'Michael Johnson', 'm.johnson@ccn.org.au', '0434 876 543'),
    ('Food for Animal', 'Stacey Houston', 'euismod@aol.couk', '1-473-463-8853'),
    ('Blue Earth Initiative', 'Alex Williams', 'porttitor.tellus@aol.net', '1-576-313-1278'),
    ('Water for All', 'Acton Pittman', 'porttitor.tellus@protonmail.org', '1-616-260-5266'),
    ('Candy for All', 'Jayme Coleman', 'nec.leo@hotmail.com', '1-314-862-9461'),
    ('Chocolate for All', 'Sawyer Hicks', 'lectus.pede@icloud.ca', '1-238-651-7364'),
    ('Red Mars Initiative', 'Hilel Trevino', 'vel.venenatis@icloud.edu', '1-227-748-4714'),
    ('Sunrise Volunteers', 'Tara McKenzie', 'tara.m@sunrise.org', '0491 222 333'),
    ('Ocean Protectors', 'James Lee', 'j.lee@oceanprotect.org', '0472 111 555');

-- Volunteers
INSERT INTO volunteers (full_name, email, phone, skills, status, profile_picture)
VALUES
    ('Amy Williams', 'amy.williams@gmail.com', '0411 222 333', 'First Aid, Event Planning', 'active', 'amy_williams.jpg'),
    ('Liam Boston', 'liam.boston@gmail.com', '0422 111 444', 'Fundraising, Communication', 'inactive', 'liam_boston.jpg'),
    ('Sophia Nguyen', 'sophia.nguyen@gmail.com', '0433 555 666', 'Cooking, Logistics', 'active', 'sophia_nguyen.jpg'),
    ('Ethan Patel', 'ethan.patel@gmail.com', '0409 777 888', 'Photography, Social Media', 'inactive', 'ethan_patel.jpg'),
    ('Chloe Smitha', 'chloe.smitha@gmail.com', '0410 999 000', 'Teaching, Mentoring', 'active', 'chloe_smitha.jpg'),
    ('Emma Johnson', 'emma.johnson@outlook.com', '0421 888 111', 'Public Speaking, Outreach', 'active', 'emma_johnson.jpg'),
    ('Liam Williams', 'liam.williams@protonmail.com', '0432 777 222', 'Cooking, Driving', 'inactive', 'liam_williams.jpg'),
    ('Olivia Brown', 'olivia.brown@yahoo.com', '0443 666 333', 'Animal Care, Gardening', 'active', 'olivia_brown.jpg'),
    ('Noah Jones', 'noah.jones@gmail.com', '0454 555 444', 'Event Setup, Cleaning', 'active', 'noah_jones.jpg'),
    ('Ava Garcia', 'ava.garcia@icloud.com', '0465 444 555', 'Fundraising, Catering', 'inactive', 'ava_garcia.jpg'),
    ('Isabella Lopez', 'isabella.lopez@gmail.com', '0476 123 456', 'IT Support, Data Entry', 'active', 'isabella_lopez.jpg'),
    ('Mason Clark', 'mason.clark@hotmail.com', '0487 234 567', 'Logistics, Driving', 'active', 'mason_clark.jpg');

-- Events
INSERT INTO events (title, location, description, date, org_id)
VALUES
    ('Community Clean-Up Day', 'Central Park, Sydney', 'Cleaning and restoring the park.', '2025-09-15', 2),
    ('Food Drive for Families', 'Town Hall, Melbourne', 'Collect and distribute food supplies.', '2025-10-05', 3),
    ('Charity Fun Run', 'Botanic Gardens, Brisbane', '5km run for wellness programs.', '2025-11-01', 1),
    ('Volunteer Training Workshop', 'Online (Zoom)', 'Training new volunteers.', '2025-09-25', 4),
    ('Animal Shelter Day', 'Happy Paws Shelter, Adelaide', 'Helping with animal care.', '2025-10-12', 5),
    ('Tree Planting Drive', 'National Park, Canberra', 'Reforestation event.', '2025-10-20', 6),
    ('Water Awareness Campaign', 'Beachfront, Perth', 'Promoting water conservation.', '2025-10-28', 7),
    ('Candy for Kids', 'Community Hall, Hobart', 'Distributing sweets to children.', '2025-11-03', 8),
    ('Chocolate Fundraiser', 'Shopping Mall, Darwin', 'Selling chocolates to raise funds.', '2025-11-10', 9),
    ('Mars Awareness Seminar', 'Uni Auditorium, Sydney', 'Talks on Mars exploration.', '2025-11-15', 10),
    ('Sunrise Walkathon', 'Coastal Walk, Gold Coast', 'Morning walk fundraiser.', '2025-11-20', 11),
    ('Ocean Cleanup Dive', 'Great Barrier Reef', 'Underwater cleanup activity.', '2025-11-25', 12);

-- Users (password comes pre-hashed)
INSERT INTO users (username, password, role) VALUES
-- password: password123
('amy_w', 'password123', 'volunteer'),

-- password: hunter2
('liam_b', 'f52fbd32b2b3b86ff88ef6c490628285f482af15ddcb29541f94bcf526a3f6c7', 'volunteer'),

-- password: s0ph!aPass
('sophia_n', 'de3218f94cefd67edb569c9f1b2dbf1632c3d421193537d9cc788e505757f52b', 'volunteer'),

-- password: chloeSecure
('chloe_s', '98e462a8ef7e8a574f3eea9c06a4c106e8a9437eb6365f4157ab02b8ecf8d146', 'volunteer'),

-- password: emmaPass!
('emma_j', 'effb733c441e6af11dd26ec18954a356992cbf35305d6c90f2f9ab4d91b166f1', 'volunteer'),

-- password: liamPW2025
('liam_w', 'd27e1e34db2b6939d0f1c92c60a19a20829a1e069405eeb9f123eedcdebb208a', 'volunteer'),

-- password: oliviaSecure
('olivia_b', '4ec75d65e1eb2759c4c28ee924c85b0ecacbcdfc108d41ef573e66398b836d5f', 'volunteer'),

-- password: noahStrong
('noah_j', 'fd2c7fa0dc1e8c71e91a57359f650b77ee9c8b3c7982d8d85d7b2bdf01fcb29f', 'volunteer'),

-- password: avaPass#1
('ava_g', 'b64b3b8c5df4ef05375cd20269ac4704796d4935c5d7a9c358141a373e58b063', 'volunteer'),

-- password: isaSafe2025
('isabella_l', 'd00c11b7db63d2c8fcb430e5052588c588f235c05d6f064be9e5ef891bcf1e56', 'volunteer'),

-- password: masonPW@123
('mason_c', '19007d842b3c49f93a859a50785040b82c6e94d462df2f7ae48ad3fc5f5a565c', 'volunteer'),

-- password: superSecure!  (this one is the admin)
('volunteer_admin', '05d0c2f86ff007a06591cfedffdecc2cc2b24ef2228e91a09efae6ce238df0e8', 'admin');


-- Volunteer_Event
INSERT INTO volunteer_event (volunteer_id, event_id)
VALUES
    (1, 1),  -- Amy → Clean-Up
    (2, 1),  -- Liam → Clean-Up
    (3, 2),  -- Sophia → Food Drive
    (4, 4),  -- Ethan → Training
    (5, 3),  -- Chloe → Fun Run
    (6, 5),  -- Emma → Animal Shelter
    (7, 6),  -- Liam W → Tree Planting
    (8, 7),  -- Olivia → Water Awareness
    (9, 8),  -- Noah → Candy for Kids
    (10, 9), -- Ava → Chocolate Fundraiser
    (11, 10), -- Isabella → Mars Seminar
    (12, 12); -- Mason → Ocean Cleanup

INSERT INTO messages (full_name, email, phone, message, replied)
VALUES
    (Amy Williams, Amy_Williams@gmail.com, 0412345678, 'Hi', 'Not replied'),
    (James Williams, James_Williams@gmail.com, 0412345678, 'Hello', 'Not replied'),
    (Alex Williams, Alex@gmail.com, 0412345678, 'How are you', 'Not replied'),
    (Bob Williams, Bob@gmail.com, 0413445678, 'Hi', 'Not replied'),
    (Jack Williams, Jack@gmail.com, 0412345678, 'Hello', 'Not replied'),
    (Cindy Williams, Cindy@gmail.com, 0567345678, 'How are you', 'Not replied'),
    (Steve Williams, Steve@gmail.com, 0412345678, 'All good', 'Not replied'),
    (Ray Williams, Ray@gmail.com, 0412367878, 'Hi', 'Not replied'),
    (Tom Williams, Tom@gmail.com, 0789345678, 'Hi', 'Not replied');