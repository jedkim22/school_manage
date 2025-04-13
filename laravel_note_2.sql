-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 11 avr. 2025 à 07:25
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `laravel_note_2`
--

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

CREATE TABLE `classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `classes`
--

INSERT INTO `classes` (`id`, `nom`, `created_at`, `updated_at`) VALUES
(1, 'Seconde', NULL, NULL),
(2, 'Première', NULL, NULL),
(3, 'Terminal', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `coefficients`
--

CREATE TABLE `coefficients` (
  `id_matiere` bigint(20) UNSIGNED NOT NULL,
  `id_classe` bigint(20) UNSIGNED NOT NULL,
  `coef` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `coefficients`
--

INSERT INTO `coefficients` (`id_matiere`, `id_classe`, `coef`, `created_at`, `updated_at`) VALUES
(1, 1, 2.00, NULL, NULL),
(1, 2, 3.00, NULL, NULL),
(1, 3, 4.00, '2025-03-27 15:52:03', '2025-03-27 15:52:03'),
(2, 1, 1.00, '2025-03-27 16:19:22', '2025-03-27 16:19:22'),
(2, 2, 2.00, '2025-03-27 16:19:35', '2025-03-27 16:19:35'),
(2, 3, 2.00, '2025-03-27 16:20:23', '2025-03-27 16:20:23'),
(3, 1, 2.00, '2025-03-27 16:20:36', '2025-03-27 16:20:36'),
(3, 2, 3.00, '2025-03-27 16:20:47', '2025-03-27 16:20:47'),
(3, 3, 4.00, '2025-03-27 16:20:58', '2025-03-27 16:20:58');

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `matricule` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `date_de_naissance` date NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `id_classe` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id`, `matricule`, `nom`, `prenom`, `date_de_naissance`, `adresse`, `id_classe`, `created_at`, `updated_at`) VALUES
(1, '2992/23', 'NASANDRATRINIAINA', 'Mickaela', '2004-03-22', 'Mandrimena', 3, NULL, '2025-04-10 09:23:57'),
(4, 'MR2542/62', 'HIDAN', 'Nirilanto', '2025-03-13', 'Nanisana', 2, '2025-03-26 05:43:56', '2025-04-03 11:34:23'),
(6, 'LSK 56', 'jedidia', 'Kely', '2025-03-04', 'Avaratsena', 3, '2025-03-30 05:33:53', '2025-04-03 10:35:53'),
(9, 'lk56', 'jedi', 'kim', '2025-04-12', 'Nanisana', 2, '2025-04-04 03:04:56', '2025-04-10 04:20:59'),
(10, 'lk56', 'jedid', 'kim ung', '2025-04-02', 'Ampasamadinika', 1, '2025-04-04 03:12:54', '2025-04-10 23:41:50'),
(11, 'MR2542/62', 'jed', 'Nirilanto', '2025-04-05', 'Isoraka', 1, '2025-04-04 03:13:39', '2025-04-04 03:13:39'),
(12, 'IG 2992', 'kl', 'lksjf', '2025-04-01', 'Androdra', 1, '2025-04-04 03:14:26', '2025-04-04 03:14:26'),
(13, 'IG 2992', 'NASANDRATRINIAINA', 'kim', '2025-04-03', 'Isoraka', 1, '2025-04-04 03:14:43', '2025-04-04 03:14:43'),
(14, 'IG 2992', 'kim', 'kim ung', '2025-04-01', 'Ambalavato', 1, '2025-04-04 03:15:07', '2025-04-04 03:15:07'),
(15, 'IG 2992', 'NASANDRATRINIAINA', 'kim ung', '2025-04-18', 'Ampasamadinika', 1, '2025-04-04 03:15:26', '2025-04-04 03:15:26'),
(16, 'IG 2992', 'kim', 'Nirilanto', '2025-04-12', 'Isoraka', 1, '2025-04-04 03:15:39', '2025-04-04 03:15:39'),
(18, 'MR2542/62', 'Physique', 'kim', '2025-04-04', 'Nanisana', 1, '2025-04-10 08:47:45', '2025-04-10 08:47:45'),
(19, 'MR2542/62', 'apuko', 'jlk', '2025-04-04', 'kl', 3, '2025-04-10 10:04:44', '2025-04-10 10:04:44');

-- --------------------------------------------------------

--
-- Structure de la table `examens`
--

CREATE TABLE `examens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_etudiant` bigint(20) UNSIGNED NOT NULL,
  `id_matiere` bigint(20) UNSIGNED NOT NULL,
  `trimestre` varchar(255) NOT NULL,
  `note` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `examens`
--

INSERT INTO `examens` (`id`, `id_etudiant`, `id_matiere`, `trimestre`, `note`, `created_at`, `updated_at`) VALUES
(24, 1, 3, 'Trimestre I', 20.00, '2025-04-04 07:06:54', '2025-04-04 07:08:01'),
(25, 1, 3, 'Trimestre II', 19.00, '2025-04-04 07:07:13', '2025-04-04 07:07:13'),
(26, 10, 3, 'Trimestre I', 10.00, '2025-04-04 07:17:06', '2025-04-10 16:35:47'),
(27, 10, 3, 'Trimestre II', 10.00, '2025-04-04 07:17:20', '2025-04-10 16:39:11'),
(28, 15, 3, 'Trimestre II', 20.00, '2025-04-04 07:58:40', '2025-04-04 07:58:40'),
(29, 15, 3, 'Trimestre I', 14.00, '2025-04-04 07:59:10', '2025-04-04 07:59:10'),
(30, 1, 2, 'Trimestre I', 10.00, '2025-04-04 08:12:37', '2025-04-06 03:37:30'),
(31, 1, 2, 'Trimestre II', 15.00, '2025-04-04 08:12:53', '2025-04-04 08:12:53'),
(32, 10, 2, 'Trimestre I', 12.00, '2025-04-04 08:14:19', '2025-04-04 08:14:19'),
(33, 1, 1, 'Trimestre I', 14.00, '2025-04-04 11:52:24', '2025-04-04 11:52:24'),
(34, 4, 1, 'Trimestre I', 14.00, '2025-04-05 12:03:26', '2025-04-05 12:03:26'),
(35, 9, 2, 'Trimestre I', 13.00, '2025-04-05 12:03:41', '2025-04-05 12:03:41'),
(36, 4, 3, 'Trimestre I', 1.00, '2025-04-05 12:03:54', '2025-04-05 12:03:54'),
(37, 6, 1, 'Trimestre I', 15.00, '2025-04-05 12:04:08', '2025-04-05 12:04:08'),
(38, 6, 2, 'Trimestre I', 17.00, '2025-04-05 12:04:19', '2025-04-05 12:04:19'),
(39, 6, 3, 'Trimestre I', 16.00, '2025-04-05 12:04:33', '2025-04-05 12:04:33'),
(40, 1, 2, 'Trimestre III', 12.00, '2025-04-06 03:37:40', '2025-04-06 03:37:49'),
(41, 10, 2, 'Trimestre III', 12.00, '2025-04-06 03:38:01', '2025-04-06 03:38:01'),
(42, 10, 2, 'Trimestre II', 12.00, '2025-04-06 03:38:08', '2025-04-06 03:38:08'),
(43, 1, 1, 'Trimestre II', 12.00, '2025-04-06 11:36:11', '2025-04-06 11:36:11'),
(44, 1, 1, 'Trimestre III', 16.00, '2025-04-06 11:36:20', '2025-04-06 11:36:20'),
(45, 1, 3, 'Trimestre III', 14.00, '2025-04-06 11:36:39', '2025-04-06 11:36:39'),
(46, 4, 2, 'Trimestre I', 10.00, '2025-04-07 04:43:59', '2025-04-07 04:43:59'),
(47, 4, 2, 'Trimestre II', 12.00, '2025-04-08 04:29:11', '2025-04-08 04:29:11'),
(48, 9, 3, 'Trimestre I', 20.00, '2025-04-10 04:23:03', '2025-04-10 04:23:03'),
(49, 11, 2, 'Trimestre I', 12.00, '2025-04-10 23:42:18', '2025-04-10 23:42:18'),
(50, 10, 1, 'Trimestre I', 12.00, '2025-04-11 01:47:47', '2025-04-11 01:47:47'),
(51, 10, 4, 'Trimestre I', 12.00, '2025-04-11 01:48:04', '2025-04-11 01:48:04'),
(52, 10, 6, 'Trimestre I', 4.00, '2025-04-11 02:06:20', '2025-04-11 02:06:20'),
(53, 12, 1, 'Trimestre I', 5.00, '2025-04-11 02:11:20', '2025-04-11 02:11:20');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `matieres`
--

CREATE TABLE `matieres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `matieres`
--

INSERT INTO `matieres` (`id`, `nom`, `created_at`, `updated_at`) VALUES
(1, 'Malagasy', NULL, NULL),
(2, 'FRANçAIS', '2025-03-27 16:12:08', '2025-03-27 16:12:08'),
(3, 'Physique Chimie', '2025-03-27 16:18:43', '2025-03-27 16:18:43'),
(4, 'SVT', NULL, NULL),
(6, 'Mathematique', '2025-04-10 14:37:37', '2025-04-10 14:37:37');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_03_25_111836_create_classes_table', 1),
(5, '2025_03_25_111911_create_etudiants_table', 1),
(6, '2025_03_26_141513_create_matieres_table', 2),
(7, '2025_03_26_141631_create_coefficients_table', 2),
(8, '2025_03_26_141947_create_examens_table', 2);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('eoirKcWyZsA1HvW70E2deAnFy3mhX61tjb9yMYb6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHlGVWZFcVZud29MajlaRGtPMnkwdGpRak5nZVBoY2p0N2FVMjVBWSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idWxsZXRpbi8xMC8xIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1744349008);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `coefficients`
--
ALTER TABLE `coefficients`
  ADD PRIMARY KEY (`id_matiere`,`id_classe`),
  ADD KEY `coefficients_id_classe_foreign` (`id_classe`);

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `etudiants_id_classe_foreign` (`id_classe`);

--
-- Index pour la table `examens`
--
ALTER TABLE `examens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `examens_id_etudiant_foreign` (`id_etudiant`),
  ADD KEY `examens_id_matiere_foreign` (`id_matiere`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `matieres`
--
ALTER TABLE `matieres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matieres_nom_unique` (`nom`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `examens`
--
ALTER TABLE `examens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `matieres`
--
ALTER TABLE `matieres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `coefficients`
--
ALTER TABLE `coefficients`
  ADD CONSTRAINT `coefficients_id_classe_foreign` FOREIGN KEY (`id_classe`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `coefficients_id_matiere_foreign` FOREIGN KEY (`id_matiere`) REFERENCES `matieres` (`id`);

--
-- Contraintes pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD CONSTRAINT `etudiants_id_classe_foreign` FOREIGN KEY (`id_classe`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `examens`
--
ALTER TABLE `examens`
  ADD CONSTRAINT `examens_id_etudiant_foreign` FOREIGN KEY (`id_etudiant`) REFERENCES `etudiants` (`id`),
  ADD CONSTRAINT `examens_id_matiere_foreign` FOREIGN KEY (`id_matiere`) REFERENCES `matieres` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
