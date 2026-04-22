
$(function() {

    // preventing page from redirecting
    $("html").on("dragover", function(e) {
        e.preventDefault();
        e.stopPropagation();
        $("#uploadAreaText").text("ZDE Přetáhněte soubor");
        $("#uploadArea").removeClass (function (index, className) {return (className.match (/(^|\s)bg-\S+/g) || []).join(' ');});
        $("#uploadArea").removeClass (function (index, className) {return (className.match (/(^|\s)fg-\S+/g) || []).join(' ');});
        $("#uploadArea").addClass("bg-lightSteel");
        $("#uploadArea").addClass("fg-derk");
        ResetUploadArea();
    });
    $("html").on("drop", function(e) { 
        e.preventDefault(); e.stopPropagation(); 
        ResetUploadArea();
    });
    $("html").on("dragend", "#uploadArea", function(e) { 
        e.preventDefault(); e.stopPropagation(); 
        ResetUploadArea();
    });


    // Drag over
    $('html').on('dragover',"#uploadArea", function (e) {
        e.stopPropagation();
        e.preventDefault();
        $("#uploadAreaText").text("Uvolněním tlačítka začne upload");
    });

    // Drop
    $('html').on('drop',"#uploadArea",function (e) {
        e.stopPropagation();
        e.preventDefault();
        $("#uploadArea").removeClass (function (index, className) {return (className.match (/(^|\s)bg-\S+/g) || []).join(' ');});
        $("#uploadArea").removeClass (function (index, className) {return (className.match (/(^|\s)fg-\S+/g) || []).join(' ');});
        $("#uploadAreaIcon").removeClass (function (index, className) {return (className.match (/(^|\s)mif-\S+/g) || []).join(' ');});
        $("#uploadArea").addClass("bg-orange");
        $("#uploadArea").addClass("fg-white");
        $("#uploadAreaIcon").addClass("mif-upload");
        $("#uploadAreaText").text("Odesílam soubor...");

        var file = e.originalEvent.dataTransfer.files;
        uploadPrepareData(file[0]);
    });


    // file selected
    $("html").on("change","#uploadFile",function(){
        var file = $('#uploadFile')[0].files[0];
        uploadPrepareData(file);
    });



    $('html').on('click','#uploadLink',function(){
         $("#uploadFile").trigger('click');
    });
});

function allowPDFOnly(file){
 if (file.type!="application/pdf"){
        var notify = parent.Metro.notify;
        notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:5000});
        notify.create("Povolen je jenom soubor typu <strong>PDF </strong>","<h5>Chyba ! </h5>",{cls:'alert'});
        notify.reset();
        return false;
    }else{
        return true
    }
}


function uploadPrepareData(file){
    var fd = new FormData();
    
   
  
    // savedata Action
    if ($("#uploadArea").attr('data-action')){
        fd.append('action',$("#uploadArea").attr('data-action'));
    }
    // Parent ID
    if ($("#uploadArea").attr('data-parentId')){
        fd.append('parent_id',$("#uploadArea").attr('data-parentId'));
    }
    if ($("#uploadArea").attr('data-action')){
        fd.append('action',$("#uploadArea").attr('data-action'));
    }
    if ($("#uploadArea").attr('data-itemId')){
        fd.append('id',$("#uploadArea").attr('data-itemId'));
    }
    if ($("#uploadArea").attr('data-confirmation')){
        fd.append('confirmation',$("#uploadArea").attr('data-confirmation'));
    }
    if ($("#uploadArea").attr('data-doctype')){
        fd.append('doctype',$("#uploadArea").attr('data-doctype'));
    }

    // Extra data podle source
    if ($("#uploadArea").attr('data-source') == "smlouva"){
        if (!allowPDFOnly(file)){
            return false;
        }
        fd.append('subject_id',$("#form_subject_id").val());
        fd.append('supplier_id',$("#form_supplier_id").val());
        fd.append('smlouva_type_id',$("#form_smlouva_type_id").val());
        fd.append('valid_from',$("#form_valid_from").val());
        fd.append('valid_till',$("#form_valid_till").val());
        fd.append('permanent_contract',$("#form_permanent_contract").val());
        fd.append('notice_period',$("#form_notice_period").val());

    }else if ($("#uploadArea").attr('data-source') == "smlouva_attachment"){
        if (!allowPDFOnly(file)){
            return false;
        }
        fd.append('smlouva_doc_cat',$("#form_smlouva_doc_cat").val());
    }else if ($("#uploadArea").attr('data-source') == "dokument"){
        if (!allowPDFOnly(file)){
            return false;
        }
        fd.append('subject_id',$("#document_upload_subject_id").val());
        fd.append('document_name',$("#document_upload_document_name").val());
    }else if($("#uploadArea").attr('data-source') == "report"){
        if (!allowPDFOnly(file)){
            return false;
        }
        fd.append('subject_id',$("#document_upload_subject_id").val());
        fd.append('report_type',$("#document_upload_report_type").val());
        fd.append('report_date',$("#report_date").val());
        fd.append('report_kvartal_y',$("#report_kvartal_y").val());
        fd.append('report_kvartal_q',$("#report_kvartal_q").val());
    }else if($("#uploadArea").attr('data-source') == "zapis"){
        if (!allowPDFOnly(file)){
            return false;
        }
        fd.append('subject_id',$("#document_upload_subject_id").val());
        fd.append('zapis_type',$("#document_upload_zapis_type").val());
        fd.append('zapis_date',$("#zapis_date").val());
    }
    fd.append('file',file);
    uploadData(fd);

}


// Sending AJAX request and upload file
function uploadData(formdata){

     $.ajax({
        url: 'upload.php',
        type: 'post',
        data: formdata,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response){
            
            UploadResult(response);

            if (response.result==false){
                return false;
            }

            var skipPrimary     = $("#uploadArea").attr('data-skipPrimary');
            var skipConfirmation= $("#uploadArea").attr('data-skipConfirmation');
            var remove          = $("#uploadArea").attr('data-remove');
            var manualOnly      = $("#uploadArea").attr('data-manualOnly');
            var doctype         = $("#uploadArea").attr('data-doctype');
            var isConfirmation  = $("#uploadArea").attr('data-confirmation');
            var targetID  = $("#uploadArea").attr('data-target');
            var targetUrl = $("#uploadArea").attr('data-url')+"&source="+$("#uploadArea").attr('data-source')+"&remove="+remove+"&skipPrimary="+skipPrimary+"&isConfirmation="+isConfirmation+"&manualOnly="+manualOnly+"&skipConfirmation="+skipConfirmation;


            if ($("#uploadArea").attr('data-source') == "smlouva"){
                parent.reloadTable();
                parent.Fancybox.close(false);
            }else if ($("#uploadArea").attr('data-source') == "smlouva_attachment"){
                 parent.AjaxReloadContent("ajax.php?action=document_preview&type=S&id="+$("#uploadArea").attr('data-itemId')+"&reload=1","fancyformid"); 
                 parent.Fancybox.close(false);
            }else if ($("#uploadArea").attr('data-source') == "dokument"){
                parent.reloadTable();
                parent.Fancybox.close(false);
            }else if ($("#uploadArea").attr('data-source') == "report"){
                parent.reloadTable();
                parent.Fancybox.close(false);
            }else if ($("#uploadArea").attr('data-source') == "zapis"){
                parent.reloadTable();
                parent.Fancybox.close(false);
            }else if ($("#uploadArea").attr('data-source') == "renew"){
                  parent.AjaxReloadContent("ajax.php?action=reload_revize_renew&id="+$("#uploadArea").attr('data-itemId'),"revize_renew_box");
                  parent.reloadTable();
            }else if ($("#uploadArea").attr('data-source') == "revize"){
                AjaxReloadContent(targetUrl,targetID);
                AjaxReloadContent("ajax.php?action=reload_revize_detail_note&id="+ $("#uploadArea").attr('data-itemId')+"&source="+$("#uploadArea").attr('data-source'),"revize_content_note");  

            }else if ($("#uploadArea").attr('data-source') == "failureEdit"){
                console.log("XXX");
                parent.Fancybox.close(false);
            }else if ($("#uploadArea").attr('data-source') == "helpdesk_ticket_detail"){
                 parent.AjaxReloadContent("ajax.php?action=ticket_detail&id="+$("#uploadArea").attr('data-itemId'),"fancyformid"); 
                 parent.Fancybox.close(false);
            }
            
            Fancybox.close(false);
        }
    });
}

function UploadResult(data){
    var notify = parent.Metro.notify;
    if (data.result == 1){
        notify.create("Soubor byl uložen", "O.K.", {
            keepOpen: false,
            cls: "success",
            width:400
        });
    }else{
        notify.create("Soubor se nepodařilo uložit.", data.message, {
            keepOpen: false,
            cls: "alert",
            width:400
        });
    }
    ResetUploadArea();

}

function ResetUploadArea(){
    $("#uploadArea").removeClass (function (index, className) {return (className.match (/(^|\s)bg-\S+/g) || []).join(' ');});
    $("#uploadArea").removeClass (function (index, className) {return (className.match (/(^|\s)fg-\S+/g) || []).join(' ');});
    $("#uploadAreaIcon").removeClass (function (index, className) {return (className.match (/(^|\s)mif-\S+/g) || []).join(' ');});

    //$("#uploadArea").addClass($("#uploadArea").attr("defaultbgcolor"));
    //$("#uploadArea").addClass($("#uploadArea").attr("defaultfgcolor"));
    $("#uploadAreaIcon").addClass("mif-folder-open mif-3x fg-cyan");
    $("#uploadAreaText").html(`<a href="#" onclick="$('#uploadFile').trigger('click')">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení`);
}
