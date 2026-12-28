CREATE TABLE api_keys (
    user_id      INT UNSIGNED NOT NULL PRIMARY KEY,
    api_key      CHAR(53) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_used_at DATETIME     NULL,
    UNIQUE KEY api_keys_key (api_key),
    CONSTRAINT api_keys_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
