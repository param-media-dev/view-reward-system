<?php
if (!is_user_logged_in()) {
    echo "<p>Please login to upload a video.</p>";
    return;
}

$user_id = get_current_user_id();
$wallet  = new VRS_Wallet();
$balance = intval($wallet->get_balance($user_id));
?>

<div class="vrs-container">

    <h2 class="vrs-title">Upload Video For Views</h2>

    <div class="vrs-wallet-box">
        <p><strong>Your Balance:</strong> ₹<?php echo $balance; ?></p>
    </div>

    <?php if ($balance < 10): ?>
        <p class="vrs-warning">You need at least ₹10 balance to upload a video.</p>
    <?php else: ?>

        <!-- Upload Form -->
        <?php
        if ($_POST && isset($_POST['vrs_video_link'])) {
            $video = new VRS_Video();
            $plan  = ($balance >= 10 ? '10' : '1');
            $video->upload_video($user_id, $_POST['vrs_video_link'], $plan);
            echo "<p class='vrs-success'>Video Uploaded Successfully!</p>";
        }
        ?>

        <form method="post" class="vrs-form">
            <label>Paste YouTube / Instagram / Facebook Video Link:</label>
            <input type="text" name="vrs_video_link" required placeholder="https://">

            <button type="submit" class="vrs-submit">Upload Video</button>
        </form>

    <?php endif; ?>

    <h3 class="vrs-subtitle">Previous Uploads</h3>

    <?php
    global $wpdb;
    $videos = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}vrs_videos WHERE user_id=%d ORDER BY id DESC",
        $user_id
    ));
    ?>

    <table class="vrs-table">
        <tr>
            <th>Video Link</th>
            <th>Views Delivered</th>
            <th>Required</th>
            <th>Status</th>
        </tr>

        <?php if ($videos): foreach ($videos as $v): ?>
            <tr>
                <td><a href="<?php echo esc_url($v->link); ?>" target="_blank">View</a></td>
                <td><?php echo $v->views_delivered; ?></td>
                <td><?php echo $v->views_required; ?></td>
                <td>
                    <?php if ($v->status == "completed"): ?>
                        <span class="vrs-tag vrs-success">Completed</span>
                    <?php elseif ($v->status == "processing"): ?>
                        <span class="vrs-tag vrs-process">Processing</span>
                    <?php else: ?>
                        <span class="vrs-tag vrs-pending">Pending</span>
