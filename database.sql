CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    copies INT NOT NULL
);

INSERT INTO books (title, author, category, copies) VALUES
('Tensura', 'Fuse', 'Isekai', 23),
('H.P. Lovecraft', 'Phillips Lovecraft', 'Horror', 2),
('One Piece', 'Eichiro Oda', 'Adventure', 1000);
