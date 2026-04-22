<?php
session_start();
include ("config.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_helpdesk.php");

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
        <h1 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-envelop fg-<?php echo $config["darkColor"]?>"></span> Doručená pošta<small class="text-light fg-<?php echo $config["color"]?>"> EDA - Helpdesk</small></h1>
        <hr class="bg-<?php echo $config["color"]?>"/>
    </div>
</div>

<div class="row">
    <div class="cell  p5">
    <table id="datatable" class="display table row-hover compact cell-border" style="width:100%">
        <thead>
            <tr>
                <th width="30">Status</th>    
                <th width="100">Zpracovatel</th>  
                <th>Náhled zprávy</th>
                <th>Akce</th>
            </tr>
        </thead>
    </table>
    </div>
</div>




<script>


new DataTable('#datatable', {
    ajax: 'json/json.php?action=eml2process',
    createdRow: function (row, data, dataIndex) {
        if (data.state_id==10){
            $(row.cells[0]).addClass("bg-orange fg-white");
        }else if(data.state_id==20){
            $(row.cells[0]).addClass("bg-green fg-white");
        }else if(data.state_id==25){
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

                if (row.processedBy=="" || row.processedBy == null){
                    var text = "Není přiřazen";
                }else{
                    var text = row.processedBy;
                }
                return '<span class="text-small fg-dark">'+ text +'</span>';
            }
        },
        { data: null,orderable:false,
            render : function(data,type,row,meta){
                var attList = JSON.parse(row.attachmentList);
                var out = "";
                $.each(attList, function(key,value) {
                    out += '<span class="mif-attachment fg-cyan" title="'+ value.attachmentName +'"></span> ';
                }); 
                var attachment = '<span class="place-right">'+ out +'</span>';
                return '<small class="text-bold"><span class="fg-darkgray"><span class="icon mif-mail"></span> '+ row.senderEmail +'</span> | '+ row.subject +'</small> <small class="place-right" title="Posledni zmena: '+ row.lastUpdate +'">'+ row.receivedDateTime +'</small><br/><small class="fg-darkGray">'+ row.bodyPreview +'</small>' + attachment;
            }
        },
        { data:null,
            render:  function(data,type,row,meta){
                if (row.state_id==10 ){
                    return `<div class="multi-action m-0 p-0">
                                        <button class="action-button second rotate-minus bg-magenta fg-white" id="actionButton`+row.id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.id+`').removeClass('active');},10000);">
                                            <span class="icon"><span class="mif-flash-on"></span></span>
                                        </button>
                                        <ul class="actions drop-left">
                                            <li class="bg-crimson"><a href="#" onclick="reportSPAM(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'').replace(/\'/g,'') +`')"                title="Ignorovat email"><span class="mif-warning"></span></a></li>
                                            <li class="bg-lightIndigo"><a href="#" onclick="reportMissingConfirmation(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'').replace(/\'/g,'') +`')"  title="Čeká na potvrzení faktury"><span class="mif-alarm"></span></a></li>
                                            <li class="bg-orange"><a href="#" onclick="forwardEmail(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'').replace(/\'/g,'') +`')"  title="přeposlat Email"><span class="mif-reply"></span></a></li>
                                        </ul>
                                    </div>
                                `;
                //Chybna faktura - moznost zruseni
                }else if (row.state == 30 || row.state ==31){
                    return `<button onClick="cancelIncorrectInvoice(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'').replace(/\'/g,'') +`')" class=" button bg-orange  fg-white cycle" title="Zrušit příznak Chybná faktura"><span class=" mif-undo"></span></button>`;
                }else if (row.state == 20 || row.state ==21 || row.state ==22){
                    return `<button onClick="cancelWaitingApproval(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'').replace(/\'/g,'') +`')" class=" button bg-orange  fg-white cycle" title="Zrušit příznak Chybná faktura"><span class=" mif-undo"></span></button>`;
                }else{
                    return "";
                }

            }    
        }
        
    ]
});

 $('#datatable  tbody').on( 'click', 'td', function () {
            var table = $("#datatable").DataTable();
            var cellIndex = table.cell(this).index();
            //console.log(cellIndex);
            if ( cellIndex.columnVisible<3){
                processEmail(table.row(this).data().id);
            }
            
        });

</script>






</body>
</html>