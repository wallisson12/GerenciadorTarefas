ALTER TABLE posts
  ADD KEY `fk_posts_cards` (`card_id`),
  ADD CONSTRAINT `fk_posts_cards`
    FOREIGN KEY (`card_id`) REFERENCES `cards` (`id`);