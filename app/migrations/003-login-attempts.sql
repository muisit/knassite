CREATE TABLE login_attempts (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(190) NOT NULL,
    ip         VARCHAR(45)  NOT NULL,
    kind       VARCHAR(16)  NOT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY login_attempts_username (kind, username, created_at),
    KEY login_attempts_ip (kind, ip, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
