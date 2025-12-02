<?php
class VRS_Video {

    public function upload_video($user_id, $link, $plan) {
        global $wpdb;
        $table = $wpdb->prefix . 'vrs_videos';

        $views = ($plan == '1') ? 10 : 100;

        $wpdb->insert($table, [
            'user_id' => $user_id,
            'link' => sanitize_text_field($link),
            'plan' => $plan,
            'views_required' => $views,
        ]);
    }

    public function deliver_views() {
        global $wpdb;
        $table = $wpdb->prefix . 'vrs_videos';

        $videos = $wpdb->get_results("SELECT * FROM $table WHERE status='pending' LIMIT 1");

        foreach ($videos as $v) {
            $batch = 5; // each cron delivers 5 views

            $wpdb->query($wpdb->prepare(
                "UPDATE $table SET views_delivered = views_delivered + %d WHERE id=%d",
                $batch,
                $v->id
            ));

            if ($v->views_delivered + $batch >= $v->views_required) {
                $wpdb->update($table, ['status' => 'completed'], ['id' => $v->id]);
            }
        }
    }
}
