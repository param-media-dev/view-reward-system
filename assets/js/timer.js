jQuery(function ($) {
    $(".vrs-start-task").click(function () {
        let btn = $(this);
        let time = 120;
        btn.prop("disabled", true);
        let timer = setInterval(function () {
            time--;
            btn.text("Wait " + time + "s");
            if (time <= 0) {
                clearInterval(timer);
                btn.text("Complete Task").prop("disabled", false);
            }
        }, 1000);
    });
});
