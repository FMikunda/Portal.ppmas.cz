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

$role = $category["primary_user_role"];
if (empty($role)) {
    die("Kategorie nemá definovanou primární roli");
}

$users = user_GetUsersForSubject($subject_id, $role);

?>

<div style="padding: 20px; min-width: 400px;">
    <h4 class="fg-dark"><span class="mif-user-check"></span> Výběr přiřazení</h4>
    <hr class="bg-crimson"/>

    <div class="row">
        <div class="cell">
            <label>Kategorie: <strong><?php echo htmlspecialchars($category["category_name"]); ?></strong></label>
        </div>
    </div>

    <div class="row mt-2">
        <div class="cell">
            <label>Vyberte uživatele pro přiřazení:</label>
            <div class="input-control select full-size">
                <select id="assigned_user_select" style="width: 100%;">
                    <option value="">-- Vyberte uživatele --</option>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user["id"]; ?>" data-displayname="<?php echo htmlspecialchars($user["displayName"]); ?>">
                                <?php echo htmlspecialchars($user["displayName"]); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option disabled>Žádní uživatelé nejsou k dispozici pro tuto kategorii</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="cell text-right">
            <button class="button success" onclick="selectUser();" <?php echo empty($users) ? 'disabled' : ''; ?>>Vybrat</button>
            <button class="button" onclick="parent.$.fancybox.close();">Zrušit</button>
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
        parent.$.fancybox.close();
    } else {
        alert("Vyberte uživatele");
    }
}
</script>