<?php

if (!securityCheckRoleAccess(Array("helpdesk"))){
    Header("Location:index.php");
    die();
}

$id         = IsSet($_GET["id"])        ? intval($_GET["id"]) : false;

if (!$id){
    Header("Location:index.php");
    die(); 
}


$email         = RevizeGetInboxEmailById($id);

if (!$email){
    die("data mismatch");
}

// Povol upravy pro navrh revize
$allowEdit =false;
?>


<!DOCTYPE html>
<html lang="en">
  <head>
  <?php require_once("header.php"); ?>
 </head>

<div class="container-fluid pr-2">

    <!-- header -->
    <div class="row  bg-grayWhite  border-radius-10 bd-gray border">
        <div class="cell-5 m-0">
        <h1 class="mb-0 ml-10  text-normal"> <span class="mif-mail-read"></span> Zpracování emailu</h1>

        </div>
        <div class="cell-5 text  mt-1 border-radius-10  yBlue">
            <h4 class="text- m-2 mt-0 text-bold"></h4>
            <h4 class="fg-darkGrayBlue mt-0 p-0 mb-0 text-bold fg-darkCyan"> 
                  	
        </div>
        <?php 
        
        
        ?>
        <div class="cell-2 text-center border-radius-10 pt-4">
           
        </div>
    </div>
    
    <div class="row">
        <div class="cell-8 border-right bd-gray border-size-2 pr-5 " style=""  id="attachmentPreview">
            <div class="grid">
                <div class="row p-0" >
                    <div class="cell-2 text-right">Komu : </div>
                    <div class="cell-10"><?php echo $email["toRecipients"];?></div>
                </div>
                <div class="row" style="">
                    <div class="cell-2 text-right">Kopie:</div>
                    <div class="cell-10"><?php echo $email["ccRecipients"];?></div>
                </div>
                <div class="row">
                    <div class="cell-2 text-right ">Předmět:</div>
                    <div class="cell-10"><?php echo $email["subject"];?></div>
                </div>
                <div class="row">
                    <div class="cell-2 text-right ">Vytvořeno:</div>
                    <div class="cell-10"><?php echo DateTime::createFromFormat("Y-m-d H:i:s", $email["created"])->format("d.m.Y H:i:s") ?></div>
                </div>
                <div class="row bg-lightGray">
                    <div class="cell">Přílohy: 
                        <?php
                            $attachments = json_decode($email["attachmentList"]);
                            if ($attachments){

                                foreach($attachments as $att){
                                    $txt    = strlen($att->name)>30 ? substr($att->name,0,20)." ..." : $att->name;
                                    $type   = "info";
                                    $color  = "cyan";
                                    $title  = "";
                                    echo "<button class='small button ".$type." mr-2' title='".$title." - ".$att->name."' onClick=\"window.open('getfile.php?action=revize_get_email_attachment&id=".$att->attachmentId."','_blank')\" title=\"".$att->name."\">".$txt."</button>";
                                }
                            }else{
                                echo "Email neobsahuje přílohy";
                            }
                        ?>
                    </div>
                </div>
                <div class="row" >
                    <div class="cell">
                        <h4 class="mt-3 mb-0 p-0">Text Emailu:</h4>
                    </div>
                </div>
                <div class="row"  style="border-top:1px #808080 solid; p-1">
                    <div class="cell" style="height:21rem; overflow-y:auto">
                        <pre>
                       <?php
                            // Pokud email obsahuje PRE element, doplnt White space
                            $text = file_get_contents($config["emlPath"]."/".$email["emailHash"]);
                            $text = str_replace("<pre>","<pre style=\"white-space:pre-wrap\">",$text);
                            echo $text;
                        ?>
                        </pre>
                    </div>
                </div>
            </div>
        </div>
        <div class="cell-4 pl-2" id="dataToDisplay">
            <?php
                require_once("form/partial/revize_email_assign_revize.php");
                require_once("form/partial/revize_email_ignore.php");
                
            ?>
            
        </div>
    </div>
</div>

<script>
    function revizeGetSpravce4Objekt(){
        if ($("#form_subject").val()!=""){
            var url = "json/json.php?action=get_spravce4objekt&role=spravce&subject_id="+ $("#form_subject").val();
            var data = AjaxLoadData(url,'json');
            var color = "";
            var text = "";
            if (data){
                if (data.length>0){
                    text = data.map(function(val) {return val.text;}).join(', ');
                    color = "emerald";
                     $("#button_spravce").show();
                }else{
                    text = "Objekt nemá správce";
                    color = "red";
                    $("#button_spravce").hide();
                }
                
            }else{
                text = "Chyba dat";
                color = "red";
                $("#button_spravce").hide();
            }
            $("#populate_spravce").html(`<span class='fg-`+color+`'>`+text+`</span>`);
        }
    }



    


</script>

