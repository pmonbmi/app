-- -------------------------------------------------------------
-- TablePlus 5.3.6(496)
--
-- https://tableplus.com/
--
-- Database: bmi_monitoring
-- Generation Time: 2023-05-12 13:35:17.2020
-- -------------------------------------------------------------


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=204 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `projects_columns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `version` int NOT NULL DEFAULT '1',
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `projects_columns_templates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_project` int DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `data` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `projects_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_project` int DEFAULT NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_at` text,
  `updated_at` text,
  `system_id` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `deleted` int DEFAULT '0',
  `subcon` text,
  `owner` text,
  UNIQUE KEY `id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `projects_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `before` text,
  `after` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `id_user` int DEFAULT NULL,
  `id_project` int DEFAULT NULL,
  `system_id` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `zip` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default.png',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2023_02_09_111624_create_users_table', 1);

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `created_at`, `updated_at`) VALUES
(201, 'App\\Models\\User', 2, 'auth_token', '76f715c400d536f6839110b3b855cfb1268dfe88bcc5984c80e9d726de03d961', '[\"*\"]', NULL, '2023-05-10 13:37:12', '2023-05-10 13:37:12'),
(202, 'App\\Models\\User', 2, 'auth_token', 'b3ad3e38776443d9af84d962f202fcd40900418582c9d1ff5cea14597eed14d8', '[\"*\"]', NULL, '2023-05-10 23:50:49', '2023-05-10 23:50:49'),
(203, 'App\\Models\\User', 2, 'auth_token', '73d87340618fe0256a5579809ecd4806bf3ba3775e2745c46b6cef0b0e157e5d', '[\"*\"]', NULL, '2023-05-11 07:58:44', '2023-05-11 07:58:44');

INSERT INTO `projects_columns` (`id`, `name`, `version`, `data`, `created_at`, `updated_at`) VALUES
(1, 'project_tower', 1, '[{\"name\":\"system_id\",\"label\":\"<i class=\'ri-information-fill text-primary align-bottom\' title=\'Autogenerated by system\'><\\/i>  System ID\",\"frozen\":false,\"autosize\":true,\"editable\":false,\"editoptions\":{\"readonly\":\"readonly\"}},{\"label\":\"Site ID Final\",\"name\":\"site_id_final\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"Site ID\",\"name\":\"site_id\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"Site Name Final\",\"name\":\"site_name_final\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"SOW\",\"name\":\"sow\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"TP\",\"name\":\"tp\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"Tenant\",\"name\":\"tenant\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"Region\",\"name\":\"region\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"City\",\"name\":\"city\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"District\",\"name\":\"district\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"Owner\",\"name\":\"owner\",\"autosize\":true,\"edittype\":\"text\",\"formatter\":\"owner\"},{\"label\":\"Subcon\",\"name\":\"subcon\",\"edittype\":\"text\",\"formatter\":\"subcon\",\"autosize\":true},{\"label\":\"Tahapan Status\",\"name\":\"tahapan_status\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"CME:CME\"}},{\"label\":\"Progress\",\"name\":\"progress\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"RFC:RFC;BOUWPLANK:BOUWPLANK\"}}]', '2023-02-11 09:09:32', '2023-05-12 02:57:33'),
(2, 'project_fiber', 1, '[{\"name\":\"system_id\",\"label\":\"System ID \",\"frozen\":false,\"autosize\":true,\"editable\":false,\"editoptions\":{\"readonly\":\"readonly\"}},{\"label\":\"Site ID Final\",\"name\":\"site_id_final\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"Site ID\",\"name\":\"site_id\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"Site Name Final\",\"name\":\"site_name_final\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"SOW\",\"name\":\"sow\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"TP\",\"name\":\"tp\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true},{\"label\":\"Tenant\",\"name\":\"tenant\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"Region\",\"name\":\"region\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"City\",\"name\":\"city\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"District\",\"name\":\"district\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"Subcon\",\"name\":\"subcon\",\"edittype\":\"text\",\"formatter\":\"subcon\",\"frozen\":false,\"autosize\":true,\"editable\":false},{\"label\":\"Tahapan Status\",\"name\":\"tahapan_status\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"CME:CME\"}},{\"label\":\"Progress\",\"name\":\"progress\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"RFC:RFC;BOUWPLANK:BOUWPLANK\"}}]', '2023-02-11 09:09:32', '2023-05-11 20:57:46'),
(3, 'project_subcon', 1, '[{\"name\":\"system_id\",\"label\":\"<i class=\'ri-information-fill text-primary align-bottom\' title=\'Autogenerated by system\'><\\/i>  System ID\",\"frozen\":false,\"autosize\":true,\"editable\":false,\"editoptions\":{\"readonly\":\"readonly\"}},{\"label\":\"Username\",\"name\":\"username\",\"frozen\":false,\"autosize\":true,\"editable\":true,\"editoptions\":{\"readonly\":\"readonly\"}},{\"label\":\"Password\",\"name\":\"password\",\"frozen\":false,\"autosize\":true,\"editable\":true,\"editoptions\":{\"readonly\":\"readonly\"}},{\"label\":\"Full Name\",\"name\":\"fullname\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"Resource Name\",\"name\":\"resource_name\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"Mapping Source\",\"name\":\"mapping_source\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"Role\",\"name\":\"role\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"Subcon:Subcon;Waspang:Waspang\"}},{\"label\":\"Resource Type\",\"name\":\"resource_type\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"Self-owned\\/lease:Self-owned\\/lease\"}},{\"label\":\"Resource Group\",\"name\":\"resource_group\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\"},{\"label\":\"Assignment\",\"name\":\"assignment\",\"autosize\":true,\"edittype\":\"text\",\"editable\":true,\"editoptions\":{\"readonly\":\"readonly\"}}]', '2023-02-11 09:09:32', '2023-05-12 03:22:55');

INSERT INTO `projects_columns_templates` (`id`, `id_project`, `id_user`, `data`, `created_at`, `updated_at`, `name`) VALUES
(21, 1, 2, '[{\"name\":\"system_id\",\"label\":\"<i class=\'ri-information-fill text-primary align-bottom\' title=\'Autogenerated by system\'><\\/i>  System ID\",\"frozen\":false,\"autosize\":true,\"editable\":false,\"editoptions\":{\"readonly\":\"readonly\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Site ID Final\",\"name\":\"site_id_final\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Site ID\",\"name\":\"site_id\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Site Name Final\",\"name\":\"site_name_final\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"SOW\",\"name\":\"sow\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"TP\",\"name\":\"tp\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Tenant\",\"name\":\"tenant\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Region\",\"name\":\"region\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"City\",\"name\":\"city\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"District\",\"name\":\"district\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Subcon\",\"name\":\"subcon\",\"edittype\":\"text\",\"formatter\":\"subcon\",\"frozen\":false,\"autosize\":true,\"editable\":false,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Tahapan Status\",\"name\":\"tahapan_status\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"CME:CME\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Progress\",\"name\":\"progress\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"RFC:RFC;BOUWPLANK:BOUWPLANK\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0}]', '2023-05-12 00:39:56', '2023-05-12 00:56:40', 'Layout 1'),
(22, 1, 2, '[{\"name\":\"sow\",\"label\":\"SOW\",\"frozen\":true,\"autosize\":true,\"editable\":true,\"editoptions\":{\"readonly\":\"readonly\"},\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0,\"searchoptions\":{\"name\":\"sow\",\"id\":\"sval2_sow\",\"oper\":\"search\",\"size\":20}},{\"label\":\"<i class=\'ri-information-fill text-primary align-bottom\' title=\'Autogenerated by system\'><\\/i>  System ID\",\"name\":\"system_id\",\"editable\":false,\"edittype\":\"text\",\"autosize\":true,\"frozen\":true,\"editoptions\":{\"readonly\":\"readonly\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0,\"searchoptions\":{\"name\":\"system_id\",\"id\":\"sval2_system_id\",\"oper\":\"search\",\"size\":20}},{\"label\":\"Site ID Final\",\"name\":\"site_id_final\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0,\"searchoptions\":{\"name\":\"site_id_final\",\"id\":\"sval2_site_id_final\",\"oper\":\"search\",\"size\":20},\"frozen\":true},{\"label\":\"Site ID\",\"name\":\"site_id\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0,\"searchoptions\":{\"name\":\"site_id\",\"id\":\"sval2_site_id\",\"oper\":\"search\",\"size\":20},\"frozen\":true},{\"label\":\"Site Name Final\",\"name\":\"site_name_final\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"TP\",\"name\":\"tp\",\"editable\":true,\"edittype\":\"text\",\"autosize\":true,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Tenant\",\"name\":\"tenant\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Region\",\"name\":\"region\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"City\",\"name\":\"city\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"District\",\"name\":\"district\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Subcon\",\"name\":\"subcon\",\"edittype\":\"text\",\"formatter\":\"subcon\",\"frozen\":false,\"autosize\":true,\"editable\":false,\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Tahapan Status\",\"name\":\"tahapan_status\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"CME:CME\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Progress\",\"name\":\"progress\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"RFC:RFC;BOUWPLANK:BOUWPLANK\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0}]', '2023-05-12 00:49:45', '2023-05-12 02:28:29', 'Layout 2'),
(24, 3, 2, '[{\"name\":\"system_id\",\"label\":\"<i class=\'ri-information-fill text-primary align-bottom\' title=\'Autogenerated by system\'><\\/i>  System ID\",\"frozen\":false,\"autosize\":true,\"editable\":false,\"editoptions\":{\"readonly\":\"readonly\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Username\",\"name\":\"username\",\"frozen\":false,\"autosize\":true,\"editable\":true,\"editoptions\":{\"readonly\":\"readonly\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Password\",\"name\":\"password\",\"frozen\":false,\"autosize\":true,\"editable\":true,\"editoptions\":{\"readonly\":\"readonly\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Full Name\",\"name\":\"fullname\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Resource Name\",\"name\":\"resource_name\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Mapping Source\",\"name\":\"mapping_source\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Role\",\"name\":\"role\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"subcon:subcon\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":true,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Resource Type\",\"name\":\"resource_type\",\"editable\":true,\"autosize\":true,\"edittype\":\"select\",\"editoptions\":{\"value\":\"Self-owned\\/lease:Self-owned\\/lease\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Resource Group\",\"name\":\"resource_group\",\"editable\":true,\"autosize\":true,\"edittype\":\"text\",\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0},{\"label\":\"Assignment\",\"name\":\"assignment\",\"autosize\":true,\"edittype\":\"text\",\"editable\":true,\"editoptions\":{\"readonly\":\"readonly\"},\"colmenu\":true,\"width\":150,\"title\":true,\"lso\":null,\"hidden\":false,\"widthOrg\":150,\"resizable\":true,\"sortable\":true,\"canvas_width\":0}]', '2023-05-12 02:25:14', '2023-05-12 02:25:29', 'Layout Subcon 1');

INSERT INTO `users` (`id`, `name`, `username`, `password`, `email`, `phone`, `address`, `city`, `state`, `country`, `zip`, `role`, `status`, `image`, `created_at`, `updated_at`) VALUES
(2, 'Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com', '6288808097777', '40727 Jalen Greens Apt. 208\nVictoriaton, MI 21067', 'Estebanstad', 'Wisconsin', 'Montenegro', '30951', 'admin', 'active', 'default.png', '2023-02-10 14:54:09', '2023-02-10 14:54:09');



/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;