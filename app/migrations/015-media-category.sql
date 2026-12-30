ALTER TABLE media
    ADD category_id INT UNSIGNED NULL,
    ADD CONSTRAINT media_category FOREIGN KEY (category_id) REFERENCES media_categories (id) ON DELETE SET NULL
