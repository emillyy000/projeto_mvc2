-- Campos opcionais de personalização do perfil.
ALTER TABLE users
    ADD COLUMN display_name VARCHAR(50) NULL,
    ADD COLUMN avatar_path VARCHAR(68) NULL;
