<?php
session_start();



include ("config.php");


include ($portal["basePath"]."func/func.php");
include ($portal["basePath"]."func/mysql_connect.php");
include ($portal["basePath"]."func/mysql.php");
include ($portal["basePath"]."func/security.php");
include ($portal["basePath"]."podatelnasvj/func/func_podatelna.php");


If (!IsSet($_SESSION["access_token"])){
  Header("Location: https://intranet.ppmas.cz/oauth.php?error=nosession");
  die();
}

if (!securityCheckRoleAccess2(Array("podatelna"))){
    Header("Location: https://intranet.ppmas.cz/index.php");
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
                    <h1 class="fg-dark"><span class="mif-location-city "></span> Administrace - Párování faktur PPM</h1>
                </div>
                <div class="cell-4  text-right mt-5">
                    <a href="#" onclick="Fancybox.show([{src:'#matchPPMInvoiceForm',type:'inline'}])"><span class="icon mif-plus"></span> Přidat záznam</a>
                  
                </div>
            </div>
            <div class="row">
                <div class="cell">
                <hr class="bg-crimson"/>
                    <table id="datatable" class="table compact row-hover border striped row" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Objekt</th>    
                                    <th>Text na faktuře</th>  
                                    <th>Položka předpisu v Domsysu</th>    
                                    <th></th>
                                </tr>
                            </thead>
                    </table>
                </div>
            </div>
        </div>


        <div class="grid" id="matchPPMInvoiceForm" style="width:800px; display:none">
            <div class="row">
                <div class="cell">
                    <h2> <span class="mif-plus"></span> Přidat záznam</h2>
                </div>
            </div>
            <div class="row">
                <div class="cell bd-gray border-bottom">
                    <div class="m-3 mr-2 ml-2">
                        <?php
                            echo "<h5 class=\"m-0 mt-1\" id=\"formSubjectLabel\">Objekt</h5>";        
                            echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"subject_id\" id=\"selectSubject\" style='width:98%'>";
                            echo "<OPTION value=\"\"></OPTION>";
                            echo PodatelnaSvjGetListSubjects(@$_GET["subject_id"]);                           
                            echo "</SELECT>";
                        ?>
                         <div class="fg-red text-small text-right" style="display:none" id="subjectError">Zvolte objekt</div>
                    </div>
                </div>
            </div>
            <div class="row invoiceTextData" style="display:none">
                <div class="cell bd-gray border-bottom">
                    <div class="m-3 mr-2 ml-2 ">
                        <h5 class="m-0 mt-1" id="forminvoiceTextLabel\">Text na faktuře</h5>
                        <input class="input " type="text" data-role="input" id="invoiceText" name="invoiceText" style="width:100%"/>
                        <div class="fg-red text-small text-right" style="display:none" id="invoiceTextError">Zadejte text položky na faktuře</div>
                    </div>    
                </div>
            </div>
            <div class="row invoiceTextData" style="display:none">
                <div class="cell bd-gray border-bottom">
                    <div class="m-3 mr-2 ml-2">
                        <?php
                            echo "<h5 class=\"m-0 mt-1\" id=\"prescriptLabel\">Položka rozpočtu</h5>";        
                            echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"prescript_id\" id=\"selectPrescript\" style='width:98%'>";
                            echo "<OPTION value=\"\"></OPTION>";
                            echo "</SELECT>";
                        ?>
                        <div class="fg-red text-small text-right" style="display:none" id="prescriptError">Zvolte položku rozpočtu</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="cell">
                    <button class="button primary place-right mt-5" onClick="ppmInvoiceMatchSubmitForm(); return false;">Přidat</button>
                </div>
            </div>
        </div>


       

<script>

new DataTable('#datatable', {
        ajax: 'json/json.php?action=getInvoicePpmPrescriptMatch',
        pageLength: 25,
        columns: [
            { 
                data:'subjectName',
            },{ 
                data:'invoiceText',
            },{ 
                data:'prescriptName',
            },{
                data:null,
                render:  function(data,type,row,meta){
                    return `<a href="#" onClick="ppmInvoiceMatchRemoveEntry('`+ row.id +`')" title="Odstranit záznam"><span class="fg-red mif-cancel"></span></a>`;
                }    
            }
        ]
    });




function deletePpmInvoiceMatchEntry(){

}



function ppmInvoiceMatchResetForm(){
    $(".invoiceTextData").show();
    $("#selectSubject").select2("destroy");
    $("#selectSubject").html("<option><option>");
    $("#selectSubject").select2();
    $("#selectPrescript").select2("destroy");
    $("#selectPrescript").html("<option><option>");
    $("#selectPrescript").select2();
    $("#invoiceText").val("");
}

function ppmInvoiceMatchSubmitForm(){
    var error = false;
    if ($("#selectSubject").val()==""){
        $("#subjectError").show();
        error = true;
    }
    if ($("#invoiceText").val().length<5){
        $("#invoiceTextError").show();
        error = true;
    }
    if ($("#selectPrescript").val()==""){
        $("#prescriptError").show();
        error = true;
    }
    if (error == false){
        var data = "action=invoicePpmPrescriptMatchAdd&subject_id="+$("#selectSubject").val()+"&prescript_id="+$("#selectPrescript").val()+"&invoiceText="+$("#invoiceText").val();
        console.log(data);
        var response = processRequest(data,true);
        if (response == true){
            ppmInvoiceMatchResetForm();
        }
    }
    return false;
}

function ppmInvoiceMatchRemoveEntry(id){
    var data = "action=invoicePpmPrescriptRemoveEntry&id="+id;
    processRequest(data,true);
}

$(document).ready(function() {
    $("#selectSubject").select2({
        placeholder:"Zvolte Objekt",
        allowClear:1,
        minimumSearchIndex:-1,
        dropdownParent: $('#matchPPMInvoiceForm')
    });
    $("#selectPrescript").select2();

    $("#selectSubject").on("select2:select",function(e){       
        if($(this).val()>0){
            var url = "json/json.php?action=getPrescript4Subject&subject_id="+ $(this).val();
            console.log("destroiung");
            $("#selectPrescript").select2("destroy");
            $("#selectPrescript").html("<option><option>");
            $("#selectPrescript").select2({data:AjaxLoad(url,"json"), placeholder:"Zvolte položku rozpočtu",allowClear:1,minimumSearchIndex:-1,dropdownParent: $('#matchPPMInvoiceForm')})
            $("#selectPrescript").select2("val",null).trigger;
            $(".invoiceTextData").show();
            
        }else{
            ppmInvoiceMatchResetForm();
            
        }
        
    });
    
    // Vycisteni policka Dodavael
    $("#selectSubject").on("select2:unselect",function(e){       
        ppmInvoiceMatchResetForm();
    });


});


</script>




</body>
</html>