<?php
session_start();
include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."/func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");
include ($podatelnaSvj["rootPath"]."func/func_shared.php");

if (!securityCheckRoleAccess(Array("podatelna"))){
    Header("Location:index.php");
    die();
}


$data = Array();
$dataSource = "NULL";
$mode = "validate";

// Validace prilohy
If (IsSet($_GET["attId"])){
    $attId = $_GET["attId"];
    $attachment     = PodatelnaSvjGetEmailAttachmentById($attId);
    $email          = PodatelnaSvjGetEmailByAttachmentId($attId);

    $attachments   = PodatelnaSvjGetEmailAttachments($email["id"]);
}
?>



<!DOCTYPE html>
<html lang="en">
  <head>
<?php
    require_once("header.php");
?>

 </head>
  <body class="admin">

<?php //require_once("navigation.php"); ?>



<div class="container-flex ">



    <div class="row bg-lightGray">
        <div class="cell-3 pl-3 ">
            <h1 class="text-normal m-0 p-0 ml-5">Zpracování faktury  </h1>
          
        </div>
        <div class="cell-5 mt-3 ">

        <?php

            if ($attachment["state"]==50){
                echo "<h4 class='text-light fg-crimson m-0 p-0' ><span class='mif-warning fg-red'></span> Neschváleno správcem</h4><div class='fg-red pl-10'>".$attachment["note"]."</div>";
            }else{
                echo "
                    <div class='text-bold'>
                        <small class='text-bold'><span class=''><span class='icon mif-mail'></span>".$email["senderEmail"]."</span> | ".$email["subject"]."</small> <small class='place-right'>".$email["receivedDateTime"]."</small><br/><small class='fg-dark text-light'>".htmlspecialchars($email["bodyPreview"])."</small>
                    </div>";

            }
        ?>
           
        </div>
        <div class="cell-2 ">
            <div class="place-right ">
                    <h1 class="text-center text-light m-0 p-0 fg-<?php echo $attachment["typeColorText"]?>">
                        <span class="mif-<?php echo $attachment["typeIcon"]?>" title="<?php echo $attachment["typeName"]?>"></span></h2>
                        <div class="fg-<?php echo $attachment["typeColorText"];?> text-small text-center"><?php echo $attachment["typeName"]?></div>
            </div>
        </div>
        <div class="cell-2 ">
           
            <?php 
                if (isset($extractData) && $extractData["confidentScore"]>0){
                    $score =PodatelnaSvjGetExtractScore($extractData["confidentScore"]);
                    echo "<div class=\"place-right \">
                            <h1 class=\"text-center text-light m-0 p-0 fg-".$score["color"]."\">
                            <span class=\"mif-".$score["icon"]."\" title=\"Vysledni skore: ".$extractData["confidentScore"]."\"></span></h1>
                            <div class=\"fg-".$score["color"]." text-small text-center\">Skóre: ".($extractData["confidentScore"]*100)." %</div>
                            </div>";
                }
            // Pokud se jedna o Automaticke Zpracovani
            ?>
           
        </div>
    </div>
    <div class="row bg-lightGray p-1 border-top bd-darkGray border-size-1">
        <div class="cell-3">
            <h6 class='fg-emerald ml-5 mb-0 pt-2' id='attachmentName'><?php echo $attachment["name"]?></h6>
        </div>
        <div class="cell-9  ">
            <?php
                if ($attachments){
                    foreach($attachments as $k=>$v){
                        if ($v["id"]!=$attId && $v["type"]!=90) continue;
                        $txt    = strlen($v["name"]>20) ? substr($v["name"],0,20)." ..." : $v["name"];
                        $type   = $v["id"]==$attId ? "success" : "info";
                        $color  = $v["id"]==$attId ? "emerald" : "cyan";
                        $title  = $v["id"]==$attId ? "Hlavní faktura" : "Příloha";
                        echo "<button class='button ".$type." mr-2' title='".$title." - ".$v["name"]."' onClick=\"reloadPDF('".$v["id"]."','".$color."','".$txt."')\" >".$txt."</button>";
                    }
                }
            ?>
        </div>
    </div>

    <div class="row">
        <!-- PDF -->
        <div class="cell-5 border-top border-right bd-darkGray border-size-2 " style="height:800px !important" id="attachmentPreview">
            <embed  src="getfile.php?action=podatelnasvj_getEmailAttachment&id=<?php echo $attachment["id"];?>"  width="100%" height="100%"/>
        </div>

        <!-- ZPRACOVANI -->
        <div class="cell-7  border-top bd-darkGray border-size-2 p-2" id="dataToDisplay">
            
            <?php
                // Start with Header
                $mode = "podatelna";
//                $invoice_id=131;
                include ("view/form_invoice_header.php");
            ?>

        </div><!-- end right cell-->
    </div> <!--end top row-->
</div> <!-- end container-->
    

<script>



function addSupplier(){
        var ic = $("#newSupplierIC").val();
        var c = $("#supplierCountry").val();
        if (ic ==""){
            $("#newSupplierError").show();
        }else{
            var data="action=newsupplier&ic="+ic+"&c="+c;
            var response = processRequest(data,true);
            console.log("Returned value: "+response);
            if ( response == true){
                $("#newSupplierError").hide();
                $("#newSupplierIC").val("");
                console.log("post-processing");
                var supplier = AjaxLoad("json/json.php?action=supplier_getSupplierByIC&ic="+ic, "json");
                if (supplier){
                    console.log ("Add new supplier to Select");
                    console.log(supplier);
                    var data = {id: supplier.supplier_id,text: supplier.name};
                    var newOption = new Option(supplier.name + ' (IC:'+ supplier.ic+')', supplier.supplier_id,true,true);
                    $('#formVendor').append(newOption).trigger('change');
                }
            }
            
        }
}



    






  




</script>



</div>
</body>
</html>