<?php
session_start();
include ("config.php");


include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_helpdesk.php");



if (!securityCheckRoleAccess(Array("podatelna"))){
    Header("Location:index.php");
    die();
}


if (!IsSet($_GET["id"])) die();
$id = intval($_GET["id"]);

$email = HelpdeskGetEmailById($id);
$attachments = HelpdeskGetEmailAttachments($email["id"]);

?>



<!DOCTYPE html>
<html lang="en">
  <head>
  <?php require_once("header.php"); ?>

 </head>
  <body>

<div class="container-flex" id="mainContent"> 
    <div class="row border-bottom boder-size-4 bd-<?php echo $config["color"]?>">
        <div class="cell-8">
            <h2 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-envelop fg-<?php echo $config["darkColor"]?>"></span> Zpracování emailu<small class="text-light fg-<?php echo $config["color"]?>"> </small></h2>
        </div>
        <div class="cell-4 text-right pr-6">
            <button class="button alert"    onclick="HelpdeskConfirmAction('helpdesk_email_ignore')">Ignorovat email </button>
            <button class="button primary"  onclick="AjaxReloadContent('ajax.php?action=email_quickresponse&id=<?php echo $email['id']?>','emailProcessRightSideFull')">Rychlá Odpověd </button>
            <button class="button primary"  onclick="AjaxReloadContent('ajax.php?action=email_quickforward&id=<?php echo $email['id']?>','emailProcessRightSideFull')">Přeposlat email</button>
            <button class='button info'     onclick='AjaxReloadContent("ajax.php?action=newticket_quickemail&id=<?php echo $email["id"];?>","emailProcessRightSideFull")'>Rychlý požadavek</button>
             <form name="helpdesk_email_ignore" action="savedata.php" id="helpdesk_email_ignore" method="POST">
                <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_email_ignore"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $email["id"];?>"/>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="cell-6 border-right bd-darkGray border-size-2 " style="height:100%" >
            <h4 class="text-light m-0 p-0"><?php echo $email["subject"];?></h4>
            <div class="row border-bottom bd-darkGray border-size-1" >
                <div class="cell-md-6 ">
                        Od : <span class="text-bold"><?php echo $email["senderEmail"];?></span>
                </div>
                <div class="cell-md-6 text-right" >
                    <?php echo $email["receivedDateTime"];?>
                </div>
            </div>
            <div class="row border-bottom bd-darkGray border-size-1" >
                <div class="cell">
                    <?php
                        if ($attachments){
                            foreach($attachments as $att){
                                $path = "getfile.php?action=getEmailAttachment&id=".$att["id"];
                                echo "  <button class=\"attachmentButton small button bg-lightCyan m-1 ml-2 fg-white\" id=\"attachment-".$att["id"]."\"  onClick=\"window.open('".$path."','_blank')\"'>
                                            <span class=\"mif-attachment\"></span>&nbsp;".$att["name"]."</button>";
                            }
                        }else{
                            echo "<div class='remark p-2 m-0 info fg-darkCyan'>Email neobsahuje přílohy</div>";
                        }
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="cell" style="height:100%; height:30rem">
                    <iframe class=" full-size" style="width:99%; height:100%" src="<?php echo $config["attUrlPath"]."/eml/".$email["emailHash"]."plain" ?>">

                    </iframe>
                    
                </div>
            </div>
        </div>
        <div class="cell-6 p-3" id="emailProcessRightSideFull">
            <div class="row">
                <div class="cell" id="emailProcessRightSide">
                   <?php 
                        require_once("view/partial/email_process_start.php");
                    ?>
                </div>
            </div>  
        </div>
    </div>
</div>




</body>
</html>