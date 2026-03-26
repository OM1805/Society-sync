DROP TABLE IF EXISTS `complaints`;

CREATE TABLE `complaints` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `flat_id` int(11) UNSIGNED NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `status` enum('pending','in_progress','resolved') COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `complaints` (`id`, `user_id`, `flat_id`, `description`, `status`, `created_at`) VALUES
(1, 31, 31, 'Water Leaking from Ceiling', 'pending', '2024-02-22 04:30:00'),
(2, 3, 1, 'There is a power outage in my apartment.', 'in_progress', '2024-02-22 04:35:00'),
(3, 29, 26, 'Parked by other resident of flat.', 'resolved', '2024-02-25 03:05:25');

ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `complaints`
  ADD KEY `user_id` (`user_id`),
  ADD KEY `flat_id` (`flat_id`);

ALTER TABLE `complaints`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE CASCADE;
