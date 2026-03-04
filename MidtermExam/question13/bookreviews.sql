CREATE TABLE bookreviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reviewername VARCHAR(50) NOT NULL,
  book VARCHAR(100) NOT NULL,
  authorlname VARCHAR(50) NOT NULL,
  authorfname VARCHAR(50) NOT NULL,
  datepublished VARCHAR(4) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);