<?php
$subject_id = isset($_GET["subject_id"]) ? intval($_GET["subject_id"]) : 0;
$category_id = isset($_GET["category_id"]) ? intval($_GET["category_id"]) : 0;

if ($subject_id == 0 || $category_id == 0) {
    die("Chybí parametry subject_id nebo category_id");
}

$category = HelpdeskGetCategoryById($category_id);
if (!$category) {
    die("Kategorie nebyla nalezena");
}

?>

<div style="padding: 20px; min-width: 500px;">
    <h4 class="fg-dark"><span class="mif-user-check"></span> Výběr přiřazení</h4>
    <hr class="bg-crimson"/>

    <div class="row">
        <div class="cell">
            <label>Kategorie: <strong><?php echo htmlspecialchars($category["category_name"]); ?></strong></label>
        </div>
    </div>

    <div class="row mt-2">
        <div class="cell-6">
            <label>Vyberte roli:</label>
            <div class="input-control select full-size">
                <select id="role_select" style="width: 100%;">
                    <option value="">-- Vyberte roli --</option>
                    <?php list_HelpdeskUserRoles(null); ?>
                </select>
            </div>
        </div>
        <div class="cell-6">
            <label>Vyberte uživatele:</label>
            <div class="input-control select full-size">
                <select id="assigned_user_select" style="width: 100%;" disabled>
                    <option value="">-- Nejprve vyberte roli --</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="cell-6 text-left">
            <button class="button" onclick="parent.$.fancybox.close();">Zrušit</button>
        </div>
        <div class="cell-6 text-right">
            <button class="button success" onclick="selectUser();" id="select_button" disabled>Vybrat</button>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $("#role_select").select2({
        placeholder: "Vyberte roli",
        allowClear: true
    });

    $("#assigned_user_select").select2({
        placeholder: "Vyberte uživatele",
        allowClear: true
    });

    // Handle role selection change
    $("#role_select").on("change", function(){
        var roleId = $(this).val();
        if (roleId) {
            loadUsersForRole(roleId);
        } else {
            $("#assigned_user_select").empty().append('<option value="">-- Nejprve vyberte roli --</option>').prop("disabled", true).trigger("change");
            $("#select_button").prop("disabled", true);
        }
    });

    // Handle user selection change
    $("#assigned_user_select").on("change", function(){
        var userId = $(this).val();
        $("#select_button").prop("disabled", !userId);
    });
});

function loadUsersForRole(roleId) {
    // Make AJAX call to get users for the selected role
    $.ajax({
        url: "json/json.php?action=getUsersForRole&role_id=" + roleId,
        type: "GET",
        dataType: "json",
        success: function(response) {
            if (response.response && response.response.result === true) {
                var users = response.data;
                var options = '<option value="">-- Vyberte uživatele --</option>';

                if (users && users.length > 0) {
                    users.forEach(function(user) {
                        options += '<option value="' + user.id + '" data-displayname="' + user.displayName + '">' + user.displayName + '</option>';
                    });
                } else {
                    options += '<option disabled>Žádní uživatelé nejsou k dispozici pro tuto roli</option>';
                }

                $("#assigned_user_select").html(options).prop("disabled", false).trigger("change");
            } else {
                $("#assigned_user_select").html('<option disabled>Chyba při načítání uživatelů</option>').prop("disabled", true).trigger("change");
            }
        },
        error: function() {
            $("#assigned_user_select").html('<option disabled>Chyba při načítání uživatelů</option>').prop("disabled", true).trigger("change");
        }
    });
}

function selectUser() {
    var selected = $("#assigned_user_select").select2('data')[0];
    if (selected && selected.id) {
        // Update parent form
        parent.$("#tiket_form_assigned_user_id").val(selected.id);
        parent.$("#tiket_form_prirazeno_displayName").val(selected.text);

        // Close fancybox
        parent.Fancybox.close(false);
    } else {
        alert("Vyberte uživatele");
    }
}
</script>