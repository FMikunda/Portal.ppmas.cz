<?php
 // Vyhledame majitele v seznamu osob - Priradime osobu k emailu
$units   = @person_GetOwnershipUnitsByPersonId($person["person_id"]);
$ix = GetSklovnovaniIndex(count($units)+0);

?>
  <h3 class='fg-emerald'> <span class='mif-contacts-mail fg-emerald'></span> <?php echo $person["name"];?></h3>
<hr class='bg-emerald'/>

<style>
    .tabs-expand > ul.tabs-list > li.active {
        background: #024ea4 !important;
        color:#ffffff;
    }
    .tabs-expand > ul.tabs-list > li {
        background: #979696ff !important;
        color:#ffffff;
    }
    .tabs-expand > ul.tabs-list > li:hover {
        background: #5ebdec !important;
        color:#ffffff;
    }
    
</style>

<ul data-role="tabs" data-tabs-type="" data-expand="true">
    <li class='mr-2 text-small'><a href="#seznamJednotek">Seznam Jednotek</a></li>
    <li class='mr-2 text-small'><a href="#HistorieKomunikace">Historie Komunikace</a></li>
    <li class='mr-2 text-small'><a href="#Pozadavky">Historie požadavků</a></li>
</ul>
<hr class='bg-darkCyan'/>




<div class='grid' id='seznamJednotek'>
  <?php
    if ($units){
        echo "      <div class='row'>
                        <div class='cell'><h5> <span class='mif-search fg-gray mt-0 pt-0'></span> Seznam jednotek</h5></div>
                        <div class='cell text-right mr-10'><h6 class='m0 p0'>".$config["sklonovani"]["nalezen"][$ix]." ".count($units)." ".$config["sklonovani"]["zaznam"][$ix]." </h6></div>
                    </div>";
        echo"       <div class='row'>
                        <div class='cell'>";
        echo "              <table class='table compact striped row-hover'>";
        echo "                  <thead><tr><th width='30'></th><th>Jméno</th><th>Objekt</th><th>VS</th><th>Jednotka</th><th>Vztah</th></thead><tbody>";
        foreach($units as $d){
            echo "<tr style='cursor:pointer' onclick='setOwnership(".$d["ownership_unit_id"].")'>";
            echo    "<td><input type='radio' id='test".$d["ownership_unit_id"]."' data-role='radio' onclick='setOwnership(".$d["ownership_unit_id"].")' name='ownership_unit_id' value='".$d["ownership_unit_id"]."'/></td>";
            echo    "<td>".$d["ownership_name"]."</td>";
            echo    "<td>".$d["address_street"]."</td>";
            echo    "<td>".$d["vs"]."</td>";
            echo    "<td>".$d["unit_name"]."<br/><small>".$d["usage_type"]."</small></td>";
            echo    "<td>".$d["ownership_group_name"]."</td>";
            echo "</tr>";
        }
        echo "</tbody></table></div></div>";
        echo "<div class='row'>
                <div class='cell'>
                    <button id='buttonSaveUnit' style='display:none' class='button success mr-3' onclick='AjaxReloadContent(\"ajax.php?action=ticket_from_email&id=".$email["id"]."&unit_id=\"+$(\"#ownership_unit_id\").val(),\"emailProcessRightSideFull\")'>Vytvořit požadavek</button>
                </div>
                <div class='cell text-center'>
                    <button class='button  warning mr-3'  onclick='AjaxReloadContent(\"ajax.php?action=ticket_from_email&id=".$email["id"]."\",\"emailProcessRightSideFull\")'>Založit požadavek bez jednotky</button>
                </div>
            </div>";
    }else{
        echo "<div class='row'><div class='cell'>";
        echo "  <div class='text-center'>Osoba nemá přiřazené žádné jednotky</div>";
        echo "   </div></div>";
    }
    ?>
</div>
<div id="HistorieKomunikace">
    Historie Komunikace

</div>

<div id="Pozadavky">
    Historie pozadavku
</div>

<input type="hidden" autocomplete='off' name="action" id="ownership_unit_id" value="ownership_unit_id"/>



<script>

function setOwnership(id){
    $("#ownership_unit_id").val(id);
    $("#buttonSaveUnit").show();
    $("#test"+id).prop("checked",true);

}


$(document).ready(function(){

 

});

</script>