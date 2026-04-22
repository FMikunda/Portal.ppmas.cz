<?php
session_start();
include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");
include ($podatelnaSvj["rootPath"]."func/func_shared.php");

$invoice    = PodatelnaSvjGetInvoiceBasicById($_GET["invoice_id"]);
$attachment = PodatelnaSvjGetInvoicePrimaryAttachment($_GET["invoice_id"]);
$attachments= PodatelnaSvjGetInvoiceAttachments($_GET["invoice_id"]);

if ($attachment){
    $extractData    = @$attachment["requestId"]!="" ? PodatelnaSvjGetInvoiceExractData($attachment["requestId"]) : false;
}


?>



<!DOCTYPE html>
<html lang="en">
  <head>
<?php
    require_once("header.php");
?>
<script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/jquery-ui.min.js"></script>
<link rel="stylesheet" href="<?php echo  $podatelnaSvj["urlPath"]?>/css/jquery-ui.min.css">
 </head>
  <body class="admin">

<?php //require_once("navigation.php"); ?>






<div class="container-flex pt-0 ">

    <div class="row bg-lightGray">
        <div class="cell-5">
            <h1 class="text-normal ml-5">Faktura ke schválení</h1>
        </div>
        <div class="cell-5 ">
            <div class="text-bold"><h1 class="text-light"><?php echo $invoice["draftId"];?></h1></div>
        </div>
        <div class="cell-2 pt-5 pr-10">
        <div class="place-right ">
            <button class="button warning large rounded" onClick="return returnInvoiceDraft(<?php echo $_GET["invoice_id"]?>)">Vrátit na podatelnu</button>
            </div>
        </div>
    </div>
    <div class="row bg-lightGray p-1 border-top bd-darkGray border-size-1">
        <div class="cell-3">
            <h6 class='fg-emerald ml-5 mb-0 pt-2' id='attachmentName'><?php echo $attachment["name"]?></h6>
        </div>
        <div class="cell-5  ">
            <?php
                if ($attachments){
                    foreach($attachments as $k=>$v){
                        $txt    = strlen($v["name"]>20) ? substr($v["name"],0,20)." ..." : $v["name"];
                        $type   = $v["isPrimary"]==1 ? "success" : "info";
                        $color  = $v["isPrimary"]==1 ? "emerald" : "cyan";
                        $title  = $v["isPrimary"]==1 ? "Hlavní faktura" : "Příloha";
                        echo "<button class='button ".$type." mr-2' title='".$title." - ".$v["name"]."' onClick=\"reloadInvoicePDF('".$v["id"]."','".$color."','".$txt."')\" title=\"".$v["name"]."\">".$txt."</button>";
                    }
                }
            ?>
        </div>
        <div class="cell-4 fg-crimson">
            <?php
                if (@$invoice){
                    if ($invoice["internalNote"]!=""){
                        echo "<span class='text-small p-0 m-0 text-bold fg-crimson'><span class='mif-bubble'></span> Interní poznámka</span><h6 class='m-0 p-0'>".$invoice["internalNote"]."</h6>";
                    }
                }
            ?>
        </div>
    </div>
    <div class="row">
        
        <div class="cell-5  border-top border-right bd-darkGray border-size-2" style="height:800px !important"  id="attachmentPreview">
            <embed src="getfile.php?action=podatelnasvj_getInvoiceAttachment&id=<?php echo $attachment["id"];?>"  width="100%" height="100%"/>
        </div>

        <div class="cell-7 p-5 border-top bd-darkGray border-size-2 " id="dataToDisplay">
            
            <?php 
              $sqlData = $invoice;
              $dataSource = "SQL";
              $mode = "verify";
              //$invoice_id=134;
              include("view/form_invoice_header.php");
            ?>



        </div><!-- end right cell-->


    </div> <!--end top row-->
</div> <!-- end container-->
    





<script>
    function reloadInvoicePDF(file,color,txt){
    $("#attachmentPreview").html("<embed id='attPreview' src='getfile.php?action=podatelnasvj_getInvoiceAttachment&id="+ file +"'  width='100%' height='100%'/>");
    $("#attachmentName").removeClass("fg-cyan").removeClass("fg-emerald").addClass("fg-"+color);
    $("attachmentName").html(txt);

}
function returnInvoiceDraft(id){
        Metro.dialog.create({
            title: 'Vrácení Faktury na podatelnu',
            clsTitle: 'fg-white bg-red',
            content: '<h4>Zadejte důvod vrácení faktury:</h4> <input type="text" name="reason" id="form_reason" class="input"/><div id="returnShowError" class="fg-red text-small text-center" style="display:none">Zadejte důvod vrácení faktury</div>',
            clsContent: "bg-light",
            actions: [
                {
                    caption: "Vrátit na podaltenu",
                    cls: "alert",
                    onclick: function(){
                        var reason = $("#form_reason").val();
                        if (reason.length > 5){
                            var data = "action=podatelnasvj_invoiceDraftReturn&id="+ id +"&reason="+ reason;
                            console.log(data);
                            $.ajax({	
                                type: "POST",
                                url: "savedata.php",
                                data: data,
                                dataType: 'JSON',
                                success: function(response) {
                                    if (response.result == true){
                                        var notify = Metro.notify;
                                        notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
                                        notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
                                        notify.reset();
                                        opener.reloadTable();
                                        var infobox = Metro.infobox.create("<h3><span class='mif-done'></span> Faktura byla vrácena na podatelnu</h3><div class='text-center'><button class='button  light large' onclick=' window.close();'>Zavřít okno</button></div>", "success",
                                            {
                                                closeButton:true, 
                                                onOpen: function(){
                                                },
                                                onClose: function(){
                                                    
                                                }
                                        });
                                    }else{
                                        var notify = Metro.notify;
                                        notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
                                        notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
                                        notify.reset();
                                    }
                                    
                                    $(".action-button").each(function(){
                                        $(this).removeClass('active');
                                    });
                                    var table = $("#datatable").DataTable();
                                    table.ajax.reload(null,false);
                                }
                            });
                    

                        }else{
                            console.log("err");
                            $("#form_reason").addClass("bd-red");
                            $("#returnShowError").show();
                        }
                    }
                },
                {
                    caption: "Zrušit akci",
                    cls: "js-dialog-close ml-5",
                    onclick: function(){

                    }
                }
            ]
        });
    return false;
}

</script>

</body>
</html>