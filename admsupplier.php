<?php
session_start();



include ("config.php");


include ($portal["basePath"]."func/func.php");
include ($portal["basePath"]."func/mysql_connect.php");
include ($portal["basePath"]."func/mysql.php");
include ($portal["basePath"]."func/security.php");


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
                    <h1 class="fg-dark"><span class="mif-location-city "></span> Administrace dodavatelů                   </h1>
                </div>
                <div class="cell-4  text-right mt-5">
                    <a href="#" onclick="Fancybox.show([{src:'#newsupplierform',type:'inline'}])"><span class="icon mif-plus"></span> Přidat dodavatele</a>
                  
                </div>
            </div>
            <div class="row">
                <div class="cell">
                <hr class="bg-crimson"/>
                    <table id="datatable" class="table compact row-hover border striped row" style="width:100%">
                            <thead>
                                <tr>
                                    <th width='150'>IČ</th>    
                                    <th width='150'>DIČ</th>  
                                    <th>Název subjektu</th>    
                                    <th>Model pro vytěžení</th>    
                                    <th>Seznam účtů</th>    
                                    <th width='100'>Aktivní</th>
                                </tr>
                            </thead>
                    </table>
                </div>
            </div>
        </div>


        <div class="grid" id="newsupplierform" style="width:400px; display:none">
            <div class="row">
                <div class="cell">
                    <h2> <span class="mif-plus"></span> Přidat dodavatele</h2>
                </div>
            </div>
            <div class="row">
                <div class="cell">
                    <input class="" type="text" data-role="input" data-prepend="IČ dodavatele:" id="newSupplierIC"/>
                    <div class="fg-red text-small text-right" style="display:none" id="newSupplierError">Zadejte IC dodavatele</div>
                    <small>Stát</small>
                    <select data-role="select" data-filter="false" name="c" id="supplierCountry">
                        <OPTION value='cz' SELECTED>Česká republika</OPTION>
                        <OPTION value='sk' >Slovenská republika</OPTION>
                    </select>
                    <button class="button primary place-right mt-5" onclick="addSupplier(); return false;">Přidat</button>
                </div>
            </div>
        </div>

        <div class="grid" id="bankaccountform" style="width:400px; display:none">
            <div class="row">
                <div class="cell">
                    <h2> <span class="mif-money"></span> Účet dodavatele</h2>
                </div>
            </div>
            <div class="row">
                <div class="cell">
                    <input type="hidden" value="" name="supplier_id" id="formSupplierID"/>
                    <input type="hidden" value="" name="id" id="formAccountID"/>
                    <div class="input"><input class="" type="text" data-role="input"  id="formPrefix" data-role-input="true"><div class="button-group"><button class="button input-clear-button" tabindex="-1" type="button"><span class="default-icon-cross"></span></button></div><div class="prepend text-right" style="width:100px">Předčíslí:</div></div>
                    <div class="input"><input class="" type="text" data-role="input"  id="formAccount" data-role-input="true"><div class="button-group"><button class="button input-clear-button" tabindex="-1" type="button"><span class="default-icon-cross"></span></button></div><div class="prepend text-right" style="width:100px">Číslo účtu:</div></div>
                    <div class="input"><input class="" type="text" data-role="input"  id="formBankCode" data-role-input="true"><div class="button-group"><button class="button input-clear-button" tabindex="-1" type="button"><span class="default-icon-cross"></span></button></div><div class="prepend text-right" style="width:100px">Kód banky:</div></div>
                    <div class="fg-red text-small text-right" style="display:none" id="bankAccountError">Zadejte číslo účtu a kód banky</div>
                </div>
            </div>
            <div class="row">
                <div class="cell-6">
                    <button class="button alert place-left mt-5" onclick="removeAccount(); return false;" id="removeButton">Odstranit účet</button>
                </div>
                <div class="cell-6">
                    <button class="button primary place-right mt-5" onclick="processAccountForm(); return false;">Odeslat</button>
                </div>
            </div>
        </div>

        <div class="grid bg-light" id="supplierExtractModelForm" style="width:600px; display:none">
            <div class="row">
                <div class="cell text-center">
                    <h2> <span class="mif-cogs"></span> Model pro vytěžování faktur</h2>
                </div>
            </div>
            <div class="row">
                <div class="cell text-center">
                    <select id="extractModelSelect" style="width:300px">
                        <?php echo getSupplierExtractModelSelect("");?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="cell text-center">
                    <button class="button primary text-center mt-5" onclick="updateExtractModel(); return false;">Nastavit</button>
                </div>
            </div>
        </div>

<script>
    new DataTable('#datatable', {
        ajax: 'json/json.php?action=getSuppliers',
        pageLength: 25,
        columns: [
            { 
                data:'ic',
            },{ 
                data:'dic',
            },{ 
                data:'name',
            },{
                data:null,
                render:  function(data,type,row,meta){
                    var out = row.extractModelName == null ? '' : '<code class="warning">'+ row.extractModelName +'</code>';
                    var extractModel = row.extractModel == null ? '' : row.extractModel;
                    return out +` <a href="#" onClick="showExtractModel('`+ row.supplier_id +`','`+ extractModel +`')" title="Nastavit model pro vytěžení"><span class="fg-orange mif-pencil"></span></a>`;
                }    
            },{
                data:null,
                render:  function(data,type,row,meta){
                    var accountList = JSON.parse(row.bankAccountList);
                    var out = "<div>";
                    $.each(accountList, function(key,value) {
                        var prefix = value.prefix =="" ? "" : value.prefix +" - ";
                        out += `<a href='#' onClick="showEditAccount(`+ value.accountID +`,'`+row.supplier_id+`','`+ value.prefix+`','`+value.account+`','`+value.bankCode+`')"><code class='info mr-2'> `+prefix+` `+value.account+` / `+value.bankCode+`</code></a>`;
                    }); 
                    return out + `&nbsp;<a href="#" onClick="showAddAccount('`+ row.supplier_id +`')"><span class="mif-plus"></span></a></div>`;
                }
            },{
                data:null,
                render:  function(data,type,row,meta){
                    var active = row.active
                    return active == 1 ? `<a href="#" onClick="updateSupplier('`+ row.supplier_id +`',0)" title="Zneaktivnit dodavatele"><span class="fg-green mif-done_all"></span></a>` : `<a href="#" onClick="updateSupplier('+ row.ic +',1)" title="Aktivovat dodavatele"><span class="fg-red mif-cancel"></span></a>`;
                }    
            }
        ]
    });


function showExtractModel(id,extractModel){
    resetAccountForm(id);
    $("#extractModelSelect").val(extractModel).trigger('change');
    Fancybox.show([{src:"#supplierExtractModelForm",type:"inline"}])
}

function updateExtractModel(){
    var data = "action=supplierUpdateExtractModel&supplier_id="+$("#formSupplierID").val()+"&extractModel="+$("#extractModelSelect").val();
    processRequest(data,true);
}

function showEditAccount(id,supplier_id,prefix,account,bankCode){
    $("#formSupplierID").val(supplier_id);
    $("#formAccountID").val(id);
    $("#formPrefix").val(prefix);
    $("#formAccount").val(account);
    $("#formBankCode").val(bankCode);
    $("#removeButton").show();
    $("#bankAccountError").hide();
    Fancybox.show([{src:"#bankaccountform",type:"inline"}])
}

function showAddAccount(ic){
    resetAccountForm(ic);
    Fancybox.show([{src:"#bankaccountform",type:"inline"}])
}

function removeAccount(){
    var data = "action=supplierRemoveAccount&id="+$("#formAccountID").val();
    processRequest(data,true);
}

function updateSupplier(ic,flag){
    var data = "action=updateSupplier&ic="+ic+'&flag='+flag;
    processRequest(data,true);
}
function resetAccountForm(id = ""){
    $("#formSupplierID").val(id)
    $("#formAccountID").val('');
    $("#formPrefix").val('');
    $("#formAccount").val('');
    $("#formBankCode").val('');
    $("#bankAccountError").hide();
    $("#removeButton").hide();
}

function processAccountForm(){
    var supplier_id = $("#formSupplierID").val();
    var id          = $("#formAccountID").val();
    var prefix      = $("#formPrefix").val();
    var account     = $("#formAccount").val();
    var bankCode    = $("#formBankCode").val();
    var data        = "action=supplierAccount&supplier_id="+supplier_id+"&id="+id+"&prefix="+prefix+"&account="+account+"&bankCode="+bankCode;
    var response = processRequest(data,true);
    if (response == true){
        resetAccountForm("");
    }
    
}


function addSupplier(){
    var ic = $("#newSupplierIC").val();
    var c = $("#supplierCountry").val();
    if (ic ==""){
        $("#newSupplierError").show();
    }else{
        var data="action=newsupplier&ic="+ic+"&c="+c;
        processRequest(data,true);
        $("#newSupplierError").hide();
        $("#newSupplierIC").val("");
    }
}


function processRequest(data,isFancy = false){
    console.log("Processing savedata:"+ data);
    
    $.ajax({	
        type: "POST",
        url: "savedata.php",
        data: data,
        dataType: 'JSON',
        success: function(response) {
            if (response.result == true){
                var notify = Metro.notify;
                notify.setup({width: 300,duration: 3000,animation: 'easeOutBounce',distance:80,timeout:5000});
                notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
                notify.reset();
                if (isFancy == true){
                    console.log("closing fancy");
                  Fancybox.close();
                }
            }else{
                var notify = Metro.notify;
                notify.setup({width: 300,duration: 3000,animation: 'easeOutBounce',distance:80,timeout:5000});
                notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
                notify.reset();
            }
            
            var table = $("#datatable").DataTable();
            table.ajax.reload(null,false);
            return response.result;
        }
    });
}


$(document).ready(function() {
    $("#extractModelSelect").select2({
        placeholder:"Zvolte model",
        allowClear:1,
        minimumSearchIndex:-1,
        dropdownParent: $('#supplierExtractModelForm')
    });

});


</script>




</body>
</html>