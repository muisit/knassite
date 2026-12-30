CREATE TABLE media_categories (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    parent_id INT UNSIGNED NULL,
    name      VARCHAR(80)  NOT NULL,
    mark      VARCHAR(12)  NULL,
    UNIQUE KEY media_categories_mark (mark),
    CONSTRAINT media_categories_parent FOREIGN KEY (parent_id) REFERENCES media_categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
