<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."func/security.php");

if (!securityCheckRoleAccess(Array("spravce"))){
    Header("Location:index.php");
    die();
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require_once("header.php"); ?>
    </head>
    <body>
        <?php require_once("navigation.php"); ?>


        <div class="container-flex p-20">

            <div class="row">
                <div class="cell-8">
                    <h1 class="fg-dark"><span class="mif-location-city "></span> Revize Šablony </h1>
                </div>
                <div class="cell-4  text-right mt-5">
                    <a href="#" onclick="Fancybox.show([{src:'#newTemplate',type:'inline'}])"><span class="icon mif-plus"></span> Přidat záznam</a>
                  
                </div>
            </div>
            <div class="row">
                <div class="cell">
                <hr class="bg-crimson"/>
                    <table id="datatable" class="table compact row-hover border striped row" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Název</th>    
                                    <th width='200'>Platnost Revize</th>  
                                    <th wisth='200'>Připomínka obnovy revize</th>    
                                    <th width='200'>Počet revizí (Akt/Neakt)</th>    
                                    <th width='100'>Status</th>
                                </tr>
                            </thead>
                    </table>
                </div>
            </div>
        </div>


        <div class="grid" id="newTemplate" style="width:700px; display:none">
            <div class="row">
                <div class="cell">
                    <h2> <span class="mif-plus"></span> Přidat Šablonu</h2>
                </div>
            </div>
            <div class="row">
                <div class="cell-3 text-right"> Název </div>
                <div class="cell-9">
                    <input class="" type="text" name="nazev" id="newTemplateName" style="width:80%"/>
                    <div class="fg-red text-small text-left" style="display:none" id="newTemplateNameError">Zadejte název</div>
                </div>
            </div>
            <div class="row">
                <div class="cell-3 text-right"> Typ </div>
                <div class="cell-9">
                    <input type="radio" data-role="radio" name="type" value="r" id="newTemplateTypeR" data-caption="Revize">
                    <input type="radio" data-role="radio" name="type" value="s" id="newTemplateTypeS" data-caption="Servis">
                    <input type="radio" data-role="radio" name="type" value="k" id="newTemplateTypeK" data-caption="Kalibrace">
                    <div class="fg-red text-small text-left" style="display:none" id="newTemplateTypeError">Zvolte typ</div>
                </div>
            </div>
            <div class="row">
                <div class="cell-3 text-right"> Platnost </div>
                <div class="cell-9">
                    <input class="" type="number" name ="interval" id="newTemplateInterval"/>
                    <div class="fg-red text-small text-left" style="display:none" id="newTemplateIntervalError">Zvolte hodnotu</div>
                
                    <input type="radio" data-role="radio" name="unit" value="d" id="newTemplateUnitDay" data-caption="Den">
                    <input type="radio" data-role="radio" name="unit" value="m" id="newTemplateUnitMonth" data-caption="Měsíc">
                    <input type="radio" data-role="radio" name="unit" value="r" id="newTemplateUnitYear" data-caption="Rok">
                    <div class="fg-red text-small text-left" style="display:none" id="newTemplateUnitError">Zvolte hodnotu</div>
                </div>
            </div>
            <div class="row">
            <div class="cell-3 text-right"> Připomínka obnovy </div>
                <div class="cell-9">
                <input class="place-left" type="number" name="renewalReminder" id="newTemplateRenewalReminder"/>
                    <small class="place-left ml-2">Zadejte počet dnů </small>
                    <div class="fg-red text-small text-left" style="display:none" id="newTemplateRenewalReminderError">Zvolte hodnotu</div>
                </div>
            </div>
            <div class="row">
                <div class="cell">
                <button class="button primary mt-5" onclick="addTemplate(); return false;">Přidat</button>
                </div>
            </div>
        </div>


        
        
        
        

<script>
    new DataTable('#datatable', {
        ajax: 'json/json.php?action=listTemplates',
        pageLength: 25,
        columns: [
            { 
                data:'name',
            },{ 
                data:null,
                render:  function(data,type,row,meta){
                    return row.repeat_interval +' '+revizeGetUserFriendlyInterval(row.repeat_interval,row.repeat_unit);
                }
            },{ 
                data:'renew_alarm',
            },{
                data:null,
                render:  function(data,type,row,meta){
                    return '';
                }   
                
            },{
                data:null,
                render:  function(data,type,row,meta){
                    var active = row.active
                    return active == 1 ? `<a href="#" onClick="updateSupplier('`+ row.revize_template_id +`',0)" title="Zneaktivnit dodavatele"><span class="fg-green mif-done_all"></span></a>` : `<a href="#" onClick="updateSupplier('+ row.ic +',1)" title="Aktivovat dodavatele"><span class="fg-red mif-cancel"></span></a>`;
                }    
            }
        ]
    });




function resetTemplateForm(ic = ""){
    $("#formSupplierIC").val(ic)
    $("#formAccountID").val('');
    $("#formPrefix").val('');
    $("#formAccount").val('');
    $("#formBankCode").val('');
    $("#bankAccountError").hide();
    $("#removeButton").hide();
}


function addTemplate(){
    if ($("#newTemplateName").val() ==""){
        $("#newTemplateNameError").show();
        return false;
    }

    if (!$("input[name='type']:checked").val()) {
        $("#newTemplateTypeError").show();
        return false;
    }

    if (!$("input[name='unit']:checked").val()) {
        $("#newTemplateUnitError").show();
        return false;
    }

    if ($("#newTemplateInterval").val() ==""){
        $("#newTemplateIntervalError").show();
        return false;
    }

    if ($("#newTemplateRenewalReminder").val() ==""){
        $("#newTemplateRenewalReminderError").show();
        return false;
    }


    
        var data="action=revize_newTemplate&name="+$("#newTemplateName").val()+"&type="+$("input[name='type']:checked").val()+"&interval="+$("#newTemplateInterval").val()+"&unit="+$("input[name='unit']:checked").val()+"&renewalReminder="+$("#newTemplateRenewalReminder").val();
        var response = submitData(data,true);
       if (response){
        reloadTable();
    }
        console.log(response);
}




$(document).ready(function() {


    $("input.formatNumberOnly").on("change",function (e) {
       //formatNumberOnly("#"+this.id);
   });

    $("input.formatNumberOnly").on("input",function (e) {
        console.log("a");
        //evizeFormatNumberOnly("#"+this.id);
        
   });

});


</script>




</body>
</html>