<?php
session_start();
include ("config.php");

include ($podatelnaPPM["basePath"]."func/func.php");
include ($podatelnaPPM["basePath"]."func/func_podatelnappm.php");
include ($podatelnaPPM["rootPath"]."func/mysql_connect.php");
include ($podatelnaPPM["rootPath"]."func/mysql.php");
include ($podatelnaPPM["rootPath"]."func/func_shared.php");
include ($podatelnaPPM["rootPath"]."func/security.php");

if (!securityCheckRoleAccess(Array("podatelna"))){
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
  <?php 
      require_once("navigation.php"); ?>

<div class="container-flex p-20" id="mainContent">

<div class="row">
    <div class="cell">
        <h1 class="fg-darkPink"><span class="mif-envelop fg-darkPink"></span> Pošta ke zpracování<small class="text-light fg-pink"> Podatelna PPM</small></h1>
        <hr class="bg-pink"/>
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
  var emailStates       = AjaxLoad('json.php?action=getEmailStates','JSON'); 

new DataTable('#datatable', {
    ajax: 'json.php?action=getEmailsToProcess',
    initComplete : function(settings,json){
            $("#filtertags").appendTo("#filtertagsPlaceholder");
    },
    lengthMenu: [15,25,50,75,100,{ label: 'Všechno', value: -1 }],
    createdRow: function (row, data, dataIndex) {
            var item = emailStates.data.find(x => x.id == data.state);
            $(row.cells[0]).addClass("fg-white").addClass("bg-" + item.color);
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
                        out += '<span class="mif-'+ value.icon +' fg-'+ value.colorText +'" title="'+ value.name +'"></span> ';
                    }); 
                    //var attachment = (row.attachmentCount > 0 ? '<span class="place-right"> <span class="icon mif-attachment"></span>'+ row.attachmentCount +'</span>': '');
                    var attachment = '<span class="place-right">'+ out +'</span>';
                      return '<small class="text-bold"><span class="fg-darkgray"><span class="icon mif-mail"></span> '+ row.senderEmail +'</span> | '+ row.subject +'</small> <small class="place-right" title="Posledni zmena: '+ row.lastUpdate +'">'+ row.receivedDateTime +'</small><br/><small class="fg-darkGray">'+ row.bodyPreview +'</small>'+ attachment;
                  }
        },
        { data:null,
            render:  function(data,type,row,meta){
                if ((row.state == 10 || row.state==40 || row.state==34) || ( row.stateWaitingResponse==0)){
                    return `<div class="multi-action m-0 p-0">
                                        <button class="action-button second rotate-minus bg-magenta fg-white" id="actionButton`+row.id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.id+`').removeClass('active');},10000);">
                                            <span class="icon"><span class="mif-flash-on"></span></span>
                                        </button>
                                        <ul class="actions drop-left">
                                            <li class="bg-crimson"><a href="#" onclick="ActionIgnoreEmail(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'') +`')"                title="Ignorovat email"><span class="mif-warning"></span></a></li>
                                            <!--<li class="bg-indigo"><a href="#" onclick="reportIncorrectInvoice(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'') +`')" title="Chybná faktura"><span class="mif-uninstall"></span></a></li>-->
                                            <!--<li class="bg-lightIndigo"><a href="#" onclick="reportMissingConfirmation(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'') +`')"  title="Čeká na potvrzení faktury"><span class="mif-alarm"></span></a></li>-->
                                            <!--<li class="bg-orange"><a href="#" onclick="forwardEmail(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'') +`')"  title="přeposlat Email"><span class="mif-reply"></span></a></li>-->
                                            <li class="bg-amber"><a href="#" onclick="ActionAssignEmailToUser(`+ row.id +`)"  title="Přiřadit zpracovatele"><span class="mif-target"></span></a></li>
                                            <!--<li class="bg-emerald"><a href="#" onclick="receivedCorrectInvoice(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'') +`')" title="Oprava faktury"><span class="mif-install"></span></a></li>-->
                                            <!--<li class="bg-green"><a href="#" onclick="receivedConfirmation(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'') +`')"  title="Potvrzení faktury"><span class="mif-verified"></span></a></li>-->
                                        </ul>
                                    </div>
                                `;
                //Chybna faktura - moznost zruseni
                }else if (row.state == 30 || row.state ==31){
                    return `<button onClick="cancelIncorrectInvoice(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'') +`')" class=" button bg-orange  fg-white cycle" title="Zrušit příznak Chybná faktura"><span class=" mif-undo"></span></button>`;
                }else if (row.state == 20 || row.state ==21 || row.state ==22){
                    return `<button onClick="cancelWaitingApproval(`+ row.id +`,'`+ row.senderEmail+`','`+ row.subject.replace(/\"/g,'') +`')" class=" button bg-orange  fg-white cycle" title="Zrušit příznak Chybná faktura"><span class=" mif-undo"></span></button>`;
                }else{
                    return "";
                }

            }    
        }
        
    ]
});

function ActionAssignEmailToUser(id){
    var data = "action=emailActionAssignUser&id="+ id;
    processRequest(data);
}

function ActionIgnoreEmail(id,sender,subject){
    Metro.dialog.create({
            clsTitle: "bg-red fg-white",
            title: "Skutečně chcete email IGNOROVAT ?",
            content: "<div><strong>Od:</strong> "+ sender +"</div><div><strong>Předmět:</strong> "+ subject +"</div>",
            actions: [
                {
                    caption: "Ignorovat",
                    cls: "js-dialog-close alert",
                    onclick: function(){
                        var data = "action=emailActionIgnore&id="+id;
                       processRequest(data);
                    }
                },
                {
                    caption: "Ponechat",
                    cls: "js-dialog-close success",
                    onclick: function(){
                        $(".action-button").each(function(){
                            $(this).removeClass('active');
                        });
                    }
                }
            ]
        });
}











function receivedCorrectInvoice(id,sender,subject){
    var data = "ajax.php?action=podatelnasv_matchIncorrectInvoice&id="+id;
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
function reportIncorrectInvoice(id,sender,subject){
    var data = "ajax.php?action=podatelnasvj_reportIncorrectInvoice&id="+id;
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

function cancelIncorrectInvoice(id, sender, subject){
    var data = "action=podatelnasvj_cancelIncorrectInvoice&id="+id;
    showMetroDialog("bg-indigo fg-white","600","Potvrzení volby - Odebrat Příznak Chybná faktura","<div><strong>Od:</strong> "+ sender +"</div><div><strong>Předmět:</strong> "+ subject +"</div>","Ano, Odebrat","success","Ne, Ponechat","bg-indigo fg-white",data,id);
}

function cancelWaitingApproval(id, sender, subject){
    var data = "action=podatelnasvj_cancelWaitingApproval&id="+id;
    showMetroDialog("bg-lightIndigo fg-white","600","Potvrzení volby - Odebrat Příznak Čeká na potvrzení","<div><strong>Od:</strong> "+ sender +"</div><div><strong>Předmět:</strong> "+ subject +"</div>","Ano, Odebrat","success","Ne, Ponechat","bg-lightIndigo fg-white",data,id);
}

function reportMissingConfirmation(id,sender,subject){
    var data = "ajax.php?action=podatelnasvj_reportMissingConfirmation&id="+id;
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

    Metro.dialog.create({
            clsTitle: "bg-lightIndigo fg-white",
            title: "Potvrzení volby - Faktura čeká na potvrzení",
            content: "<div><strong>Od:</strong> "+ sender +"</div><div><strong>Předmět:</strong> "+ subject +"</div>",
            actions: [
                {
                    caption: "Potvrdit volbu",
                    cls: "js-dialog-close bg-lightIndigo fg-white",
                    onclick: function(){
                        var data = "action=podatelnasvj_emailReportMissingConfirmation&id="+id;
                        processRequest(data);
                    }
                },
                {
                    caption: "Vrátit zpátky",
                    cls: "ml-10 js-dialog-close success",
                    onclick: function(){
                        $("#actionButton"+ id).toggleClass('active');
                    }
                }
            ]
        });
}

function reportSPAM(id,sender,subject){
        
        Metro.dialog.create({
            clsTitle: "bg-red fg-white",
            title: "Skutečně chcete email IGNOROVAT ?",
            content: "<div><strong>Od:</strong> "+ sender +"</div><div><strong>Předmět:</strong> "+ subject +"</div>",
            actions: [
                {
                    caption: "Ignorovat",
                    cls: "js-dialog-close alert",
                    onclick: function(){
                        var data = "action=podatelnasvj_emailReportSpam&id="+id;
                       processRequest(data);
                    }
                },
                {
                    caption: "Ponechat",
                    cls: "js-dialog-close success",
                    onclick: function(){
                        $(".action-button").each(function(){
                                    $(this).removeClass('active');
                                });
                    }
                }
            ]
        });

};

function receivedConfirmation(id,sender,subject){
    var data = "ajax.php?action=podatelnasvj_matchApproval&id="+id;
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
}



function replyAttachmentToggle(id){
    $("#originalAttachment"+ id).toggle();
    $("#replyAttachment"+ id).toggle();
    //Refill Attachment array
    var atts = [];
    var x = 0;
    $(".replyAttachmentButton" ).each(function() {
        if ($(this).css("display")!="none"){
            atts[x]=($(this).attr('data-id'));
            x++;
        };
    });
    $("#form_attachments").val(atts);
    if (atts.length==0){
        $("#replyAttachmentHelp").show();
    }else{
        $("#replyAttachmentHelp").hide();
    }
}



function submitEmailReplyForm(){
    $('#form_recipients').val($('#form_recipients_visible').val());
    var data = $("#form_fancyform").serialize();
    var recipients = $("#form_recipients").val().replace(/\s/g, '').split(",");
    var error = "";
    var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    if(recipients.length > 0 && $("#form_recipients").val()!=""){
        $.each(recipients, function(key,value) {
            if (regex.test(value) == false){
                error = value +" Není platná emailová adresa";
            }
        }); 
    }else{
       error = "Chybí příjemce";
    }
    if (error !=""){
        var infobox = Metro.infobox.create("<h3><span class='mif-error'></span>"+ error +"</h3><div class='text-center'><button class='button  light large' onclick='Metro.infobox.close($(\".info-box\"))'>Zavřít</button></div>", "alert",{closeButton:true});
    }else{
        processRequest(data);
        Fancybox.close();
    }
    return true;
}

function backToIncorrectInvoiceList(){
    $("#backToListButton").hide();
    $("#emailIncorrectInvoiceList").show();
    $("#emailPreview").hide();
    $("#invoiceListHeader").html('<span class="mif-uninstall"></span> Seznam emailů čekajících na opravu faktury');
    $("#emailIncorrectInvoiceAttPreview").html('<div class="h3 text-light mt-10 pt-5 text-center fg-gray"> Zvolte Email a pak přílohu</div>');
    $("#emailIncorrectInvoiceAttHeader").hide();
}

function loadAttachmentIncorrectInvoice(id){
    $("#incorrectAttachmentButton"+id).addClass("info");
    var url = "json/.php?action=getEmailAttachment&id="+id;
    var data = AjaxLoad(url,"json");
    if (data.result){
        var file = "getfile.php?action=getEmailAttachment&id="+ id +"?_r="+genHash();
        $("#emailIncorrectInvoiceAttName").html(data.result[0].name);
        $("#emailIncorrectInvoiceAttHeader").show();
        $("#emailIncorrectInvoiceAttAddBtn").html(`<button class="image-button m-2 success" onClick="markAttachmentIncorrectInvoice(`+ data.result[0].id +`,'add')"><span class="mif-checkmark icon"></span><span class="caption">Připojit</span></button>`);
        $("#emailIncorrectInvoiceAttIgnBtn").html(`<button class="image-button m-2 alert" onClick="markAttachmentIncorrectInvoice(`+ data.result[0].id +`,'ignore')"><span class="mif-cancel icon"></span><span class="caption">Ignorovat</span></button>`);
        //Zobraz nahled a dostupne Akce
        if (data.result[0].contentType =="application/octet-stream" || data.result[0].contentType =="application/pdf"){
            $("#emailIncorrectInvoiceAttPreview").html("<embed id='attPreview' src='"+ file +"'  width='100%' height='600px'/>");
        }else if (data.result[0].name.toLowerCase().match(/.jpg$/) != null){
            $("#emailIncorrectInvoiceAttPreview").html("<img src='"+ file +"'  width='100%' height='600px'/>");
        }else{
            $("#emailIncorrectInvoiceAttPreview").html('<h2 class="mt-20 text-light">Nebyl vybrán email. <br/><small>Zvolte email a následně přílohu v levé části obrazovky</small></h2>');
        }
    }else{
        console.log("bad request");
    }
}

function markAttachmentIncorrectInvoice(id,action){
    console.log(action,id);
    var newCssClass = action=="add" ? "success" : "alert";
    var attsAdd     = [];
    var attsIgnore  = [];
    var x = 0;
    var y = 0;
    var nextAtt = 0;
    $("#incorrectAttachmentButton"+id).removeClass('info').removeClass('success').removeClass('alert').addClass(newCssClass);
    
    // 1.st round
    $(".attachmentIncorrectEmail" ).each(function() {
        if ($(this).hasClass("success")){
            attsAdd[x]=($(this).attr('data-id'));
            x++;
        }else if ($(this).hasClass("alert")){
            attsIgnore[y]=($(this).attr('data-id'));
            y++;
        }else{
            nextAtt = nextAtt==0 ? $(this).attr('data-id') : nextAtt;
        }
    });
    $("#form_attsAdd").val(attsAdd);
    $("#form_attsIgnore").val(attsIgnore);
    if (nextAtt != 0){
        loadAttachmentIncorrectInvoice(nextAtt);
    }else{
        var output = `<h2 class="mt-20 mb-20 text-light fg-green"><span class="mif-checkmark"></span> Všechny přílohy byly zpracovány</h2>
                         <button class="command-button primary  rounded m-1" onclick="submitFancyFormFancyClose()">
                                <span class="mif-mail icon"></span>
                                <span class="caption">
                                    Zpracovat email a Přílohy
                                    <small>Zvolené přílohy se připojí k novému emailu</small>
                                </span>
                            </button>
        `;
        $("#emailIncorrectInvoiceAttHeader").hide();
        $("#emailIncorrectInvoiceAttPreview").html(output);
    }
    console.log(attsAdd);
    console.log(attsIgnore);
    console.log(nextAtt);

}

function loadEmailIncorrectInvoice(id){
    $("#form_emailIncorrectInvoice").val(id);
    var url = "json/inbox.php?action=podatelnasvj_loadEmailPreview&id="+ id;
    var data = AjaxLoad(url,"json");
    if (data){
        if (data.result==true){
            $("#invoiceListHeader").html('<span class="mif-mail-read"></span> Náhled emailu ');
            $("#emailIncorrectInvoiceList").hide();
            $("#backToListButton").show();
            $("#emailPreview").show();
            $("#previewSubject").html(data.data.subject);
            $("#previewFrom").html(data.data.senderEmail);
            $("#previewReceivedDateTime").html(data.data.receivedDateTime);
            $("#form_confirmationEmailId").val(data.data.id);

            var attList = JSON.parse(data.data.attachmentList);
            var out = "";
            $.each(attList, function(key,value) {
                
                out += '<button class="image-button m-2 attachmentIncorrectEmail" id="incorrectAttachmentButton'+ value.attachmentId +'" data-id="'+ value.attachmentId +'" onClick="loadAttachmentIncorrectInvoice('+ value.attachmentId +')"><span class="mif-attachment icon"></span><span class="caption">'+ value.attachmentName +'</span></button>';
            }); 
            $("#previewAttachmentList").html(out);
            var url = "getfile.php?action=podatelnasvj_getEmailPlain&id="+id;
            email = AjaxLoad(url,'text');
            $("#previewMessage").html("<PRE>"+ email +"</PRE>");
            
        }else{
            console.log("ERR");
        }
    }
}

function loadEmailWaitingApproval(id){
    var url = "json/inbox.php?action=podatelnasvj_loadEmailPreview&id="+ id;
    var data = AjaxLoad(url,"json");
    if (data){
        if (data.result==true){
            $("#emailWaitingApprovalPreview").show();
            $("#emailWaitingApprovalNoEmail").hide();
            $("#previewSubject").html(data.data.subject);
            $("#previewFrom").html(data.data.senderEmail);
            $("#previewReceivedDateTime").html(data.data.receivedDateTime);
            $("#form_confirmationEmailId").val(data.data.id);

            var attList = JSON.parse(data.data.attachmentList);
            var out = "";
            $.each(attList, function(key,value) {
                
                out += '<button class="image-button m-2"><span class="mif-attachment icon"></span><span class="caption">'+ value.attachmentName +'</span></button>';
            }); 
            $("#previewAttachmentList").html(out);
            var url = "getfile.php?action=podatelnasvj_getEmailPlain&id="+id;
            email = AjaxLoad(url,'text');
            $("#previewMessage").html("<PRE>"+ email +"</PRE>");
            
        }else{
            console.log("ERR");
        }
    }
}


function submitFancyFormFancyClose(){
    var data = $("#form_fancyform").serialize();
    processRequest(data,true);
}


$(document).ready(function() {
    $('#datatable').off('click');
    $('#datatable').on( 'click', ' td', function () {
        var table = $("#datatable").DataTable();
        var cellIndex = table.cell(this).index();
        // Email preview click
        if (cellIndex.columnVisible <3){
        var data = "ajax.php?action=emailProcess&id="+table.row(this).data().id;
        Fancybox.show([
            {
                src: data,
                type: "ajax",
                preloader: "true",
                width: "600",
                height : "400",
                autoSize: "false",
                cache: false,
            }
            ]);
        }
    });
});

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
    var url = "json.php?action=getEmailAttachment&id="+$(obj).attr("data-id")
    var data = AjaxLoad(url,"json");
    if (data.result[0].id>0){
        showAttachmentOptions(data.result[0]);
    }else{
        showAttachmentOptions("nodata");
    }
}

function updateSpitDocumentFlag(){
    var flag = $('#form_pagesFlag').val();
    if (flag==0){
        $('#form_pagesFlag').val(1);
    }else{
        $('#form_pagesFlag').val(0);
    }
    console.log(flag);
    console.log($('#form_pagesFlag').val());

}

function attachementZipLoadContent(id){
    var response = AjaxLoad('json/json.php?action=invoice_attachmentGetZipContent&id='+id,'json');
    if (response.result == false){
        var notify = Metro.notify;
            notify.setup({width: 300,                duration: 1500,                animation: 'easeOutBounce',                distance:80,                timeout:2000            });
            notify.create(response.message,"<h5>Chyba </h5>",{cls:'alert'});
            notify.reset();
    }else{
        if (response.data.length>0){
            $("#attachementZipContent").append("<div class='m-2 ml-10'><input type='hidden' name='asasa' value='aaa'/><h4 class='border-bottom bd-gray fg-dark'>Obsah archivu:</h4><ul class='list'>");
            $("#attachmentZipButton").hide();
            jQuery.each(response.data,function(index,item){
                //$("#attachementZipContent").append(item.name);
                //$("#attachementZipContent").append(`<li class='bg-lightGray-hover m-2 p-1'  style='list-style-type: none'><img class='avatar ml-2 mif-file-empty' ><span class='label ml-3 m-2'>`+ item.name+ `</a></span><span class='second-label ml-4'></span><span id='iconAtt`+ item.index +`' class='second-action place-right fg-amber mr-5 mif-2x mif-file-upload' title='Rozbalit soubor' onClick='console.log(`+item.index+`)' style='cursor:pointer'></span></li>`);
                $("#attachementZipContent").append(`<li class='bg-lightGray-hover ml-10 pl-10'  style='list-style-type: none'>
                     <input type="checkbox" name='archiveFile[]' data-role='checkbox' value='`+ item.index +`'   data-caption="`+ item.name +`" >`);
            });
               $("#attachementZipContent").append(`<div class='text-center'><button class='button primary' onClick='attachmenZipContentClick(`+ response.email_id +`,`+id+`); return false;' >Rozbalit a připojit k emailu</button></div>`);
            $("#attachementZipContent").append("</UL></div>");
        }else{
            var notify = Metro.notify;
            notify.setup({width: 300,                duration: 1500,                animation: 'easeOutBounce',                distance:80,                timeout:2000            });
            notify.create("Chybi data","<h5>Chyba </h5>",{cls:'alert'});
            notify.reset();
        }
    }
}

function attachmenZipContentClick(emailId, AttachmentId){
    var files = $("input[name='archiveFile[]']").serialize();
    console.log(emailId);
    var data = "action=podatelnasvj_attachmentExtractFiles&id="+ AttachmentId +"&"+files;
    var response = processRequest(data);
    if (response == true){}
        Fancybox.close();
        var data = "ajax.php?action=podatelnasvj_emailProcess&id="+emailId;
        Fancybox.show([
            {
                src: data,
                type: "ajax",
                preloader: "true",
                width: "600",
                height : "400",
                autoSize: "false",
                cache: false,
            }
            ]);
    }

function showAttachmentOptions(obj){
    var path = "<?php echo $podatelnaPPM["attUrlPath"]?>";
    var file = "getfile.php?action=getEmailAttachment&id="+ obj.id +"?_r="+genHash();
console.log(obj);
    if (obj == "nodata"){
       
    }else{
        console.log(obj);
        //Zobraz nahled a dostupne Akce
        if (obj.contentType =="application/octet-stream" || obj.contentType =="application/pdf"){
            $("#attachmentPreview").html("<embed id='attPreview' src='"+ file +"'  width='100%' height='600px'/>");
        }else if (obj.name.toLowerCase().match(/.pdf$/) != null){
            $("#attachmentPreview").html("<img src='"+ file +"'  width='100%' height='600px'/>");
        }else if (obj.name.toLowerCase().match(/.xls/) != null && (obj.type ==10)){
            $("#attachmentPreview").html("<div class='h2 text-light mt-3 pt-1 text-center fg-gray'>Excel neni k dispozici</div><div class='h3 text-light mt-3 pt-1 text-center fg-gray'><a href='"+ file +"' target='_blank'><span class='mif-cloud-download icon'></span> Stáhnout přílohu</a></div>");
            $("#attachmentPreview").append(
            `<div class='text-center mt-10'>
                                    <button class="image-button bg-green fg-white" onClick="updateAttachmentType('excel2pdf')">
                                       <span class="mif-file-excel icon"></span>
                                       <span class="caption">Převést do PDF a vytěžit</span>
                                    </button><br/>
                                    <input type="checkbox" data-role="checkbox" data-style="2" data-caption="Ponechat Excel jako přílohu faktury" data-cls-caption="fg-green text-bold" data-cls-check="bd-cyan myCheck">
                                </div>`);
        }else if (obj.name.toLowerCase().match(/.zip/)  != null && (obj.type ==10)){
            $("#attachmentPreview").html  (`<div class='h2 text-light mt-3 pt-1 text-center fg-gray'>ZIP archiv</div>`);
            $("#attachmentPreview").append(`<div class='h3 text-light mt-3 pt-1 text-center fg-gray'><a href='`+ file +`' target='_blank'><span class=\"mif-cloud-download icon\"></span> Stáhnout přílohu</a></div>`);
            $("#attachmentPreview").append(
                `<div class='text-center mt-10' id='attachmentZipButton'>
                                    <button class="image-button bg-green fg-white" onClick="attachementZipLoadContent(`+ obj.id +`); return false;">
                                       <span class="mif-file-zip icon"></span>
                                       <span class="caption">Zobrazit obsah archivu</span>
                                    </button><br/>
                                </div>`);
            $("#attachmentPreview").append(`<div id='attachementZipContent'></div>`);
        }else{
            $("#attachmentPreview").html("<div class='h2 text-light mt-3 pt-1 text-center fg-gray'>Náhled neni k dispozici</div><div class='h3 text-light mt-3 pt-1 text-center fg-gray'><a href='"+ file +"' target='_blank'><span class='mif-cloud-download icon'></span> Stáhnout přílohu</a></div>");
        }

        // Faktura jiz byla uplne, nebo castecne zpracovana
        if (obj.attInUse>0){
            $("#attachmentOptionAuto").hide();
            $("#attachmentOptionAutoSplit").hide();
            $("#attachmentOptionManual").hide();
            $("#attachmentOptionKeep").hide();
            $("#attachmentOptionIgnore").hide();
            $("#attProcessed").show();
            
        }else{
            // Nezpracovana priloha
            $("#attProcessed").hide();
            if (obj.state != 99){
                $("#attachmentOptions").show();
                if (obj.contentType =="application/octet-stream" || obj.contentType =="application/pdf"){
                    $("#attachmentOptionAuto").show();
                    $("#attachmentOptionAutoSplit").show();
                    $("#attachmentOptionManual").show();
                    $("#attachmentOptionKeep").show();
                    $("#attachmentOptionIgnore").show();
                }else if (obj.name.toLowerCase().match(/.pdf$/) != null){
                    $("#attachmentOptionAuto").hide();
                    $("#attachmentOptionAutoSplit").hide();
                    $("#attachmentOptionManual").show();
                    $("#attachmentOptionKeep").show();
                    $("#attachmentOptionIgnore").show();
                }else{
                    $("#attachmentOptionAuto").hide();
                    $("#attachmentOptionAutoSplit").hide();
                    $("#attachmentOptionManual").hide();
                    $("#attachmentOptionKeep").show();
                    $("#attachmentOptionIgnore").show();
                }
            }
        }
        
        var text = obj.type==10 ? "" : "<h3 class='mt-1 fg-"+ obj.typeColorText +" text-light'><span class='icon mif-"+ obj.typeIcon +" '></span> "+ obj.typeName +"<h3>";
        $("#attachmentOptionShowStatus").show();
        $("#attachmentOptionShowStatus").html(text);
        
        
    
}

}

function showMultipleOptions(){
    $("#attachmentAutomaticMultiple").show();
}

function updateAttachmentType(state){
    //Split Invoice to Pages
    if (state == "auto"){
        var pages = [];
        $(".invoicePages" ).each(function() {
            if ($(this).val()!=""){
                pages.push($(this).val());
            }
        })
        console.log(pages.toString());
        $("#form_splitToPages").val(pages.toString());
    }

    $("#form_activeButtonType").val(state);
    var attachmentId = "#attachment-"+ $("#form_activeButtonId").val();
    var formData = $("#form_fancyform").serialize();
    var response = AjaxPOSTLoad("savedata.php",formData,'json');

    console.log(response);
    if (response.result == true){
        // Aktualizuj tabulku na pozadi
        $("#datatable").DataTable().ajax.reload(null,false);
        
        $(attachmentId).attr("data-type",response.type);
        if("color" in response){
            $(attachmentId).removeClass("secondary");
            $(attachmentId).addClass(response.color);
        }
        var nextAtt = 0;
        $(".attachmentButton" ).each(function() {
            if ($(this).attr("data-type")==10){
                nextAtt++;
                console.log($(this).attr('data-id')+ "is not done, Loading...");
                selectAttachment($(this).attr('data-id'));
            }else{
                console.log($(this).attr('data-id')+ "is done ("+  $(this).attr("data-type") + ")");
            }
        });
        if (nextAtt == 0){
            var infobox = Metro.infobox.create("<h3><span class='mif-done'></span> Všechny přílohy byly zpracovány</h3><div class='text-center'><button class='button  light large' onclick='Metro.infobox.close($(\".info-box\"))'>Zavřít</button></div>", "success",
                {
                    closeButton:true, 
                    onOpen: function(){
                    },
                    onClose: function(){
                        console.log("closing infobox");
                        Fancybox.close();
                    }
                });
        }

        var notify = Metro.notify;
            notify.setup({
                width: 300,
                duration: 1500,
                animation: 'easeOutBounce',
                distance:80,
                timeout:2000
            });
            notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
            notify.reset();
    }else{
        var notify = Metro.notify;
            notify.setup({
                width: 300,
                duration: 1500,
                animation: 'easeOutBounce',
                distance:80,
                timeout:4000
            });
            notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
            notify.reset();
    }

    //Cleanup
    $("#form_keepExcelAtt").val(0);
    $("#form_pagesFlag").val(0);
    $("#form_splitToPages").val("");

}


</script>






</body>
</html>