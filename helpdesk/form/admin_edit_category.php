<?php

?>


 <form name="helpdesk_category_form" action="savedata.php" id="admin_edit_category" method="POST">
        <input type="hidden" autocomplete='off' name="action" id="form_action" value="admin_edit_category"/>
        <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$category["category_id"];?>"/>
        <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>


<div>
    <h3 class="text-light fg-steel"><span class="mif-folder-open2 icon"></span> Editace kategorie</h3>
    <hr/>
</div>


<div class="grid m-0 pr-4 p-0">
    <div class="row">
       <div class="cell-4 text-right">
            <h6 class='mt-1 text-light fg-drakGrey'>Název kategorie</h6>
        </div>
        <div class="cell-8">
            <div class="input-control text full-size">
                <input type="text" name="category_name" value="<?php echo htmlspecialchars($category["category_name"]); ?>" style="width:100%" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right">
            <h6 class='mt-1 text-light fg-drakGrey'>Status</h6>
        </div>
        <div class="cell-8">
                <div class="input-control checkbox">
                    <label>
                        <input type="checkbox" name="active" value="1" <?php echo $category["active"] ? 'checked' : ''; ?>>
                        <span class="check"></span>
                    </label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right">
            <h6 class='mt-1 text-light fg-drakGrey'>Primární role</h6>
        </div>
        <div class="cell-8">
            <div class="input-control full-size">
                <select name="primary_user_role" id="primaryUserRole" data-type="select2" style="width:100%;">
                    <option value=""></option>
                    <?php list_HelpdeskUserRoles("spravce", @$category["primary_user_role"], 1); ?>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="cell-6">
            <button type="button" class="button bg-gray fg-white" onclick="parent.$.fancybox.close();">Zrušit</button>
        </div>
        <div class="cell-6 text-right">
            <button type="submit" class="button success" onclick="HelpdeskSaveData('admin_edit_category'); return false;">Uložit</button>
            
        </div>
    </div>
</div>

</form>

<script>
    $(document).ready(function(){
        if (typeof $.fn.select2 !== 'undefined') {
            $('#primaryUserRole').select2({ width: '100%' });
        }

        $('#primaryUserRole').select2({ width: '100%', placeholder: 'Vyberte primární roli', allowClear: true });

        $('#form_edit_category').on('submit', function(e){
            e.preventDefault();
            var formData = $(this).serialize();
            $.post('savedata.php', formData, function(response){
                var res = JSON.parse(response);
                if(res.result){
                    alert('Kategorie byla úspěšně aktualizována');
                    parent.location.reload();
                } else {
                    alert('Chyba: ' + res.message);
                }
            });
        });
    });
</script>