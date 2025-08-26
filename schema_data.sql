DROP DATABASE IF EXISTS community_link;
CREATE DATABASE community_link;
USE community_link;

DROP TABLE IF EXISTS volunteer_event;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS volunteers;
DROP TABLE IF EXISTS organisations;
DROP TABLE IF EXISTS users;

CREATE TABLE organisations ( -- partner organisations
   org_id INT AUTO_INCREMENT PRIMARY KEY,
   org_name VARCHAR(100) NOT NULL,
   contact_name VARCHAR(100),
   contact_email VARCHAR(100),
   contact_phone VARCHAR(20)
);

CREATE TABLE volunteers (
    volunteer_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    dob DATE,
    email VARCHAR(100) NOT NULL UNIQUE ,
    phone VARCHAR(20),
    status ENUM('inactive','active') DEFAULT 'inactive',
    profile_picture VARCHAR(255) /*filename in subdirectory called volunteer_profiles.*/
);



CREATE TABLE users (
    user_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_name     VARCHAR(50)  NOT NULL UNIQUE,
    password       VARCHAR(50)  NOT NULL
);

CREATE TABLE events (
    event_id  INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(50) NOT NULL,
    location VARCHAR(50) NOT NULL,
    description VARCHAR(50) NOT NULL,
    date DATE NOT NULL,
    org_id INT NOT NULL
);


CREATE TABLE volunteer_event (
    event_id     INT NOT NULL,
    volunteer_id INT NOT NULL

);

alter table events
    add constraint organisation_events_fk foreign key ( org_id )
        references organisations ( org_id );

alter table volunteer_event
    add constraint events_fk foreign key ( event_id )
        references events ( event_id );

alter table volunteer_event
    add constraint volunteer_fk foreign key ( volunteer_id )
        references volunteers ( volunteer_id );

alter table volunteer_event add constraint volunteer_event_pk primary key ( event_id, volunteer_id );


-- Note* Generator used to create fake records

-- Insert partner organisations
INSERT INTO organisations (org_name, contact_name, contact_email, contact_phone)
VALUES
    ('Helping Hands Australia', 'Sarah Thompson', 'sarah.thompson@hha.org.au', '0412 345 678'),
    ('Green Earth Initiative', 'Daniel Wright', 'daniel.wright@greenearth.org.au', '0423 987 654'),
    ('Food for All', 'Emily Chen', 'emily.chen@foodforall.org.au', '0401 234 567'),
    ('Community Care Network', 'Michael Johnson', 'm.johnson@ccn.org.au', '0434 876 543'),
    ('Food for Animal', 'Stacey Houston', 'euismod@aol.couk', '1-473-463-8853'),
    ('Blue Earth Initiative', 'porttitor.tellus@aol.net', '1-576-313-1278'),
    ('Water for All', 'Acton Pittman', 'porttitor.tellus@protonmail.org', '1-616-260-5266'),
    ('Candy for All', 'Jayme Coleman', 'nec.leo@hotmail.com', '1-314-862-9461'),
    ('Chocolate for All', 'Sawyer Hicks', 'lectus.pede@icloud.ca', '1-238-651-7364'),
    ('Red Mars Initiative', 'Hilel Trevino', 'vel.venenatis@icloud.edu', '1-227-748-4714');

-- Insert volunteers (profile pictures just filenames in volunteer_profiles/)
INSERT INTO volunteers (first_name, last_name, dob, email, phone, status, profile_picture)
VALUES
    ('Amy', 'Williams', '1995-04-12', 'amy.williams@gmail.com', '0411 222 333', 'active', 'volunteer_profiles/amy_williams.jpg'),
    ('Liam', 'Brown', '2000-09-21', 'liam.brown@gmail.com', '0422 111 444', 'inactive', 'volunteer_profiles/liam_brown.jpg'),
    ('Sophia', 'Nguyen', '1998-02-05', 'sophia.nguyen@gmail.com', '0433 555 666', 'active', 'volunteer_profiles/sophia_nguyen.png'),
    ('Ethan', 'Patel', '1992-07-19', 'ethan.patel@gmail.com', '0409 777 888', 'inactive', 'volunteer_profiles/ethan_patel.png'),
    ('Chloe', 'Smith', '2001-11-30', 'chloe.smith@gmail.com', '0410 999 000', 'active', 'volunteer_profiles/chloe_smith.jpg'),

    ('Emma', 'Johnson', '1998-05-12', 'emma.johnson@outlook.com', '0421 888 111', 'active', 'volunteer_profiles/emma_johnson.jpg'),
    ('Liam', 'Williams', '2000-09-25', 'liam.williams@protonmail.com', '0432 777 222', 'inactive', 'volunteer_profiles/liam_williams.jpg'),
    ('Olivia', 'Brown', '1997-03-18', 'olivia.brown@yahoo.com', '0443 666 333', 'active', 'volunteer_profiles/olivia_brown.jpg'),
    ('Noah', 'Jones', '2002-07-04', 'noah.jones@gmail.com', '0454 555 444', 'active', 'volunteer_profiles/noah_jones.jpg'),
    ('Ava', 'Garcia', '1999-11-10', 'ava.garcia@icloud.com', '0465 444 555', 'inactive', 'volunteer_profiles/ava_garcia.jpg');

INSERT INTO users (user_name, password)
VALUES
    ('Burton Franco', 'QSW61WGM6QW'),
    ('Buckminster Justice', 'RSV48PPE1FB'),
    ( 'Buffy Griffith', 'IWQ82CWK4FO'),
    ('Allegra Mendoza', 'HTP15ORL6TZ'),
    ('Colton Cabrera', 'XVN55AOJ1XX'),
    ('Quintessa Silva', 'SWC42LVJ9TM'),
    ('Kaitlin Clements', 'FXR12WPX4AZ'),
    ('Tate Wallace', 'SEB63DQO4LY'),
    ('Roth Holmes', 'PCM35UKT2LA'),
    ( 'Jennifer Peck', 'SEW88SKS0XB');

INSERT INTO events (title, location, description, date, org_id)
VALUES
    (title1, Ap #924-4606 Gravida Rd, description1, 31/08/2025, 1),
    (title2, 501-1572 Laoreet Rd, description2, 31/08/2025, 2),
    (title3, 963-8562 Non Ave, description3, 31/08/2025, 3),
    (title4, 892-412 Urna Rd, description4, 31/08/2025, 4),
    (title5, Ap #924-4606 Gravida Rd, description5, 31/08/2025, 5),
    (title6, Ap #924-4606 Gravida Rd, description6, 31/08/2025, 6),
    (title7, 892-412 Urna Rd, description7, 31/08/2025, 5),
    (title8, Ap #924-4606 Gravida Rd, dscription8, 31/08/2025, 4),
    (title9, 892-412 Urna Rd, description9, 31/08/2025, 6),
    (title10, Ap #924-4606 Gravida Rd, description10, 31/08/2025, 6),
