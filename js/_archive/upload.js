
$(function() {

    // preventing page from redirecting
    $("html").on("dragover", function(e) {
        e.preventDefault();
        e.stopPropagation();
        $("#uploadAreaText").text("ZDE Přetáhněte soubor");
        $("#uploadArea").removeClass (function (index, className) {return (className.match (/(^|\s)bg-\S+/g) || []).join(' ');});
        $("#uploadArea").removeClass (function (index, className) {return (className.match (/(^|\s)fg-\S+/g) || []).join(' ');});
        $("#uploadArea").addClass("bg-yellow");
        $("#uploadArea").addClass("fg-darkRed");

    });
    $("html").on("drop", function(e) { 
        e.preventDefault(); e.stopPropagation(); 
        ResetUploadArea();
    
    });



    // Drag over
    $('#uploadArea').on('dragover', function (e) {
        e.stopPropagation();
        e.preventDefault();
        $("#uploadAreaText").text("Uvolněním tlačítka začne upload");
    });

    // Drop
    $('#uploadArea').on('drop', function (e) {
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

        fd.append('file', file[0]);

        uploadData(fd);
    });

    // Open file selector on div click
    $("#uploadArea").click(function(){
        $("#file").click();
    });

    // file selected
    $("#file").change(function(){
        var fd = new FormData();
        var files = $('#file')[0].files[0];
        fd.append('file',files);
        uploadData(fd);
    });
});

// Sending AJAX request and upload file
function uploadData(formdata){
    // Append additional fields to uploaded file
    $("[id^='uploaditem']").each(function(i,obj){
        
        // If GetValueFrom attribute is defined, take it`s value, otherwise take value from current DIV         
        if ($(obj).attr('data-getValueFrom')){
            var inputObj ="#"+$(obj).attr('data-getValueFrom');
        }else{
            var inputObj = obj;
        }
        formdata.append($(obj).attr('name'),$(inputObj).val());
        console.log(formdata);
     });

     $.ajax({
        url: 'upload.php',
        type: 'post',
        data: formdata,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response){
            UploadResult(response);
            if ("redirectUrl" in response){
                console.log("RedirectUrl found");
                $.ajax({
                    url:response.redirectUrl,
                    type:'get',
                    dataType: 'html',
                    success: function(refreshData) {
                        var targetID = "#"+response.targetID;
                        console.log($(targetID));
                        $(targetID).html(refreshData);
                    }
                })
            }else{
                console.log("RedirectUrl not found");
            }
        }
    });
}

function UploadResult(data){
    console.log(data);
    var notify = Metro.notify;
    if (data.result == 1){
        notify.create("Soubor <strong>"+ data.filename +"</strong> byl uložen", "O.K. - Sobor byl nahrán", {
            keepOpen: false,
            cls: "success",
            width:400
        });
    }else{
        notify.create("Soubor se nepodařilo uložit. "+ data.msg, "Chyba během uploadu", {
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

    $("#uploadArea").addClass($("#uploadArea").attr("defaultbgcolor"));
    $("#uploadArea").addClass($("#uploadArea").attr("defaultfgcolor"));
    $("#uploadAreaIcon").addClass("mif-folder-open");
    $("#uploadAreaText").text($("#uploadArea").attr("defaulttext"));
}
