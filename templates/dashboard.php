<?php
if (!is_user_logged_in()) {
    echo "<p>Please login to continue.</p>";
    return;
}

$user_id = get_current_user_id();
$wallet  = new VRS_Wallet();
$balance = $wallet->get_balance($user_id);

global $wpdb;
$tasks_table = $wpdb->prefix . "vrs_tasks";

$tasks = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM $tasks_table WHERE user_id=%d ORDER BY task_no ASC",
    $user_id
));
?>

<div class="vrs-container">
    
    <h2 class="vrs-title">Reward Dashboard</h2>

    <div class="vrs-wallet-box">
        <p><strong>Current Balance:</strong> ₹<?php echo intval($balance); ?></p>
        <p><strong>Plan:</strong> <?php echo get_user_meta($user_id, 'vrs_plan', true) ?: 'Not Selected'; ?></p>
    </div>

    <h3 class="vrs-subtitle">Your Tasks</h3>

    <div class="vrs-task-wrapper">
        <?php if ($tasks): foreach ($tasks as $t): ?>
            <div class="vrs-task-box <?php echo ($t->status == "completed") ? "vrs-done" : ""; ?>">
                <p><strong>Task <?php echo $t->task_no; ?></strong></p>

                <?php if ($t->status == "completed"): ?>
                    <span class="vrs-tag vrs-success">Completed</span>

                <?php else: ?>
                    <button 
                        class="vrs-start-task" 
                        data-task="<?php echo $t->task_no; ?>"
                        onclick="vrsStartTask(<?php echo $t->task_no; ?>)"
                    >Start Task</button>

                    <button 
                        class="vrs-complete-btn" 
                        id="complete-<?php echo $t->task_no; ?>" 
                        style="display:none;"
                        onclick="vrsCompleteTask(<?php echo $t->task_no; ?>)"
                    >Complete Task</button>
                <?php endif; ?>
            </div>
        <?php endforeach; else: ?>
            <p>No tasks found. Please purchase a plan.</p>
        <?php endif; ?>
    </div>

</div>

<script>
function vrsStartTask(taskNo){
    let btn = jQuery(".vrs-start-task[data-task='"+taskNo+"']");
    btn.prop("disabled", true);

    let wait = 180; // 3 minutes
    let interval = setInterval(function(){
        wait--;
        btn.text("Wait " + wait + "s");

        if(wait <= 0){
            clearInterval(interval);
            btn.hide();
            jQuery("#complete-" + taskNo).show();
        }

    }, 1000);
}

function vrsCompleteTask(taskNo){
    jQuery.post("/wp-json/vrs/v1/complete-task/", {task_no: taskNo}, function(res){
        location.reload();
    });
}
</script>
