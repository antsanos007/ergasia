CREATE DATABASE MyLibrary;

USE MyLibrary;

CREATE TABLE roles (
    id int PRIMARY KEY AUTO_INCREMENT,
    role_name varchar(50) NOT NULL,
    role_label varchar(50) NOT NULL
);

CREATE TABLE users (
    id int PRIMARY KEY AUTO_INCREMENT,
    username varchar(255) NOT NULL,
    email varchar(255) NOT NULL,
    password varchar(255) NOT NULL,
    role_id int,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE books (
    id int PRIMARY KEY AUTO_INCREMENT,
    isbn varchar(50) NOT NULL,
    title varchar(500) NOT NULL,
    author varchar(255) NOT NULL,
    publisher varchar(255) NOT NULL,
    publication_year int NOT NULL,
    category varchar(100) NOT NULL,
    description TEXT NULL
);

CREATE TABLE reservations (
    id int PRIMARY KEY AUTO_INCREMENT,
    requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_id int NOT NULL,
    book_id int NOT NULL,
    status ENUM( 'pending', 'cancelled', 'completed') NOT NULL DEFAULT 'pending',
    updated_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

CREATE TABLE loans (
    id int PRIMARY KEY AUTO_INCREMENT,
    loaned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_id int NOT NULL,
    book_id int NOT NULL,
    due_date DATETIME NOT NULL,
    returned_at DATETIME NULL,
    reservation_id int NULL,
    updated_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users (id),
    FOREIGN KEY (book_id) REFERENCES books (id),
    FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);


