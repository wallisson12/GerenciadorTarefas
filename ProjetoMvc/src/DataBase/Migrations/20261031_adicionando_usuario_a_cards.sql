ALTER TABLE cards
    ADD COLUMN usuario_id INT(11) NOT NULL AFTER titulo,
    ADD KEY fk_cards_usuario_id (usuario_id),
    ADD CONSTRAINT fk_cards_usuario_id
        FOREIGN KEY (usuario_id) REFERENCES users(id);
