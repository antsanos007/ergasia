ALTER TABLE users ADD CONSTRAINT unique_users_email UNIQUE (email);

ALTER TABLE books 

CREATE UNIQUE INDEX idx_books_isbn ON books(isbn);
