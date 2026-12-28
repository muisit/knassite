CREATE TABLE media (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    path       VARCHAR(190) NOT NULL,
    kind       VARCHAR(8)   NOT NULL,
    title      VARCHAR(150) NOT NULL,
    alt        VARCHAR(250) NOT NULL DEFAULT '',
    credit     VARCHAR(100) NOT NULL DEFAULT '',
    size       INT UNSIGNED NOT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    UNIQUE KEY media_path (path),
    CONSTRAINT media_created_by FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
