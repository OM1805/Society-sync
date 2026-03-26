DROP TABLE IF EXISTS `voting_poll`;
DROP TABLE IF EXISTS `oting_poll`;

CREATE TABLE IF NOT EXISTS `voting_poll` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `candidate_1` varchar(255) DEFAULT '--',
  `candidate_2` varchar(255) DEFAULT '--',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `voting_poll` (id, candidate_1, candidate_2) VALUES (1, '--', '--') ON DUPLICATE KEY UPDATE id=id;
