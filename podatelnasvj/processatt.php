<?php
session_start();
include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");

if (!securityCheckRoleAccess(Array("podatelna"))){
    Header("Location:index.php");
    die();
  }

?>



<!DOCTYPE html>
<html lang="en">
  <head>
  <?php require_once("header.php"); ?>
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
        <h1 class="fg-darkPink"><span class="mif-attachment fg-darkPink"></span> Faktury ke zpracování<small class="text-light fg-pink"> Podatelna SVJ</small></h1>
        <hr class="bg-lightPink"/>
    </div>
</div>

<div id="filtertags"><?php PodatelnaSvjShowFilterTags();?></div>

<div class="row">
    <div class="cell  p5">
    <table id="datatable" class="display table row-hover compact cell-border" style="width:100%">
        <thead>
            <tr>
            <th width="30">Status</th>  
                <th>Typ</th>    
                <th>Zpracovatel</th>
                <th>Detail Emailu</th>
                <th></th>
            </tr>
        </thead>
    </table>
    </div>
</div>




<script>
new DataTable('#datatable', {
    ajax: 'json/inbox.php?action=podatelnasvj_get_att2process&<?php echo $_SERVER["QUERY_STRING"]?>',
    createdRow: function (row, data, dataIndex) {
        if (data.state==20){
            $(row.cells[0]).addClass("bg-cyan fg-white");
        }else if(data.state==21){
            $(row.cells[0]).addClass("bg-amber fg-white");
        }else if(data.state==22){
            $(row.cells[0]).addClass("bg-green fg-white");
        }else if(data.state==23){
            $(row.cells[0]).addClass("bg-red fg-white");
        }else if(data.state==24){
            $(row.cells[0]).addClass("bg-red fg-white");
        }else if(data.state==26){
            $(row.cells[0]).addClass("bg-cyan fg-white");
        }else if(data.state==30){
            $(row.cells[0]).addClass("bg-amber fg-white");
        }else if(data.state==40){
            $(row.cells[0]).addClass("bg-magenta fg-white");
        }else if(data.state==50){
            $(row.cells[0]).addClass("bg-red fg-white");
        }
    },
    initComplete : function(settings,json){
            $("#datatable_length").after("<div id='filterbar' class=' pl-10 m-1 bg-lighter place-left text-right '></div>");
            $("#filtertags").appendTo("#filterbar");
        }, 
    columns: [
        { data:null,
            render:  function(data,type,row,meta){
                return '<h4 class="text-center m-0 p-0" title="'+ row.stateName +'"><span class="mif-'+ row.stateIcon +'"></span></h4>';
            }
        },
        { data:null,
            render:  function(data,type,row,meta){
                return '<h5 class="text-center text-light m-0 p-0 fg-'+ row.typeColorText +'"><span class="mif-'+ row.typeIcon +'" title="'+ row.typeName +'"></span></h5><div class="fg-'+ row.typeColorText +' text-small text-center">'+ row.typeName +'</div>';
            }    },

      
            {
            data:null,
            className: 'text-center',
            render:  function(data,type,row,meta){
                    var color = row.requestDelayed == 1 ? "fg-red" : "fg-dark";
                if (row.processedBy=="" || row.processedBy == null){
                    var text = "Není přiřazen";
                }else{
                    var text = row.processedBy +"<br/>"+ row.processedDateTime ;
                }
                return '<span class="text-small '+ color +'">'+ text +'</span>';
            }
        },
        { data:null,
            render:  function(data,type,row,meta){
                if (row.state == 50){
                    return '<div class="fg-red text-bold"><span class="mif-warning"></span> '+  row.note +'</div>';
                }else{
                    return '<small class="text-bold"><span class="fg-grayMouse"><span class="icon mif-mail"></span> '+ row.senderEmail +'</span> | '+ row.subject +'</small> <small class="place-right">'+ row.receivedDateTime +'</small><br/><small class="fg-darkGray">'+ row.bodyPreview +'</small>';                }
               }
        }, 
       
        { data:null,
            sortable:false,
            render:  function(data,type,row,meta){
                var resendButton = row.requestDelayed ==1 ? `<li class="bg-green"><a href="#" onclick="resend2Extract(`+ row.id +`)"  title="Odeslat Fakturu k vytěžení"><span class="mif-loop2"></span></a></li>` : ``;
                var output = `<div class="multi-action">
                                    <button class="action-button second rotate-minus bg-magenta fg-white" id="actionButton`+row.id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.id+`').removeClass('active');},5000);">
                                        <span class="icon"><span class="mif-flash-on"></span></span>
                                    </button>
                                    <ul class="actions drop-left">
                                        <li class="bg-crimson"><a href="#" onclick="returnAtt(`+ row.id +`,'`+ row.attachmentFileName+`')" title="Vrátit přílohu"><span class="mif-undo"></span></a></li>
                                        <li class="bg-cyan"><a href="#" onclick="previewAttachment(`+ row.id +`)" title="Zobrazit přílohu"><span class="mif-attachment"></span></a></li>
                                        <li class="bg-cyan"><a href="#" onclick="previewEmail(`+ row.emailId +`)" title="Zobrazit email"><span class="mif-mail-read"></span></a></li>
                                        `+ resendButton +`
                                    </ul>
                                </div>
                            `;
                //return '<button onClick="returnAtt(\''+ row.id +'\',\''+ row.attachmentFileName +'\')" class=" button alert cycle" title="Vrátit přílohu ke zpracování"><span class=" mif-undo"></span></button>';
                return output;
            }    
        }
        
    ]
});

function validateAtt(id){
    window.open("validate.php?attId="+ id,"_blank");
}



function returnAtt(id,attName){
    Metro.dialog.create({
            clsTitle: "bg-darkCyan fg-white",
            title: "<span class='mif-bubble'></span> Skutečně chcete přílohu vrátit ?",
            content: "<div><strong>Název přílohy:</strong> "+ attName +"</div>",
            actions: [
                {
                    
                    caption: "Ano, vrátit",
                    cls: "js-dialog-close alert",
                    onclick: function(){
                        var url = "savedata.php?action=podatelnasvj_attReturntoEmails&id="+ id;
                        var response = AjaxLoad(url,'json');
                        if (response.result == true){
                            var table = $("#datatable").DataTable();
                            table.ajax.reload(null,false);
                            var notify = Metro.notify;
                                notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
                                notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
                                notify.reset();
                        }else{
                            var notify = Metro.notify;
                                notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
                                notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
                                notify.reset();
                        }
                    }
                },
                {
                    caption: "NE, ponechat zde",
                    cls: "js-dialog-close success",
                    onclick: function(){
                    }
                }
            ]
        });
}



$('#datatable  tbody').on( 'click', 'td', function () {
    var table = $("#datatable").DataTable();
    var cellIndex = table.cell(this).index();
    //var data = "ajax.php?action=podatelnasvj_emailPreview&id="+table.row(this).data().emailId;
    console.log(cellIndex.columnVisible);
    if ( cellIndex.columnVisible<4){
        window.open("validate.php?attId="+ table.row(this).data().id,"_blank");
    }
 
} );

function selectAttachment(id){
    $(".attachmentButton" ).each(function() {
        if ($(this).attr("data-id")==id){
            loadAttachment($(this));
        };
    });
}

function resend2Extract(id){
 var data = "action=podatelnasvj_attachmentResend2extract&id="+id;
 processRequest(data,false);
}

</script>






</body>
</html>