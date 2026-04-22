<?php

?>


 <form name="helpdesk_ticket_form" action="savedata.php" id="form_ticket_category" method="POST">
        <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_ticket_category"/>
        <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$ticket["ticket_id"];?>"/>
        <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>


<div>
    <h3 class="text-light fg-steel"><span class="mif-folder-open2 icon"></span> Změna kategorie požadavku</h3>
    <hr/>
</div>


<div class="grid m-0 pr-4 p-0">
        <div class="row bg-light">
            <div class="cell-5 text-center  m-0 p-0">
                <?php
                echo "<h4 class=\" text-light m-0 p-0 mt-2 fg-dark\">".$ticket["category_name"]."</h4>";
                ?>
            </div>
            <div class="cell-2 text-center m-0 p-0 ">
                <h4 class='  p-0 m-0'><span class="mif-forward mif-3x fg-gray icon text-light"></span></h4>
            </div>
            <div class="cell-5 text-center">
                <div class='mt-1 '>
                <?php
                    echo "<Select name='category'  id=\"form_newcategory\" style='width:98%'>";
                    echo "<option></option>";
                    HelpdeskGetCategories(list_HelpdeskCategories($ticket["category_id"],true));
                    echo "</select>";
                ?>
                </div>
            </div>
        </div>
<div class="row">
    <div class="cell">
        
        <h4 class="text-light fg-dark" id="poznamkaText">Poznámka</h4>
        <span id="poznamkaVyreseno" class="fg-lightRed " style="display:none"><span class="mif-warning icon>"></span> Poznámku vidí majitel v Klientské zóně</span>
        <span id="poznamkaPovinne" class="fg-lightRed " style="display:none"><span class="mif-warning icon>"></span></span>
        <span id ="notifyRequestorWarning" style="display:none;" class="text-light align-center fg-orange"><span class="icon mif-mail-read"></span> Žadatel obdrží email s poznámkou ! </span> 
        
        
        <div class="input-control textarea full-size">
            <textarea name="poznamka" id="poznamkaTextarea" rows='3'></textarea>
        </div>
    </div>
</div>
<div class="row">
    <div class="cell-9">
        <div class='text-left'><input type='checkbox' name='reassignTicket' id='form_reassignTicket' data-role='checkbox' value='1'  data-cls-caption='fg-red text-bold' data-caption='Změnit přiřazení požadavku na základě nové kategorie'/></div>
    </div>
    <div class='cell-3 text-right'>
        <button id='buttonSaveUnit'  class='button large success mr-3' onclick="return HelpdeskSaveData('form_ticket_category')">Uložit</button>
    </div>
</div>
</form>

        
<script>
    $(document).ready(function () {
        $("#form_newcategory").select2({
            placeholder: "Zvolte novou kateogirii"
        });
    });
</script>