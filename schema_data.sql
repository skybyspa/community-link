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

-- Users (password comes should not be hashed)
INSERT INTO users (username, password, role, volunteer_id) VALUES
-- password: password123
('amy_w', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'volunteer', 1),

-- password: hunter2
('liam_b', 'f52fbd32b2b3b86ff88ef6c490628285f482af15ddcb29541f94bcf526a3f6c7', 'volunteer', 2),

-- password: s0ph!aPass
('sophia_n', '2226044238e00c60c89b8c6366e690b6a824ef57abf4d670893b8e2bf4725712', 'volunteer', 3),

-- password: chloeSecure
('chloe_s', 'e74382bad7345fd6fdce398941d8806b51112646a0b92f7ef28fd8cc61b34e15', 'volunteer', 4),

-- password: emmaPass!
('emma_j', '06a8138846c1983977aa29ed0281f5a6939c8ec700ee783d0b0474cecff03eea', 'volunteer',5),

-- password: liamPW2025
('liam_w', '5331ca8fb7f470675c7b8fae875800f8650a1b2617e2b10f0c4794d3e638012e', 'volunteer', 6),

-- password: oliviaSecure
('olivia_b', 'f0f0ecf2604d699112cb205aab8dc2894745eead3ec29ed621ecf31c24c33152', 'volunteer',7),

-- password: noahStrong
('noah_j', '0b871f09788f36b4e5a9d5799f79d2c7e1f52cd1cee08948c47a5c2991f88032', 'volunteer',8),

-- password: avaPass#1
('ava_g', '9ecab0769a95c82a9267f9d3f3aa647ea59b800f25a3f562769c37e7aebc73a9', 'volunteer',9),

-- password: isaSafe2025
('isabella_l', '5e768f1040cb2adcc89957c9d5d02f7cdf08060985d34fef0d66e48cfb635a99', 'volunteer',10),

-- password: masonPW@123
('mason_c', 'c05ba241351cbaab10fb477f43a7cbb1aa7f371a74bfdd9fc5a368b0c6858b9d', 'volunteer',11),

-- password: superSecure!  (this one is admin)
('volunteer_admin', '7b6a5780cc1e7a1c0a41e9bcc3ac72266871fbb03fd37c4df321892ed9d3b43b', 'admin',NULL);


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
