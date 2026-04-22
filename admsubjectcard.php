<?php
session_start();



include ("config.php");


include ($portal["basePath"]."func/func.php");
include ($portal["basePath"]."func/mysql_connect.php");
include ($portal["basePath"]."func/mysql.php");
include ($portal["basePath"]."func/security.php");


if (!securityCheckRoleAccess(Array())){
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
                <div class="cell">
                    <h1 class="fg-dark"><span class="mif-home "></span> Administrace - Karty objektů</h1>
                    <hr class="bg-crimson"/>
                </div>
            </div>




<table id="datatable" class="table compact row-hover cell-border striped row" style="width:100%">
        <thead>
            <tr>
                <th class="" width="80">Interní ID</th>    
                <th class="">Název objektu</th>    
                <th width="150" class="text-center">Vlastnictví</th>
                <th width="130" class="text-center">Ve správě od</th>
                <th width="150" class="text-center">Počet vchodů / Bytů</th>
                <th width="150" class="text-center">Email výbor</th>
                <th width="150" class="text-center">Společné části</th>
                <th width="150" class="text-center">Jednotka majitele</th>
                <th width="150" class="text-center">Správa PPM</th>
                <th width="180" class="text-center">Rozsah služeb</th>
                <th width="80" class="text-center">Akce</th>
            </tr>
        </thead>
</table>

<script>
   new DataTable('#datatable', {
        ajax: 'json/json.php?action=getSubjectCards',
        pageLength: 25,
        columns: [
             { 
                data:"internal_id",
            },
            { 
                render:  function(data,type,row,meta){
                    return row.address_street;
                }
            },
            { 
                data:null,
                className: 'text-center',
                render:  function(data,type,row,meta){
                    var vlastnictvi = row.vlastnictvi == null ? "" : row.vlastnictvi;
                    var icon  = row.pasportizace==1 ? `<span class='mif-checkmark fg-green'></span>` : `<span class='mif-cross fg-red'></span>`;
                    return `<span class=''> `+ vlastnictvi +`<span><br/><span class='text-small fg-dark'>Pasportizace: `+ icon +`</span>`;
                }    
            },{ 
                 data:null,
                 className: 'text-center',
                 render:  function(data,type,row,meta){
                    return row.sprava_od!=null ?  moment(row.sprava_od).format('DD.MM.YYYY') : "";
                 }
                 
            },{ 
                data:null,
                className: 'text-center',
                render:  function(data,type,row,meta){
                     var vchodu = row.vchodu == null ? "" : row.vchodu;
                      var pocet_bytu = row.pocet_bytu == null ? "" : row.pocet_bytu;
                    return `<span class=''> `+ vchodu +` / ` + pocet_bytu+ `</span>`;
                }    
            },{ 
                data:"email",
                className: 'text-center'
            },{ 
                data:null,
                className: 'text-center',
                render:  function(data,type,row,meta){
                    var polozek = row.sharedItems == 0 ? "položek" : (row.sharedItems == 1 ? "položka" : (row.sharedItems < 5 ? "položky" : "položek") );
                    return `<a href="#" onClick="Fancybox.show([{ src: \'ajax.php?action=admin_subjectcard_data&type=S&id=`+ row.subject_id +`\', type: \'ajax\', opts:{touch:false,dragToClose: false}}]);">`+ row.sharedItems + ` ` + polozek + `</a>`
                }    
            },{ 
                data:null,
                className: 'text-center',
                render:  function(data,type,row,meta){
                    var polozek = row.unitItems == 0 ? "položek" : (row.unitItems == 1 ? "položka" : (row.unitItems < 5 ? "položky" : "položek") );
                    return `<a href="#" onClick="Fancybox.show([{ src: \'ajax.php?action=admin_subjectcard_data&type=U&id=`+ row.subject_id +`\', type: \'ajax\', opts:{touch:false,dragToClose: false}}]);">`+ row.unitItems + ` ` + polozek + `</a>`
                }    
            },{ 
                data:null,
                render:  function(data,type,row,meta){
                    var spravce =`<div class="tally ml-1 `+ (row.count_spravce>0 ?"success" : "alert") +`" title="Správce"><span class="mif-cog"></span> `+ row.count_spravce +`</div>`;
                    var platby = `<div class="tally ml-1 `+ (row.count_platby>0 ? "success" : "alert") +`" title="Platby"><span class="mif-dollar2"></span> `+ row.count_platby +`</div>`;
                    var ucetni = `<div class="tally ml-1 `+ (row.count_ucetni>0 ? "success" : "alert") +`" title="Účetní"><span class="mif-stack"></span> `+ row.count_ucetni +`</div>`;
                    var udrzba = `<div class="tally ml-1 `+ (row.count_udrzba>0 ? "success" : "alert") +`" title="Údržba"><span class="mif-tools"></span> `+ row.count_udrzba +`</div>`;
                    return spravce+platby+ucetni+udrzba;
                }
            },{ 
               data:null,
                render:  function(data,type,row,meta){
                    if (row.serviceArray == null){
                                return '<div class="fg-green text-center"> <span class="mif-checkmark fg-green"></span>Chyba </div>';
                    }else{
                        var out = "";
                        $.each(JSON.parse(row.serviceArray), function(key,value) {
                            out +=`<div class="tally ml-1 `+ (value.status==1 ?"success" : "alert") +`" title="`+ value.serviceName +`"><span class="`+ value.icon +`"></span> </div>`;
                        });     
                    }
                    //return `<a href="#" onClick="Fancybox.show([{ src: \'ajax.php?action=admin_subjectcard_service&id=`+ row.subject_id +`\', type: \'ajax\', opts:{touch:false,dragToClose: false}}]);">`+ out + `</a>`;
                    return out;
                }
            },{ 
               data:null,
               className: 'text-center',
               sortable: false,
               searchable: false,
                render:  function(data,type,row,meta){
                    return `<a href="#" onClick="Fancybox.show([{ src: 'ajax.php?action=admin_subjectcard_detail&source=detail&id=`+ row.subject_id +`', type: 'ajax', opts:{touch:false,dragToClose: false}}]);"><span class="mif-eye"></span></a>`;
                }
            }
        ]
        });

        
        $('#datatable  tbody').on( 'click', 'td', function () {
            var table = $("#datatable").DataTable();
            var cellIndex = table.cell(this).index();
            if ( cellIndex.columnVisible<7){
                console.log(table.row(this).data().subject_id);
                Fancybox.show([{ src: 'ajax.php?action=admin_subjectcard_detail&source=detail&id='+ table.row(this).data().subject_id, type: 'ajax', opts:{touch:false,dragToClose: false}}]);
            }
        });
</script>



</div>
</body>
</html>