-- Add activities table for tracking admin notifications
CREATE TABLE IF NOT EXISTS activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL, -- ID of the user this notification belongs to
    type VARCHAR(50) NOT NULL, -- 'comment', 'subscriber', 'contact', 'post_like', etc.
    title VARCHAR(255) NOT NULL,
    description TEXT,
    related_id INT DEFAULT NULL, -- ID of related item (comment_id, subscriber_id, etc.)
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);