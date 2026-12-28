CREATE TABLE pages (
    name               VARCHAR(64)  NOT NULL PRIMARY KEY,
    draft              JSON         NOT NULL,
    version            INT UNSIGNED NOT NULL DEFAULT 1,
    published_revision INT UNSIGNED NULL,
    updated_at         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_by         INT UNSIGNED NULL,
    CONSTRAINT pages_updated_by FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
