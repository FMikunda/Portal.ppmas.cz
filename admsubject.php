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
                    <h1 class="fg-dark"><span class="mif-home "></span> Administrace objektů</h1>
                    <hr class="bg-crimson"/>
                </div>
            </div>




<table id="datatable" class="table compact row-hover cell-border striped row" style="width:100%">
        <thead>
            <tr>
                <th rowspan="2" class="va-middle">Interní ID</th>    
                <th rowspan="2" class="va-middle">Název objektu</th>    
                <th colspan=""  width="150" class="text-center debug">Oprávnění</th>
                <th colspan="10" class="text-center debug">Nastavení pro majitelé</th>

            </tr>
            <tr>
                <th></th>  

                <th>Revize</th>    
                <th>Servis</th>    
                <th>Faktury</th>
                <th>EDA</th>
                <th>Fin. plán</th>
                <th>Fond Oprav</th>
                <th>Platby</th>
                <th>Vyúčtování</th>
                <th>Dokumenty</th>
                <th>Smlouvy</th>
                
            </tr>
        </thead>
</table>

<script>
new DataTable('#datatable', {
    ajax: 'json/json.php?action=getSubjects',
    pageLength: 25,
    columns: [
        { data:null,
            render:  function(data,type,row,meta){
                return row.internal_id
            }    },
        { data:null,
            render:  function(data,type,row,meta){
                var subjectName = row.address_street!=null ? row.address_street : row.name;
                return '<a href="#" onClick="Fancybox.show([{ src: \'ajax.php?action=settings_subject&mode=edit&id='+ row.subject_id +'\', type: \'ajax\', opts:{touch:false,dragToClose: false}}]);">'+ subjectName +'</a>'
            }    },
            {
                data:null,
                render:  function(data,type,row,meta){
                    var spravce = `<div class="tally ml-1 `+ (row.count_spravce>0 ? "success" : "alert") +`" title="Správce"><span class="mif-cog"></span> `+ row.count_spravce +`</div>`;
                    var platby = `<div class="tally  ml-1 `+ (row.count_platby>0 ? "success" : "alert") +`" title="Platby"><span class="mif-dollar2"></span> `+ row.count_platby +`</div>`;
                    var ucetni = `<div class="tally  ml-1 `+ (row.count_ucetni>0 ? "success" : "alert") +`" title="Účetní"><span class="mif-stack"></span> `+ row.count_ucetni +`</div>`;
                    var udrzba = `<div class="tally  ml-1 `+ (row.count_udrzba>0 ? "success" : "alert") +`" title="Údržba"><span class="mif-tools"></span> `+ row.count_udrzba +`</div>`;
                    return spravce+platby+ucetni+udrzba;
                }    
            },
            {   data:null,
                className:"text-center",
                render:  function(data,type,row,meta){
                    var check = row.aclrev
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            {   data:null,
                className:"text-center",
                render:  function(data,type,row,meta){
                    var check = row.aclser
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            {   data:null,
                className:"text-center",
                render:  function(data,type,row,meta){
                    var check = row.aclinv
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            { data:null,
            render:  function(data,type,row,meta){
                    var check = row.acleda
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            { data:null,
            render:  function(data,type,row,meta){
                    var check = row.aclcfp
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            { data:null,
            render:  function(data,type,row,meta){
                    var check = row.aclcfo
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            { data:null,
            render:  function(data,type,row,meta){
                    var check = row.aclppl
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            { data:null,
            render:  function(data,type,row,meta){
                    var check = row.aclvyu
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            { data:null,
            render:  function(data,type,row,meta){
                    return row.acldoc == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (row.acldoc ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    },
            { data:null,
            render:  function(data,type,row,meta){
                    var check = row.aclsml
                    return check == 2 ? '<span class="fg-green mif-done_all" title="Majitelé i výbor"></span>' : (check ==1 ? '<span class="fg-orange mif-done" title="Jenom Výbor"></span>' : '<span class="fg-red mif-cancel" title="Nikdo"></span>');
            }    }
    ]
});

/* To move Users between selects */
$(document).on("dblclick","option",function () {
    console.log($(this).attr("data-role") +" - "+ $(this).attr("data-move-to"));
    var selectId      ="#"+$(this).attr("data-role") +"-active";
    var formId        ="#form-"+$(this).attr("data-role");
    var role    = $(this).attr("data-role");
    var moveTo  = $(this).attr("data-move-to");
    var newMoveTo = moveTo == "active" ? "inactive" : "active";
    const clickedElement = event.target;
    clickedElement.remove();
    $(clickedElement).appendTo('#' + $(this).attr("data-role")+"-"+ moveTo);
    $(clickedElement).attr("data-move-to",newMoveTo);
    
    var users = [];
    $(selectId+" option").each(function(i){
        users.push($(this).val());
    });
    $(formId).val(users.join(","));
});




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

function createSelect2(id){
    $("#"+id).select2({});
}



</script>



</div>
</body>
</html>