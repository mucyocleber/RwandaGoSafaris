-- Tourism Feedback System Tables

-- Main feedback table with rating
CREATE TABLE IF NOT EXISTS tblfeedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  rating INT DEFAULT 5,
  experience_type VARCHAR(50),
  message TEXT NOT NULL,
  likes INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Replies to feedback
CREATE TABLE IF NOT EXISTS tblfeedback_replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  feedback_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  reply TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (feedback_id) REFERENCES tblfeedback(id) ON DELETE CASCADE
);

-- Like tracking (prevent duplicates)
CREATE TABLE IF NOT EXISTS tblfeedback_likes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  feedback_id INT NOT NULL,
  user_ip VARCHAR(45) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_like (feedback_id, user_ip),
  FOREIGN KEY (feedback_id) REFERENCES tblfeedback(id) ON DELETE CASCADE
);
