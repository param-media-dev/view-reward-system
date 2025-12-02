<?php
class VRS_REST {

    public function __construct() {
        add_action('rest_api_init', [$this, 'routes']);
    }

    public function routes() {
        register_rest_route('vrs/v1', '/complete-task/', [
            'methods' => 'POST',
            'callback' => [$this, 'complete_task']
        ]);
    }

    public function complete_task($data) {
        $task = new VRS_Tasks();
        $task->complete_task(get_current_user_id(), $data['task_no']);
        return ['status' => 'success'];
    }
}
