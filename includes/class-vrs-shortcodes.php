<?php
class VRS_Shortcodes {

    public function __construct() {
        add_shortcode('vrs_dashboard', [$this, 'dashboard']);
        add_shortcode('vrs_upload', [$this, 'upload']);
    }

    public function dashboard() {
        ob_start();
        include VRS_PATH . 'templates/dashboard.php';
        return ob_get_clean();
    }

    public function upload() {
        ob_start();
        include VRS_PATH . 'templates/upload.php';
        return ob_get_clean();
    }
}
