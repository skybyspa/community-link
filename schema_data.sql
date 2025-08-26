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
    username     VARCHAR(50)  NOT NULL UNIQUE,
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
    ('Community Care Network', 'Michael Johnson', 'm.johnson@ccn.org.au', '0434 876 543');

-- Insert volunteers (profile pictures just filenames in volunteer_profiles/)
INSERT INTO volunteers (first_name, last_name, dob, email, phone, status, profile_picture)
VALUES
    ('Amy', 'Williams', '1995-04-12', 'amy.williams@gmail.com', '0411 222 333', 'active', 'Lab03_Group02/volunteer_profiles/amy_williams.jpg'),
    ('Liam', 'Brown', '2000-09-21', 'liam.brown@gmail.com', '0422 111 444', 'inactive', 'volunteer_profiles/liam_brown.jpg'),
    ('Sophia', 'Nguyen', '1998-02-05', 'sophia.nguyen@gmail.com', '0433 555 666', 'active', 'volunteer_profiles/sophia_nguyen.png'),
    ('Ethan', 'Patel', '1992-07-19', 'ethan.patel@gmail.com', '0409 777 888', 'inactive', 'volunteer_profiles/ethan_patel.png'),
    ('Chloe', 'Smith', '2001-11-30', 'chloe.smith@gmail.com', '0410 999 000', 'active', 'volunteer_profiles/chloe_smith.jpg');
