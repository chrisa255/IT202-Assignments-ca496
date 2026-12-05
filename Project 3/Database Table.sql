CREATE TABLE Chat (
    Name VARCHAR(15) PRIMARY KEY,
    Password VARCHAR(15),
    ChatText TEXT
);

INSERT INTO Chat (Name, Password, ChatText)
VALUES
('Peter', '1001', ''),
('Mike', '1002', ''),
('Phil', '1003', ''),
('Tony', '1004', ''),
('Steve', '1005', '');

SELECT * FROM Chat;