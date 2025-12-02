<?php
class VRS_Activator {
    public static function activate() {
        global $wpdb;

        $charset = $wpdb->get_charset_collate();

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        // Wallet table
        $sql1 = "CREATE TABLE {$wpdb->prefix}vrs_wallet (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            balance INT DEFAULT 0,
            plan ENUM('1','10') NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) $charset;";
        dbDelta($sql1);

        // Tasks table
        $sql2 = "CREATE TABLE {$wpdb->prefix}vrs_tasks (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT,
            plan ENUM('1','10'),
            task_no INT,
            status ENUM('pending','completed') DEFAULT 'pending',
            started_at DATETIME NULL,
            completed_at DATETIME NULL
        ) $charset;";
        dbDelta($sql2);

        // Video uploads
        $sql3 = "CREATE TABLE {$wpdb->prefix}vrs_videos (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT,
            link TEXT NOT NULL,
            plan ENUM('1','10'),
            views_required INT NOT NULL,
            views_delivered INT DEFAULT 0,
            status ENUM('pending','processing','completed') DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) $charset;";
        dbDelta($sql3);
    }
}
