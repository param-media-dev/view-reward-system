<?php
class VRS_Wallet {

    public function get_balance($user_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'vrs_wallet';
        return $wpdb->get_var($wpdb->prepare("SELECT balance FROM $table WHERE user_id=%d", $user_id));
    }

    public function add_credit($user_id, $amount) {
        global $wpdb;
        $table = $wpdb->prefix . 'vrs_wallet';
        $wpdb->query($wpdb->prepare("UPDATE $table SET balance = balance + %d WHERE user_id=%d", $amount, $user_id));
    }
}
