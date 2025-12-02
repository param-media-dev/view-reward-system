<?php
class VRS_Tasks {

    public function start_task($user_id, $task_no) {
        global $wpdb;
        $table = $wpdb->prefix . 'vrs_tasks';

        $wpdb->update($table,
            ['started_at' => current_time('mysql')],
            ['user_id' => $user_id, 'task_no' => $task_no]
        );
    }

    public function complete_task($user_id, $task_no) {
        global $wpdb;

        $table = $wpdb->prefix . 'vrs_tasks';
        $wallet = new VRS_Wallet();

        $wpdb->update($table,
            ['status' => 'completed', 'completed_at' => current_time('mysql')],
            ['user_id' => $user_id, 'task_no' => $task_no]
        );

        // Credit per task
        $wallet->add_credit($user_id, 1);
    }
}
