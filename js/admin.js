function processRequest(data,isFancy = false){
    console.log("Processing savedata: "+ data);
    var flag = false;
    $.ajax({	
        type: "POST",
        url: "savedata.php",
        data: data,
        dataType: 'JSON',
        async:false, // Async call turned off
        success: function(response) {
            flag = response.result;
            var notify = Metro.notify;
            notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
            if (response.result == true){
                flag = true;
                notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
                notify.reset();
                if (isFancy == true){
                    console.log("closing fancy");
                    Fancybox.close();
                }
            }else{
                notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
                notify.reset();
            }
            $(".action-button").each(function(){
                $(this).removeClass('active');
            });
            if ($("#datatable").length != undefined){
                var table = $("#datatable").DataTable();
                table.ajax.reload(null,false);
            }
        }
    });
    console.log("Processing done, response result: "+flag);
    return flag;
}



function AdminUserSettings(form){
    $("input, select").each(function(){
        $(this).removeAttr("disabled");
    });
var element = '#'+form+' input[name=\"id\"]';
    var id = $(element).val();
    var data =  $("#"+form).serialize();
    var response = processRequest(data);
    if (response == true){
        parent.reloadTable();
        AjaxReloadContent('ajax.php?action=reload_admin_settings_user&id='+id,'dataToDisplay')
    }
    return false;
}

function reloadTable(){
    setTimeout(function(){
        var table = $("#datatable").DataTable();
            table.ajax.reload(null,false)
        },1000);
}


function adminSubjectCardDataSubmit(formId){
    var id = $("#form_item_id").val();
    var totalResult = true;
    $(".validate").each(function(){
        result = ValidateFormItem(this);
        totalResult = (totalResult == false) ? false : result;
    });
    console.log(totalResult);
    if (totalResult == true){
        adminFormSubmit(formId);
    }else{
          var infobox = Metro.infobox.create("<h6><span class='mif-error'></span> Chybí některé informace. Zkontrolujte formulář.</h6><div class='text-center'><button class='button light' onclick='Metro.infobox.close($(\".info-box\"))'>Zavřít</button></div>", "alert",{closeButton:true});
    }
    return false;
}

function adminSubjectCardDataRemove(id,subject_id,type,area,action,source){
       console.log(source);
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Skutečně chcete odstranit záznam?",
        content: "<div class='row'><div class='cell'><strong>Oblast :</strong></div><div class='cell'>"+ area +"</div></div><div class='row'><div class='cell'><strong>Postup :</strong></div><div class='cell'>"+ action +"</div></div>",
        actions: [
            {
                caption: "Odstranit",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=subjectcard_data_remove&id="+id;
                    var response = submitData(data);
                    console.log(response);
                    if (response){
                        if (source=="detail"){
                            parent.AjaxReloadContent("ajax.php?action=admin_subjectcard_detail&source=detail&reload=1type="+type+"&id="+subject_id,"fancyformid");  
                            reloadTable();
                        }  else{
                            parent.AjaxReloadContent("ajax.php?action=admin_subjectcard_data&source=table&reload=1&type="+type+"&id="+subject_id,"fancyformid");  
                            reloadTable();
                        }
                    }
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

function adminSubjectCardServiceToggle(relationship_id, subject_id, service_id, serviceName){
    var currentState   = relationship_id=="" ? "Neaktivní" : "Aktivní";
    var newstate       = relationship_id!="" ? "Neaktivní" : "Aktivní";
    var currentColor   = relationship_id=="" ? "fg-red" : "fg-green";
    var newcolor       = relationship_id!="" ? "fg-red" : "fg-green";
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Skutečně chcete změnit stav služby?",
        content: "<div class='row'><div class='cell'><strong>Název služby :</strong></div><div class='cell'>"+ serviceName +"</div></div>  <div class='row'><div class='cell'><strong>Změna stavu :</strong></div><div class='cell "+ currentColor +"'>z "+ currentState +" na <strong class='"+newcolor+"'>"+ newstate +"</strong></div></div>",
        actions: [
            {
                caption: "Změnit",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=subjectcard_service_toggle&subject_id="+subject_id+"&service_id="+service_id;
                    var response = submitData(data);
                    console.log(response);
                    if (response){
                        AjaxReloadContent("ajax.php?action=admin_subjectcard_detail&source=detail&reload=1&type="+$("#form_type").val()+"&id="+subject_id,"fancyformid");  
                        reloadTable();
                    }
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

function adminFormSubmit(formId){
        $("input, select").each(function(){
            $(this).removeAttr("disabled");
        });
            
        var id = $("#form_item_id").val();
        var source = $("#form_source").val();
        var action = $("#form_action").val();

        var response = submitFormJSON(formId);
        var notify = parent.Metro.notify;

        console.log(action,source);
        if (response.result == true){
            notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
            notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
            notify.reset();
            
            // Aktualizujeme zobrazované informace podle typu formuláře (source / action )
            if (action=="subjectcard_head"){
                if (source=="detail"){
                    parent.AjaxReloadContent("ajax.php?action=admin_subjectcard_detail&source=detail&reload=1&type="+$("#form_type").val()+"&id="+id,"fancyformid");  
                }

            }else if(action=="subjectcard_data"){
                if (source=="detail"){
                    parent.AjaxReloadContent("ajax.php?action=admin_subjectcard_detail&source=detail&reload=1&type="+$("#form_type").val()+"&id="+id,"fancyformid");  
                }else{
                    parent.AjaxReloadContent("ajax.php?action=admin_subjectcard_data&source="+source+"&reload=1&type="+$("#form_type").val()+"&id="+id,"fancyformid");  
                }
            }
            parent.reloadTable();
            parent.Fancybox.close(false);
            
        }else{
            notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
            notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
            notify.reset();
        }
    return false;
}