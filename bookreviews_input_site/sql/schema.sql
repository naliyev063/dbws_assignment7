-- Safety first: create a dedicated schema
CREATE DATABASE IF NOT EXISTS bookreviews CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE bookreviews;


CREATE TABLE users (
  user_id        BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  email          VARCHAR(254) NOT NULL UNIQUE,
  username       VARCHAR(50)  NOT NULL UNIQUE,
  password_hash  VARCHAR(255) NOT NULL,
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE readers (
  user_id BIGINT UNSIGNED PRIMARY KEY,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE authors (
  user_id BIGINT UNSIGNED PRIMARY KEY,
  pen_name VARCHAR(100),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE moderators (
  user_id BIGINT UNSIGNED PRIMARY KEY,
  mod_since DATE,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE genres (
  genre_id   INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  name       VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;


CREATE TABLE fiction_genres (
  genre_id  INT UNSIGNED PRIMARY KEY,
  subgenre  VARCHAR(80),
  FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE nonfiction_genres (
  genre_id  INT UNSIGNED PRIMARY KEY,
  domain    VARCHAR(80),
  FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE books (
  book_id        BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  title          VARCHAR(255) NOT NULL,
  isbn13         CHAR(13) UNIQUE,
  published_year SMALLINT,
  genre_id       INT UNSIGNED,
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_books_genre FOREIGN KEY (genre_id) REFERENCES genres(genre_id)
    ON DELETE SET NULL
) ENGINE=InnoDB;


CREATE TABLE book_authors (
  book_id  BIGINT UNSIGNED NOT NULL,
  author_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (book_id, author_id),
  FOREIGN KEY (book_id)  REFERENCES books(book_id)   ON DELETE CASCADE,
  FOREIGN KEY (author_id) REFERENCES authors(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE reviews (
  review_id   BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  user_id     BIGINT UNSIGNED NOT NULL,
  book_id     BIGINT UNSIGNED NOT NULL,
  rating      TINYINT NOT NULL,
  body        TEXT,
  is_hidden   BOOLEAN NOT NULL DEFAULT FALSE,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_rating_range CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT uq_user_book_one_review UNIQUE (user_id, book_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE standard_reviews (
  review_id BIGINT UNSIGNED PRIMARY KEY,
  FOREIGN KEY (review_id) REFERENCES reviews(review_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE editorial_reviews (
  review_id    BIGINT UNSIGNED PRIMARY KEY,
  editor_notes VARCHAR(255),
  FOREIGN KEY (review_id) REFERENCES reviews(review_id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE favorites (
  user_id BIGINT UNSIGNED NOT NULL,
  book_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, book_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE moderation_actions (
  action_id    BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  moderator_id BIGINT UNSIGNED NOT NULL,
  review_id    BIGINT UNSIGNED NOT NULL,
  action       ENUM('hide','unhide') NOT NULL,
  reason       VARCHAR(255),
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (moderator_id) REFERENCES moderators(user_id) ON DELETE CASCADE,
  FOREIGN KEY (review_id)    REFERENCES reviews(review_id)    ON DELETE CASCADE
) ENGINE=InnoDB;

DELIMITER //
CREATE TRIGGER tr_moderation_apply
AFTER INSERT ON moderation_actions
FOR EACH ROW
BEGIN
  IF NEW.action = 'hide' THEN
    UPDATE reviews SET is_hidden = TRUE WHERE review_id = NEW.review_id;
  ELSEIF NEW.action = 'unhide' THEN
    UPDATE reviews SET is_hidden = FALSE WHERE review_id = NEW.review_id;
  END IF;
END//
DELIMITER ;


CREATE TABLE notifications (
  notification_id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  user_id         BIGINT UNSIGNED NOT NULL,
  type            ENUM('new_review','moderation') NOT NULL,
  payload         JSON,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE new_review_notifications (
  notification_id BIGINT UNSIGNED PRIMARY KEY,
  review_id       BIGINT UNSIGNED NOT NULL,
  FOREIGN KEY (notification_id) REFERENCES notifications(notification_id) ON DELETE CASCADE,
  FOREIGN KEY (review_id)       REFERENCES reviews(review_id)           ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE moderation_notifications (
  notification_id BIGINT UNSIGNED PRIMARY KEY,
  review_id       BIGINT UNSIGNED NOT NULL,
  action          ENUM('hide','unhide') NOT NULL,
  FOREIGN KEY (notification_id) REFERENCES notifications(notification_id) ON DELETE CASCADE,
  FOREIGN KEY (review_id)       REFERENCES reviews(review_id)           ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE OR REPLACE VIEW book_average_ratings AS
SELECT
  b.book_id,
  b.title,
  AVG(r.rating) AS avg_rating,
  COUNT(*)      AS review_count
FROM books b
JOIN reviews r ON r.book_id = b.book_id
WHERE r.is_hidden = FALSE
GROUP BY b.book_id, b.title;
