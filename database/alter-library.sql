ALTER TABLE users ADD CONSTRAINT unique_users_email UNIQUE (email);

ALTER TABLE users ADD CONSTRAINT unique_users_username UNIQUE (username);

CREATE UNIQUE INDEX idx_books_isbn ON books(isbn);
 
