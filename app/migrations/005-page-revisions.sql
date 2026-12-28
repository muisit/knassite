CREATE TABLE page_revisions (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    page       VARCHAR(64)  NOT NULL,
    data       JSON         NOT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    KEY page_revisions_page (page, id),
    CONSTRAINT page_revisions_page_fk FOREIGN KEY (page) REFERENCES pages (name) ON DELETE CASCADE,
    CONSTRAINT page_revisions_created_by FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
