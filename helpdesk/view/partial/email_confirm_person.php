<?php
 // Vyhledame majitele v seznamu osob - Priradime osobu k emailu

$ix = GetSklovnovaniIndex(count($data)+0);
?>

<h2 class='fg-darkCyan'> <span class='mif-contacts-mail fg-darkCyan'></span> Identifikace odesílatele </h2>
<hr class='bg-cyan'/>
<div class="row">
    <div class="cell">
        <?php
            echo "<h6>" .$config["sklonovani"]["nalezen"][$ix]." ".count($data)." ".$config["sklonovani"]["zaznam"][$ix]." pro <span class='fg-darkCyan'>".$email["senderEmail"]."</span></h6>";
            if ($data){
                echo "<table class='table compact striped row-hover'>";
                echo "<thead><tr><th width='30'></th><th>Objekt</th><th>Jméno</th><th>Telefon</th><th>Adresa</th></thead><tbody>";
                foreach($data as $d){
                    echo "<tr>";
                    echo    "<td><input type='radio' data-role='radio' onClick='$(\"#form_ownership_person_id\").val(this.value);' name='ownership_person_id' value='".$d["ownership_person_id"]."'/></td>";
                    echo    "<td>".$d["address_street"]."</td>";
                    echo    "<td>".$d["name"]."</td>";
                    echo    "<td>".$d["cell_phone"]."</td>";
                    echo    "<td><small>".$d["address_street"]."<br/>".$d["address_zip"].", ".$d["address_city"]."</small></td>";
                    echo "</tr>";
                }
                echo "</tbody></table>";
            }
        ?>
    </div>
</div>
<div class="row">
    <div class="cell">
         <button class="button  success mr-3" onclick="EmailSaveOwnership('helpdesk_email_save_ownership')">Uložit osobu a pokračovat</button>
    </div>
</div>

 <form name="invoiceHeader" action="savedata.php" id="helpdesk_email_save_ownership" method="POST">
    <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_email_save_ownership"/>
    <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $email["id"];?>"/>
    <input type="hidden" autocomplete='off' name="ownership_person_id" id="form_ownership_person_id" value=""/>
</form>