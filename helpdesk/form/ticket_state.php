<?php

$states = HelpdeskGetAvailableStates($ticket);

?>


 <form name="helpdesk_ticket_form" action="savedata.php" id="form_ticket_state" method="POST">
        <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_ticket_state"/>
        <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$ticket["ticket_id"];?>"/>
        <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>


<div>
    <h3 class="text-light fg-steel"><span class="mif-cogs icon"></span> Změna stavu požadavku</h3>
    <hr/>
</div>


<div class="grid m-0 pr-4 p-0">
        <div class="row bg-light">
            <div class="cell-5 text-center  m-0 p-0">
                <?php
                echo "<h4 class=\" text-light m-0 p-0 mt-2 fg-".$ticket["state_color"]."\"><span class=\"mif-".$ticket["state_icon"]." icon\"></span> ".$ticket["state_name"]."</h4>";
                ?>
            </div>
            <div class="cell-2 text-center m-0 p-0 ">
                <h4 class='  p-0 m-0'><span class="mif-forward mif-3x fg-gray icon text-light"></span></h4>
            </div>
            <div class="cell-5 text-center">
                <div class='mt-1 '>
                <?php
                    echo "<Select name='state'  id=\"form_newstate\" style='width:98%'>";
                    echo "<option></option>";
                    foreach ($states as $state){
                        echo "<option value='".$state["state_id"]."'>".$state["state_name"].":".$state["state_color"].":".$state["state_icon"]."</option>";
                        $requireNote .= $state["state_id"].":".$state["require_change_note"]."," ;
                        $notifyRequestor .=$state["state_id"].":".$state["require_change_note"]."," ;
                    }
                    echo "</select>";
                    // Vygeneruj JS pole, podle ktoreho se zvyrazni pole poznamky
                    $requireNote = "{".substr($requireNote,0,-1)."}";

                    //Vygeneruj JS pole podle ktereho sa zobrazi Warning - Poznamka se odesle zadateli pozaadavku
                    $notifyRequestor = "{".substr($notifyRequestor,0,-1)."}";
                ?>
                </div>
            </div>
        </div>
<div class="row">
    <div class="cell">
        
        <h4 class="text-light fg-dark" id="poznamkaText">Poznámka</h4>
        <span id="poznamkaVyreseno" class="fg-lightRed " style="display:none"><span class="mif-warning icon>"></span> Poznámku vidí majitel v Klientské zóně</span>
        <span id="poznamkaPovinne" class="fg-lightRed " style="display:none"><span class="mif-warning icon>"></span></span>
        <span id ="notifyRequestorWarning" style="display:none;" class="text-light place-right align-center fg-orange"><span class="icon mif-mail-read"></span> Žadatel obdrží email s poznámkou ! </span> 
        
        
        <div class="input-control textarea full-size">
            <textarea name="poznamka" id="poznamkaTextarea" rows='3'></textarea>
        </div>
    </div>
</div>
<div class="row">
    <div class='cell text-right'>
        <button id='buttonSaveUnit'  class='button large success mr-3' onclick="return HelpdeskSaveData('form_ticket_state')">Uložit</button>
    </div>
</div>
</form>

        
<script>
    var requireNote = <?php echo $requireNote;?>;
    var notifyRequestor = <?php echo $notifyRequestor;?>;

    function formatTiketStav (stav) {
        if (!stav.id) { return stav.text; }
        var parts = stav.text.split(":");
        var $stav = $('<span class=\"fg-'+ parts[1] +'\"><span class=\"mif-'+ parts[2]+' icon\"></span> ' + parts[0] + '</span>');
        return $stav;
    };

    function SaveMe(){
        var poznamka = $("#poznamkaTextarea").val()
        if($("#form_novystav").val() > 0){
            if (requireNote[($("#form_novystav").val())] == 1 && poznamka.length < 5){
                alert ("Poznámka je povinné pole !");
            }else{
                submitFormAndReload("fancyform","fancywindow");
            }
        }else{
            alert ("Vyberte nový stav");
        }
        return false;
    }

    $("#form_newstate").select2({
        placeholder: "Zvolte nový stav",
        templateResult: formatTiketStav,
        templateSelection : formatTiketStav

    });
    
    $("#form_newstate").on("select2:select",function(e){        
      if ($("#form_newstate").val()== 90){
            var showdiv = "#poznamkaVyreseno";
            var hidediv = "#poznamkaPovinne";
      }else{
            var hidediv = "#poznamkaVyreseno";
            var showdiv = "#poznamkaPovinne";
      }

      if (requireNote[($("#form_newstate").val())] == 0){
        $("#poznamkaPovinne").hide();
        $("#poznamkaVyreseno").hide();
      }else{
        $(showdiv).show();
        $(hidediv).hide();
      }

      if (notifyRequestor[($("#form_newstate").val())] == 0){
          $("#notifyRequestorWarning").hide();
      }else{
        $("#notifyRequestorWarning").show();
      }
    })
 

</script>