-- Execute no banco configurado em config/database.php.
-- Habit and hydration tables are used by both Meu painel and Calendario.
CREATE TABLE IF NOT EXISTS habits (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY habits_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO habits (name)
SELECT 'Beber agua' WHERE NOT EXISTS (SELECT 1 FROM habits WHERE name = 'Beber agua');
INSERT INTO habits (name)
SELECT 'Comer com atencao' WHERE NOT EXISTS (SELECT 1 FROM habits WHERE name = 'Comer com atencao');
INSERT INTO habits (name)
SELECT 'Movimentar o corpo' WHERE NOT EXISTS (SELECT 1 FROM habits WHERE name = 'Movimentar o corpo');

CREATE TABLE IF NOT EXISTS habit_records (
    user_id INT NOT NULL,
    habit_id INT UNSIGNED NOT NULL,
    habit_date DATE NOT NULL,
    completed TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (user_id, habit_id, habit_date),
    KEY habit_records_date (user_id, habit_date, completed),
    CONSTRAINT habit_record_owner_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT habit_record_habit_fk FOREIGN KEY (habit_id) REFERENCES habits (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hydration_records (
    user_id INT NOT NULL,
    record_date DATE NOT NULL,
    cups_completed TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (user_id, record_date),
    CONSTRAINT hydration_owner_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT hydration_cups_ck CHECK (cups_completed <= 99)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
