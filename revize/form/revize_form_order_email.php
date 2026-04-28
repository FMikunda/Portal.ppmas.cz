<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

  $revizeParent         = RevizeGetParentRevizeByRenewId($id);
  $revize               = RevizeGetRecord($id);
  $spravceList          = RevizeGetSpravceEmailBySubjectId($revize["subject_id"]);
  $attachments          = RevizeGetDocuments($revize["id"],"M");


if (!IsSet($formError)) $formError=Array();

if ($type=="O"){
    $dateTill = DateTime::createFromFormat("Y-m-d", $revizeParent["validTill"])->format("d.m.Y");
    if ($isUrgency == 1){
        $subject = "Urgence objednávky: ".$GLOBALS["config"]["sklonovani"][$revizeParent["type"]][0]." ".$revizeParent["template_name"]." na objektu ".$revizeParent["subject_address_street"];
        $buttonHeader = "Odeslat urgenci";
        $orderDate = DateTime::createFromFormat("Y-m-d", $revize["order_date"])->format("d.m.Y");
        $ordertext = "Dobrý den,\n\nurguji u Vás objednávku ".$GLOBALS["config"]["urgence"][$revizeParent["type"]]["urguji"]." &quot;".$revizeParent["template_name"]."&quot; zaslanou dne ".$orderDate." na objektu ".$revizeParent["subjectName"]." (".$revizeParent["subject_address_street"].").\n\nProsím o informaci, kdy ".$GLOBALS["config"]["urgence"][$revizeParent["type"]]["provedena"]." provedena a zároveň o zaslání protokolu. ";
    }else{
        $subject = "Objednávka: ".$GLOBALS["config"]["sklonovani"][$revizeParent["type"]][0]." ".$revizeParent["template_name"]." na objektu ".$revizeParent["subject_address_street"];
        $buttonHeader = "Odeslat objednávku";
        $ordertext = "Dobrý den,\n\nobjednávám u Vás ".$GLOBALS["config"]["objednavka"][$revizeParent["type"]]["objednavam"]." &quot;".$revizeParent["template_name"]."&quot; na objektu ".$revizeParent["subjectName"]." (".$revizeParent["subject_address_street"].").\n\nPlatnost ".$GLOBALS["config"]["objednavka"][$revizeParent["type"]]["platnost"]." končí ".$dateTill.", prosím o ".$GLOBALS["config"]["objednavka"][$revizeParent["type"]]["provedeni"]." nejpozději do tohoto data.\n\nPro domluvu termínu a zpřístupnění objektu kontaktujte ...................... a následně mi prosím sdělte termín ".$GLOBALS["config"]["objednavka"][$revizeParent["type"]]["termin"].".";
        
    }
}else if ($type =="P"){
    $subject = "Urgence protokolu: ".$GLOBALS["config"]["sklonovani"][$revizeParent["type"]][0]." ".$revizeParent["template_name"]." na objektu ".$revizeParent["subject_address_street"];
    $buttonHeader = "Odeslat urgenci";
    $orderDate = DateTime::createFromFormat("Y-m-d", $revize["order_date"])->format("d.m.Y");
    $ordertext = "Dobrý den,\n\nurguji u Vás protokol k provedene revizi/servisu/kalibraci, dle objednavky ze dne ".$orderDate." na objektu ".$revizeParent["subjectName"]." (".$revizeParent["subject_address_street"].").\n\n";
}

?>



<div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2"><?php echo $subject ?></h2></div>
<hr class="bg-darkGray"/>
    
<form name="invoiceHeader" action="savedata.php" id="revize_renew_process" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" id="form_action" value="revize_order_email"/>
    <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $id;?>"/>
    <input type="hidden" name="type" value="<?php echo $type?>" id="form_type"/>
    <input type="hidden" name="isUrgency" value="<?php echo $isUrgency?>" id="form_isUrgency"/>
    <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>

<div class="grid">
    <div class="row">
        <div class="cell bg-lightGray">
            <div id="emailReplyCompose">
                <div class="row">
                    <div class="cell-2 text-right">Od:</div>
                    <div class="cell-10">ppm_objednavka@ppmas.cz</div>
                </div>
                <div class="row" >
                    <div class="cell-2 text-right mt-2">Komu : </div>
                    <div class="cell-10"><input type="text" autocomplete='off' class="metro-input" style="width:250px" name="recipients"  value="<?php echo $revize["contactEmail"];?>" id="form_recipients"/></div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;">
                    <div class="cell-2 text-right mt-2">Kopie:</div>
                    <div class="cell-10"><input type="text" autocomplete='off' class="metro-input" style="width:250px" name="cc"  value="<?php echo $spravceList;?>" id="form_cc"/></div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;">
                    <div class="cell-2 text-right mt-2">Předmět:</div>
                    <div class="cell-10"><input type="text" autocomplete='off' class="metro-input" style="width:650px" name="subject"  value="<?php echo $subject?>" id="form_subject"/></div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;">
                    <div class="cell-2 text-right mt-2">Příloha:</div>
                    <div class="cell-10">
                        <select id="renew_order_attachement" name="attlist[]" multiple="multiple" style='width:95%'> 
                            <?php 
                                foreach($attachments as $k=>$v){
                                    echo "<Option value='".$v["revize_document_id"]."'>".$v["displayName"]."</OPTION>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;" id="emailReplyFormRow">
                        <h4 class="mt-3 mb-0 p-0">Text Emailu:</h4>
                        <textarea class="m-5" rows="15" cols="90" name="emailText">
<?php echo $ordertext ?>


Děkuji za spolupráci, s pozdravem

<?php echo $_SESSION["displayName"]?>

správa objektu

Prague Property Management, a. s.
Československého exilu 2288/38, 143 00 Praha 4


                        </textarea>
                    </form>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;" id="emailReplyButtonRow">
                        <div class="cell text-center align-center">
                            <button class="command-button success  rounded m-1" onclick="return revizeSubmitOrder('revize_renew_process');">
                                <span class="mif-mail icon"></span>
                                <span class="caption">
                                    <?php echo $buttonHeader ?>
                                    <small></small>
                                </span>
                            </button>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>





        </div>
</div>

<script>

    $(document).ready(function(){
            $("#renew_order_attachement").select2();

    });


</script>
