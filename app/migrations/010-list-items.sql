CREATE TABLE list_items (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    list       VARCHAR(16)  NOT NULL,
    data       JSON         NOT NULL,
    visible    TINYINT(1)   NOT NULL DEFAULT 1,
    version    INT UNSIGNED NOT NULL DEFAULT 1,
    updated_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_by INT UNSIGNED NULL,
    KEY list_items_list (list, visible),
    CONSTRAINT list_items_updated_by FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
