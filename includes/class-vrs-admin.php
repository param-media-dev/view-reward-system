<?php
class VRS_Admin {

    public function __construct() {
        add_action('admin_menu', [$this, 'menu']);
    }

    public function menu() {
        add_menu_page('View Reward', 'View Reward', 'manage_options', 'vrs-admin', [$this, 'dashboard']);
    }

    public function dashboard() {
        echo "<h1>View Reward System Admin</h1>";
        echo "<p>Manage users, tasks, plans & video uploads here.</p>";
    }
}
