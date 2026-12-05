CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `tipo_usuario` tinyint(2) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 2,
  `senha` varchar(255) NOT NULL,
  `quantidade_acessos` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;