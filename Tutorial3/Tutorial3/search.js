
$(document).ready(function() {

    $("#group").change(function() {

        var group_id = $(this).val();

        if (group_id != "") {

            $("#students").load(
                "load_students.php?group_id=" + group_id
            );

        } else {

            $("#students").html("");

        }

    });

});
