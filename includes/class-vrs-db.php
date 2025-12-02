<?php
class VRS_DB {
    public function __construct() {
        global $wpdb;
        $this->wallet = $wpdb->prefix . 'vrs_wallet';
        $this->tasks  = $wpdb->prefix . 'vrs_tasks';
        $this->videos = $wpdb->prefix . 'vrs_videos';
    }
}
