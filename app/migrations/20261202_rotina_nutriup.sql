-- Banco de destino: projeto_mvc_novo. Execute neste banco após aprovar a migração.
CREATE TABLE IF NOT EXISTS food_diary_entries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    meal_date DATE NOT NULL,
    category ENUM('cafe','lanche-manha','almoco','lanche-tarde','jantar','ceia') NOT NULL,
    foods VARCHAR(2000) NOT NULL,
    notes VARCHAR(1000) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY diary_user_date (user_id, meal_date, id),
    CONSTRAINT diary_owner_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wellness_reminders (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    category ENUM('agua','refeicao','habitos','personalizado') NOT NULL,
    title VARCHAR(120) NOT NULL,
    reminder_time TIME NOT NULL,
    weekdays TINYINT UNSIGNED NOT NULL COMMENT 'Máscara: segunda no bit 0, domingo no bit 6',
    enabled TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY reminders_user_enabled_time (user_id, enabled, reminder_time),
    CONSTRAINT reminder_days_ck CHECK (weekdays BETWEEN 1 AND 127),
    CONSTRAINT reminder_enabled_ck CHECK (enabled IN (0, 1)),
    CONSTRAINT reminder_time_ck CHECK (reminder_time >= '00:00:00' AND reminder_time < '24:00:00'),
    CONSTRAINT reminder_owner_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wellness_favorites (
    user_id INT NOT NULL,
    item_type ENUM('receita','artigo') NOT NULL,
    item_key VARCHAR(80) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, item_type, item_key),
    KEY favorites_user_recent (user_id, created_at),
    CONSTRAINT favorite_owner_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
