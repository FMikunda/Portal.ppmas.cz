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
                <div class="cell">
                    <h1 class="fg-dark"><span class="mif-home "></span> Administrace uživatelů</h1>
                    <hr class="bg-crimson"/>
                </div>
            </div>




<table id="datatable" class="table compact row-hover cell-border striped row" style="width:100%">
        <thead>
            <tr>
                <th rowspan="" class="va-middle">Jméno</th>    
                <th rowspan="" class="va-middle">Email</th>    
                <th rowspan="" class="va-middle">Globální práva</th>    
                <th rowspan="" width="200" class="va-middle">Lokální práva</th>    
                <th rowspan="" width="200" class="va-middle">Extra práva</th>    
                <th rowspan="" width="80" class="va-middle">Náhled práv</th>    
            </tr>
            
        </thead>
</table>

<script>
new DataTable('#datatable', {
    ajax: 'json/json.php?action=getUsersAdminList',
    pageLength: 25,
    columns: [
        { data:null,
            render:  function(data,type,row,meta){
                return '<a href="#" onClick="Fancybox.show([{ src: \'form.php?action=admin_settings_user&mode=edit&id='+ row.id +'\', type: \'iframe\',width:\'80%\',height:650}]);">'+ row.displayName +'</a>'
                
            }
        },
        { data:null,
            render:  function(data,type,row,meta){
                return row.email
            }    
        },
        { data:null,
        render:  function(data,type,row,meta){
            return row.roleName
            }    
        },
        { data:null,
            render:  function(data,type,row,meta){
                var spravce = `<div class="tally ml-1 `+ (row.count_spravce>0 ? "success" : "") +`" title="Správce"><span class="mif-cog"></span> `+ row.count_spravce +`</div>`;
                var platby = `<div class="tally  ml-1 `+ (row.count_platby>0 ? "success" : "") +`" title="Platby"><span class="mif-dollar2"></span> `+ row.count_platby +`</div>`;
                var ucetni = `<div class="tally  ml-1 `+ (row.count_ucetni>0 ? "success" : "") +`" title="Účetní"><span class="mif-stack"></span> `+ row.count_ucetni +`</div>`;
                var udrzba = `<div class="tally  ml-1 `+ (row.count_udrzba>0 ? "success" : "") +`" title="Údržba"><span class="mif-tools"></span> `+ row.count_udrzba +`</div>`;
                return spravce+platby+ucetni+udrzba;
            }    
        },
        { data:null,
            render:  function(data,type,row,meta){
                var invoice_approver = `<div class="tally ml-1 `+ (row.count_invoice_approver>0 ? "success" : "") +`" title="Schvalovatel faktur"><span class="mif-clipboard"></span> `+ row.count_invoice_approver +`</div>`;
                
                return invoice_approver;
            }    
        },
        { data:null,
            className:'text-center',
            render:  function(data,type,row,meta){
                
                return '<a href="#" onClick="Fancybox.show([{ src: \'ajax.php?action=admin_permissions_overview&do=user&id='+ row.id +'\', type: \'ajax\', opts:{touch:false,dragToClose: false}}]);"><span class="mif-search"></span></a>'
                
            }
        }
   
    ]
});

/* To move Users between selects */





function submitPPMForm(form){
    var form = $("#"+form);
    var formData =  form.serialize();
    var response = AjaxSubmitForm('savedata.php',formData,'json');
    var notify = Metro.notify;
            notify.setup({
                width: 300,
                duration: 1500,
                animation: 'easeOutBounce',
                distance:80,
                timeout:5000
            });
    if (response.result == true){
            notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
            notify.reset();
            var table = $("#datatable").DataTable();
            table.ajax.reload(null,false);
            Fancybox.close();
    }else{
        notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
        notify.reset();
    }
   
return false;    
}



</script>



</div>
</body>
</html>