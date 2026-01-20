CREATE TABLE contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    phone VARCHAR(255),
    email VARCHAR(255),
    message VARCHAR(500)
);

$query = "INSERT INTO contact (name, email, phone,message) VALUES (?, ?, ?,?)";