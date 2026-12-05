ALTER TABLE cards
  ADD COLUMN `usuario_id` int(11) NOT NULL AFTER `deletado`,
  ADD KEY `fk_cards_users` (`usuario_id`),
  ADD CONSTRAINT `fk_cards_users`
    FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`);
