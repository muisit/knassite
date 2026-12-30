CREATE TABLE news_photo_links (
    news_id  VARCHAR(64)  NOT NULL PRIMARY KEY,
    media_id INT UNSIGNED NOT NULL,
    manual   TINYINT(1)   NOT NULL DEFAULT 0,
    CONSTRAINT news_photo_links_media FOREIGN KEY (media_id) REFERENCES media (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
