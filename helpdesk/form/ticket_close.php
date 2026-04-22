<?php

$closedState = HelpdeskGetStateById(99);
?>

<form name="helpdesk_ticket_form" action="savedata.php" id="form_ticket_close" method="POST">
        <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_ticket_close"/>
        <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$ticket["ticket_id"];?>"/>
        <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>
        <input type="hidden" autocomplete='off' name="state" id="form_state" value="<?php echo @$closedState["state_id"];?>"/>

<div>
    <h3 class="text-light fg-emerald"><span class="mif-checkmark icon"></span> Uzavření požadavku</h3>
    <hr/>
</div>

<div class="grid m-0 pr-4 p-0">
        
<div class="row">
    <div class="cell">
        <h4 class="text-light fg-dark" id="poznamkaText">Popis vyřešení požadavku</h4>
        <span id="poznamkaPovinne" class="fg-lightRed"><span class="mif-warning icon"></span> Poznámka je povinná.</span>
        <div class="input-control textarea full-size">
            <textarea name="poznamka" id="poznamkaTextarea" rows='3'></textarea>
        </div>
    </div>
</div>
<div class="row">
    <div class='cell text-right'>
        <button id='buttonSaveUnit'  class='button large success mr-3' onclick="return HelpdeskSaveData('form_ticket_close')">Uzavřít</button>
    </div>
</div>
</form>
