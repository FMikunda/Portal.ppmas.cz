<?php
session_start();
include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");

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
        <h1 class="fg-darkPink"><span class="mif-bubbles fg-darkPink"></span> Faktury ke schválení<small class="text-light fg-pink"> Podatelna SVJ</small></h1>
        <hr class="bg-lightPink"/>
    </div>
</div>

<div class="row">
    <div class="cell  p5">
    <table id="datatable" class="display table compact row-hover cell-border" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>    
                <th>Zpracovatel</th>    
                <th>Schvalovatel</th>   
                <th>Objekt</th>    
                <th>Dodavatel</th>
                <th>VS</th>
                <th>Částka</th>
                <th>Vystaveno</th>
                <th>Splatnost</th>
                <th>Akce</th>
            </tr>
        </thead>
    </table>
    </div>
</div>

<script>


new DataTable('#datatable', {
    ajax: 'json/invoice.php?action=podatelnasvj_get_draftlist&<?php echo $_SERVER["QUERY_STRING"]?>',
    columns: [
        { data:null,
            render:  function(data,type,row,meta){
                return '<h6 class="text-center text-light m-0 p-0">'+ row.draftId +'</h6>';
            }    },
        { data : 'attProcessedBy'},
        { data : 'approverName'},
        { data: 'subjectName',orderable:false },
        { data: null, render:  function(data,type,row,meta){
                return '<span>'+ row.vendorName +'</span><br/><span class="text-small">IČ: '+ row.vendorId +'</span>';
            }   
        },{   
            data: 'variableSymbol',
            name : 'variableSymbol',
            className: 'text-right'
        },{ 
            data: 'ftotalAmount',
            name : 'ftotalAmount',
            className: 'text-right',
        },{ 
            data:'finvoiceDate',
            className: 'text-right',
        },{ 
            data: 'fdueDate'
        }, { 
            data:null,
            render:  function(data,type,row,meta){
                //return '<button onClick="verifyDraft('+ row.id +')" class=" button primary cycle" title="Zkontrolovat / Zpracovat přílohu"><span class=" mif-cog"></span></button>';
                //return '<button onClick="previewAttachment('+ row.attachment_id +')" class=" button primary cycle" title="Zobrazit Přílohu"><span class=" mif-attachment"></span></button>';
                //return '<button onClick="previewAttachment('+ row.attachment_id +')" class=" button primary cycle" title="Zobrazit Přílohu"><span class=" mif-attachment"></span></button> <button onClick="previewEmail('+ row.email_id +')" class=" m-1 button primary cycle" title="Zobrazit Email"><span class=" mif-mail"></span></button>';
                return `<div class="multi-action m-0 p-0">
                                        <button class="action-button second rotate-minus bg-magenta fg-white" id="actionButton`+row.id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.id+`').removeClass('active');},10000);">
                                            <span class="icon"><span class="mif-flash-on"></span></span>
                                        </button>
                                        <ul class="actions drop-left">
                                            <li class="bg-darkCyan"><a href="#" onclick="previewAttachment(`+ row.attachment_id +`)" title="Náhled přílohy"><span class="mif-attachment"></span></a></li>
                                            <li class="bg-darkCyan"><a href="#" onclick="previewEmail(`+ row.email_id +`)" title="Náhled přílohy"><span class="mif-mail"></span></a></li>
                                            <li class="bg-emerald"><a href="#" onclick="Fancybox.show([{src: 'ajax.php?action=podatelnasvj_uploadAttachment&id=`+ row.id +`&source=processDraftList',type: 'ajax',preloader: 'true',cache: false,}]);" title="Nahrát přílohu"><span class="mif-cloud-upload"></span></a></li>
                                           
                                        </ul>
                                    </div>
                                `;
            }    
        }
       
    ]
});

function validateAtt(id){
    window.open("validate.php?attId="+ id,"_blank");
}


$('#datatable  tbody').on( 'click', 'td', function () {
    var table = $("#datatable").DataTable();
    var cellIndex = table.cell(this).index();
    // Email preview click
    if ( cellIndex.columnVisible<7){
        verifyDraft(table.row(this).data().id);      
    }
} );

function selectAttachment(id){
    $(".attachmentButton" ).each(function() {
        if ($(this).attr("data-id")==id){
            loadAttachment($(this));
        };
    });
}

function loadAttachment(obj){
    // Update hidden form
    $("#form_activeButtonId").val($(obj).attr("data-id"))
    
    // remove outline 
    $(".attachmentButton" ).each(function() {
        $(this).addClass("outline");
    });
    $(obj).removeClass("outline");

    // Ziskej info o priloze
    var url = "json/inbox.php?action=podatelnasvj_getEmailAttachment&id="+$(obj).attr("data-id")
    var data = AjaxLoad(url,"json");
    if (data.result[0].id>0){
        showAttachmentOptions(data.result[0]);
    }else{
        showAttachmentOptions("nodata");
    }
}

function showAttachmentOptions(obj){
    var path = "<?php echo $podatelnaSvj["attUrlPath"]?>";
    var file = "getfile.php?action=podatelnasvj_getEmailAttachment&id="+ obj.id +"?_r="+genHash();

    if (obj == "nodata"){
       
    }else{

        //Zobraz nahled a dostupne Akce
        if (obj.contentType =="application/octet-stream" || obj.contentType =="application/pdf"){
            $("#attachmentPreview").html("<embed id='attPreview' src='"+ file +"'  width='100%' height='600px'/>");
        }else if (obj.name.toLowerCase().match(/.pdf$/) != null){
            $("#attachmentPreview").html("<img src='"+ file +"'  width='100%' height='600px'/>");
        }else{
            $("#attachmentPreview").html("<div class='h2 text-light mt-3 pt-1 text-center fg-gray'>Náhled neni k dispozici</div>");
        }

        // Nezpracovana priloha
        if (obj.stav == 10){
            console.log("is 10");
            $("#attachmentOptionShowStatus").hide();
            if (obj.contentType =="application/octet-stream" || obj.contentType =="application/pdf"){
                $("#attachmentOptionAuto").show();
                $("#attachmentOptionManual").show();
                $("#attachmentOptionKeep").show();
                $("#attachmentOptionIgnore").show();
            }else if (obj.name.toLowerCase().match(/.pdf$/) != null){
                $("#attachmentOptionAuto").hide();
                $("#attachmentOptionManual").show();
                $("#attachmentOptionKeep").show();
                $("#attachmentOptionIgnore").show();
            }else{
                $("#attachmentOptionAuto").hide();
                $("#attachmentOptionManual").hide();
                $("#attachmentOptionKeep").show();
                $("#attachmentOptionIgnore").show();
            }
        }else{
            console.log("no 10");
            $("#attachmentOptionAuto").hide();
            $("#attachmentOptionManual").hide();
            $("#attachmentOptionIgnore").hide();
            $("#attachmentOptionKeep").hide();
            $("#attachmentOptionShowStatus").show();
            var text = "<h3 class='mt-1 fg-"+ obj.stavColorText +" text-light'><span class='icon mif-"+ obj.stavIcon +" '></span> "+ obj.stavName +"<h3>";
            $("#attachmentOptionShowStatus").html(text);
            
        }

        
    
}

}

function updateAttachmentStav(state){
    $("#form_activeButtonStav").val(state);
    submitfancyform();
    reloadTable();
}

function reloadTable(){
    setTimeout(function(){
        var table = $("#datatable").DataTable();
            table.ajax.reload(null,false)
        },1000);
}

</script>






</body>
</html>