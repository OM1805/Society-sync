-- Missing tables for voting system

CREATE TABLE `voting_poll` (
  `id` int(11) NOT NULL DEFAULT 1,
  `candidate_1` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `candidate_2` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `voting_poll` (`id`, `candidate_1`, `candidate_2`) VALUES (1, 'Candidate 1', 'Candidate 2');

CREATE TABLE `votes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `voted_for` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;