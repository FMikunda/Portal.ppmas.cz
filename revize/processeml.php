<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");
include ($config["rootPath"]."func/func_shared.php");


if (!securityCheckRoleAccess(Array("helpdesk"))){
    Header("Location:index.php");
    die();
}
?>



<!DOCTYPE html>
<html lang="en">
  <head>
   <?php require_once("header.php");?>
   <style>
    .table.row-hover tbody tr:hover,
    .table.row-hover .tbody tr:hover,
    .table.row-hover tbody .tr:hover,
    .table.row-hover .tbody .tr:hover {
    background-color: rgba(233, 143, 203, .1);
    cursor:pointer
}
    
 </style>
   </head>
<body>
  <?php require_once("navigation.php"); ?>
  

<div class="container-flex p-20" id="mainContent">

<div class="row">
    <div class="cell">
        <h1 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-envelop fg-<?php echo $config["darkColor"]?>"></span> Pošta ke zpracování<small class="text-light fg-<?php echo $config["color"]?>"> Objednávky PPM</small></h1>
        <hr class="bg-<?php echo $config["color"]?>"/>
    </div>
</div>

<div class="row">
    <div class="cell  p5">
    <table id="datatable" class="display table row-hover compact cell-border" style="width:100%">
        <thead>
            <tr>
                <th width="30">Status</th>    
                <th width="200">Odesílatel</th>  
                <th>Náhled zprávy</th>
            </tr>
        </thead>
    </table>
    </div>
</div>

<script>


new DataTable('#datatable', {
    ajax: 'json/json.php?action=geteml2process',
    createdRow: function (row, data, dataIndex) {
        if (data.state==10){
            $(row.cells[0]).addClass("bg-amber fg-white");
        }else if(data.state==15){
            $(row.cells[0]).addClass("bg-orange fg-white");
        }else if(data.state==20){
            $(row.cells[0]).addClass("bg-orange fg-white");
        }else if(data.state==30){
            $(row.cells[0]).addClass("bg-amber fg-white");
        }
    },
    columns: [
        { data:null,
            render:  function(data,type,row,meta){
                return '<h4 class="text-center m-0 p-0" title="'+ row.stateName +'"><span class="mif-'+ row.stateIcon +'"></span></h4>';
            }
        },
         {
            data:null,
            className: 'text-center',
            render:  function(data,type,row,meta){
                return row.senderEmail;
            }
        },
        { data: null,orderable:false,
                  render : function(data,type,row,meta){
                    var attList = JSON.parse(row.attachmentList);
                    var out = "";
                    $.each(attList, function(key,value) {
                        out += '<span class="mif-'+ value.icon +' fg-'+ value.colorText +'" title="'+ value.name +'"></span> ';
                    }); 
                    //var attachment = (row.attachmentCount > 0 ? '<span class="place-right"> <span class="icon mif-attachment"></span>'+ row.attachmentCount +'</span>': '');
                    var attachment = '<span class="place-right">'+ out +'</span>';
                      return '<small class="text-bold"><span class="fg-darkgray"><span class="icon mif-mail"></span> '+ row.senderEmail +'</span> | '+ row.subject +'</small> <small class="place-right" title="Posledni zmena: '+ row.lastUpdate +'">'+ row.receivedDateTime +'</small><br/><small class="fg-darkGray">'+ row.bodyPreview +'</small>'+ attachment;
                  }
        }
    ]
});

function assignEmailToUser(id){
    var data = "action=podatelnasvj_emailAssignToUser&id="+ id;
    processRequest(data);
}


function forwardEmail(id,sender,subject){
    var data = "ajax.php?action=podatelnasvj_forwardEmail&id="+id;
      Fancybox.show([
        {
            src: data,
            type: "ajax",
            preloader: "true",
            width: "600",
            height : "400",
            autoSize: "false",
            cache: false
        }
        ]);
        return true;
}




$(document).ready(function() {
    $('#datatable').off('click');
    $('#datatable').on( 'click', ' td', function () {
        var table = $("#datatable").DataTable();
        var cellIndex = table.cell(this).index();
        // Email preview click
        if (cellIndex.columnVisible <3){
        var data = "form.php?action=revize_process_email&id="+table.row(this).data().id;
        Fancybox.show([
            {
                src: data,
                type: "iframe",
                preloader: "true",
                width: "100%",
                height : "100%",
                autoSize: "false",
                cache: false,
            }
            ]);
        }
    });
});







</script>






</body>
</html>