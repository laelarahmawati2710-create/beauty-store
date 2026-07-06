-- ============================================================
--  LUMIÈRE BEAUTY STORE — database.sql
--  Jalankan file ini di phpMyAdmin atau MySQL CLI:
--    mysql -u root lumiere_db < database.sql
-- ============================================================

-- Pastikan menggunakan database yang benar
USE lumiere_db;

-- ── Tabel contacts (form hubungi kami) ───────────────────────
CREATE TABLE IF NOT EXISTS contacts (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL,
    subjek     VARCHAR(200)  DEFAULT '',
    pesan      TEXT          NOT NULL,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Tabel orders (header checkout) ───────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    total       INT UNSIGNED NOT NULL DEFAULT 0,
    shipping    INT UNSIGNED NOT NULL DEFAULT 0,
    grand_total INT UNSIGNED NOT NULL DEFAULT 0,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Tabel order_items (detail item per order) ─────────────────
CREATE TABLE IF NOT EXISTS order_items (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id     INT UNSIGNED NOT NULL,
    product_id   INT UNSIGNED NOT NULL DEFAULT 0,
    product_name VARCHAR(200) NOT NULL,
    price        INT UNSIGNED NOT NULL DEFAULT 0,
    qty          SMALLINT     NOT NULL DEFAULT 1,
    subtotal     INT UNSIGNED NOT NULL DEFAULT 0,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
