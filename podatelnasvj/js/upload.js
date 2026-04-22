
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
        var fd = new FormData();

      
        if ($("#uploadArea").attr('data-action')){
            fd.append('action',$("#uploadArea").attr('data-action'));
        }
        if ($("#uploadArea").attr('data-itemId')){
            fd.append('id',$("#uploadArea").attr('data-itemId'));
        }
        if ($("#uploadArea").attr('data-confirmation')){
            fd.append('confirmation',$("#uploadArea").attr('data-confirmation'));
        }
        fd.append('file', file[0]);

        uploadData(fd);
    });



    // file selected
    $("html").on("change","#uploadFile",function(){
        var fd = new FormData();
        var files = $('#uploadFile')[0].files[0];
        fd.append('file',files);
        if ($("#uploadArea").attr('data-action')){
            fd.append('action',$("#uploadArea").attr('data-action'));
        }
        if ($("#uploadArea").attr('data-itemId')){
            fd.append('id',$("#uploadArea").attr('data-itemId'));
        }
        if ($("#uploadArea").attr('data-confirmation')){
            fd.append('confirmation',$("#uploadArea").attr('data-confirmation'));
        }

        uploadData(fd);
    });

    $('html').on('click','#uploadLink',function(){
         $("#uploadFile").trigger('click');
    });
});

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
            var skipPrimary     = $("#uploadArea").attr('data-skipPrimary');
            var skipConfirmation= $("#uploadArea").attr('data-skipConfirmation');
            var remove          = $("#uploadArea").attr('data-remove');
            var manualOnly      = $("#uploadArea").attr('data-manualOnly');
            var isConfirmation  = $("#uploadArea").attr('data-confirmation');
            var targetID  = $("#uploadArea").attr('data-target');
            var targetUrl = $("#uploadArea").attr('data-url')+"&remove="+remove+"&skipPrimary="+skipPrimary+"&isConfirmation="+isConfirmation+"&manualOnly="+manualOnly+"&skipConfirmation="+skipConfirmation;

            if ($("#uploadArea").attr('data-source') == "invoiceDetail"){
                AjaxReloadContent(targetUrl,targetID);
            }else if ($("#uploadArea").attr('data-source') == "processDraftList"){
                reloadTable();

            // Potvrzeni o vykonani praci - nahrava spravce
            }else if ($("#uploadArea").attr('data-source') == "invoice_head_confirmation"){
                console.log("asasasas");
                $('#formApproverConfirmation').val('Potvrzení ve formě PDF');
                $("#uploadConfirmationForm").hide();
                checkConfirmationAttachement();
            }
            Fancybox.close(false);
        }
    });
}

function UploadResult(data){
    var notify = Metro.notify;
    if (data.result == 1){
        notify.create("Soubor byl uložen", "O.K.", {
            keepOpen: false,
            cls: "success",
            width:400
        });
    }else{
        notify.create("Soubor se nepodařilo uložit.", "Chyba během uploadu", {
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
