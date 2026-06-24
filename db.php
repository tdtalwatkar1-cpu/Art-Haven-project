CREATE TABLE `dashboard_data` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `total_artist` INT,
  `unanswered_enquiries` INT,
  `answered_enquiries` INT,
  `total_art_type` INT,
  `total_art_medium` INT,
  `total_art_product` INT
);

INSERT INTO dashboard_data (total_artist, unanswered_enquiries, answered_enquiries, total_art_type, total_art_medium, total_art_product) 
VALUES (8, 1, 1, 7, 12, 4);
