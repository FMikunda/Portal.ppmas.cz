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
    <h4 class="fg-dark"><span class="mif-user-check"></span> Změna přiřazení</h4>
    <hr class="bg-crimson"/>

    <div class="row">
        <div class="cell">
            <label>Kategorie: <strong><?php echo htmlspecialchars($category["category_name"]); ?></strong></label>
        </div>
    </div>

    <div class="row mt-2">
        <div class="cell-12">
            <label>Vyberte uživatele:</label>
            <div class="input-control select full-size">
                <select id="assigned_user_select" style="width: 100%;" >
                    <?php list_HelpdeskUsers(null); ?>
                </select>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="cell-6 text-left">
            <button class="button" onclick="parent.$.fancybox.close();">Zrušit</button>
        </div>
        <div class="cell-6 text-right">
            <button class="button success" onclick="selectUser();" id="select_button" >Vybrat</button>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $("#assigned_user_select").select2({
        placeholder: "Vyberte uživatele",
        allowClear: true
    });

   
});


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