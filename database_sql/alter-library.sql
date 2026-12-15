ALTER TABLE users ADD CONSTRAINT unique_users_email UNIQUE (email);

CREATE UNIQUE INDEX idx_books_isbn ON books(isbn);
