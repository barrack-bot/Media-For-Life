-- Add podcast views table to track unique views per IP
CREATE TABLE IF NOT EXISTS podcast_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    podcast_id INT NOT NULL,
    user_ip VARCHAR(45) NOT NULL,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    viewed_date DATE GENERATED ALWAYS AS (DATE(viewed_at)) STORED,
    UNIQUE KEY unique_view (podcast_id, user_ip, viewed_date),
    FOREIGN KEY (podcast_id) REFERENCES podcasts(id) ON DELETE CASCADE
);