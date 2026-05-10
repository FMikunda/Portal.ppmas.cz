function revizeFormatNumberOnly(item){
    $(item).val($(item).val().replace(/[^0-9]/g, ''));
      if ($(item).val() == "") {
        $(item).val("");
      }
}


function revizeGetUserFriendlyInterval(interval,unit){
    var units = []
    units["D"] = ["Den","Dny","Dnů"];
    units["M"] = ["Měsíc","Měsíce","Měsíců"];
    units["R"] = ["Rok","Roky","Let"];
    units["Z"] = ["Závada","Závady","Závad"];

    if (interval == 1){
        return units[unit][0];
    }else if(interval < 5){
        return units[unit][1];
    }else{
        return units[unit][2];
    }
}
function AjaxLoad(url,type){
    var result = "";
    $.ajax({
        url     :url,
        type    :'GET',
        dataType: type,
        async:false,
        success : function(data){
            result =  data;
        }
    });
    return result;
}

function revizePreview(id){
    var data = "detail.php?id="+id;
    Fancybox.show([
      {
          src: data,
          type: "ajax",
          preloader: "true",
          width: "100%",
          height : "400",
          autoSize: "false",
          cache: false,
      }
      ]);
}

function renewPreview(id){
    var data = "renew.php?id="+id;
    Fancybox.show([
      {
          src: data,
          type: "ajax",
          preloader: "true",
          width: "100%",
          height : "400",
          autoSize: "false",
          cache: false,
      }
      ]);
}
function renewStart(id){
    var data = "form.php?action=revize_form_renew&id="+id;
    Fancybox.show([
      {
          src: data,
          type: "iframe",
          width: "700",
          height : "100%",
          cache: false,
      }
      ]);
}

function revizeUpdateRenewSupplier(formId){
    var totalResult = true;
    var result = true;

    if ($("#supplier_id").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte dodavatele</h6>'});
        return false;
    }

    if ($("#supplier_contact_id").val()=="" || $("#supplier_contact_id").val()==null ){
        if ($("#supplier_contact_name").val()==""){
            Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte kontaktní osobu, nebo zadejte novou</h6>'});
            return false;
        }
    }

    if ($("#original_supplier").val() != $("#supplier_id").val()){
        Metro.dialog.create({
            clsTitle: "bg-red fg-white",
            width: '800px',
            title: 'Pozor, byl změněn dodavatel ',
            content: '<h6>Změnou dodavatele se restartuje proces obnovy. Skutečně pokračovat? </h6>',
            actions: [
                {
                    caption: 'Ano, pokračovat',
                    cls: "js-dialog-close bg-red fg-white",
                    onclick: function(){
                        revizeRenewFormSubmit(formId);
                    }
                },
                {
                    caption: 'Ne, ponechat',
                    cls: "ml-10 js-dialog-close bg-green fg-white",
                    onclick: function(){
                    }
                }
            ]
        });
    }else{
        revizeRenewFormSubmit(formId);
    }
    return false;
}

function revizeSubmitOrder(formId){

    
    var recipients  = $("#form_recipients").val().replace(/\s/g, '').split(",");
    var toCcs       = $("#form_cc").val().replace(/\s/g, '').split(",");

    console.log(recipients);
    console.log(toCcs);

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

    if(toCcs.length > 0 && $("#form_cc").val()!=""){
        $.each(toCcs, function(key,value) {
            if (regex.test(value) == false){
                error = value +" Není platná emailová adresa";
            }
        }); 
    }

    if (error !=""){
        var infobox = Metro.infobox.create("<h3><span class='mif-error'></span>"+ error +"</h3><div class='text-center'><button class='button  light large' onclick='Metro.infobox.close($(\".info-box\"))'>Zavřít</button></div>", "alert",{closeButton:true});
    }else{
        revizeRenewFormSubmit(formId);
    }
    return false;
}

function revizeSubmitMultipleOrder(formId){
    if ($('input[name="multipleOrder[]"]:checked').length === 0){
        Metro.dialog.create({clsTitle: "bg-red fg-white", width: '400px', title: 'Chyba', content: '<h6>Vyberte alespoň jeden záznam</h6>'});
        return false;
    }
    if (!$("#supplier_contact_id").val()){
        Metro.dialog.create({clsTitle: "bg-red fg-white", width: '400px', title: 'Chyba', content: '<h6>Zvolte kontaktní osobu</h6>'});
        return false;
    }
    revizeRenewFormSubmit(formId);
    return false;
}

function revizeSubmitMultipleOrderUrgency(formId){
    if ($('input[name="multipleOrder[]"]:checked').length === 0){
        Metro.dialog.create({clsTitle: "bg-red fg-white", width: '400px', title: 'Chyba', content: '<h6>Vyberte alespoň jeden záznam</h6>'});
        return false;
    }
    revizeRenewFormSubmit(formId);
    return false;
}

function revizeSubmitSingleEmail(formId){
    var recipients  = $("#form_recipients").val().replace(/\s/g, '').split(",");
    var toCcs       = $("#form_cc").val().replace(/\s/g, '').split(",");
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
     if(toCcs.length > 0 && $("#form_cc").val()!=""){
        $.each(toCcs, function(key,value) {
            if (regex.test(value) == false){
                error = value +" Není platná emailová adresa";
            }
        }); 
    }

    if (error !=""){
        var infobox = Metro.infobox.create("<h3><span class='mif-error'></span>"+ error +"</h3><div class='text-center'><button class='button  light large' onclick='Metro.infobox.close($(\".info-box\"))'>Zavřít</button></div>", "alert",{closeButton:true});
    }else{
        revizeRenewFormSubmit(formId);
    }
    return false;
}


function revizeUpdateRenewRealize(formId){
    if ($("#form_realize_date").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte termín realizace</h6>'});
            return false; 
    }else{
        revizeRenewFormSubmit(formId);
    }
}

function revizeAddFailure(formId){
    var id = $("#form_item_id").val();
    if ($("#failure_text").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zadejte text závady</h6>'});
        return false; 
    }else{
        if ($("#failure_type").val()=="" || $("#failure_type").val()==null ){
            Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zadejte typ závady</h6>'});
            return false; 
        }else{
            revizeRenewFormSubmit(formId);
            
        
        }
    }
}
function revizeAddNote(formId){
    var id = $("#form_item_id").val();
    if ($("#note_text").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zadejte text poznámky</h6>'});
        return false; 
    }else{
        revizeRenewFormSubmit(formId);
    }
    return false;
}
function revizeEditFailure(formId){
    var id = $("#form_item_id").val();
    var revize_id = $("#form_revize_id").val();
    if ($("#failure_text").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zadejte text závady</h6>'});
        return false; 
    }else{
        if ($("#failure_type").val()=="" || $("#failure_type").val()==null ){
            Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zadejte typ závady</h6>'});
            return false; 
        }else{
           revizeRenewFormSubmit(formId);
        }
    }
 
}

function revizeStopProcessing(id){
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Skutečně chcete záznam deaktivovat?",
        content: "<div><ul><li>Zastaví se sledování Platnosti záznamu<li>Zruší se proces obnovy</ul></div>",
        actions: [
            {
                caption: "Deaktivovat",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=revize_stop_processing&id="+id;
                    var response = submitData(data);
                    if (response){
                       parent.reloadTable();
                       parent.Fancybox.close(false);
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

function revizeStartProcessing(id){
    Metro.dialog.create({
        clsTitle: "bg-emerald fg-white",
        title: "Skutečně chcete záznam aktivovat?",
        content: "<div><ul><li>Záznam se obnoví s původni platností</li></div>",
        actions: [
            {
                caption: "Aktivovat",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=revize_start_processing&id="+id;
                    var response = submitData(data);
                    if (response){
                       parent.reloadTable();
                       parent.Fancybox.close(false);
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

function revizeRemoveFailure(id,revize_id,source,text){
        
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Skutečně chcete odstranit Závadu?",
        content: "<div><strong>Text závady:</strong> "+ text +"</div>",
        actions: [
            {
                caption: "Odstranit",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=revize_zavada_remove&id="+id;
                    var response = submitData(data);
                    if (response){
                        if (source=="renew"){
                            parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&id="+revize_id,"revize_content_renew_note");  
                            parent.AjaxReloadContent("ajax.php?action=reload_revize_zavada_list&id="+revize_id+"&source="+source+"&remove=1","revize_content_renew_zavada_list"); 
                        }else if (source=="review"){
                            console.log("asasa")
                            AjaxReloadContent("ajax.php?action=reload_revize_zavada_list&id="+revize_id+"&source="+source+"&remove=1","revize_content_review_zavada_list"); 
                        }else{
                            parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&id="+revize_id,"revize_content_note");  
                            parent.AjaxReloadContent("ajax.php?action=reload_revize_zavada_list&id="+revize_id+"&source="+source+"&remove=1","revize_content_zavada_list"); 
                            parent.reloadTable();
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
function RevizeFailureRemoveDocument(filename, document_id, failure_id, revize_id){

    console.log(document_id, failure_id);
    var source = $("#form_source").val();
 Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Skutečně chcete odstranit Dokument? \n Akci nelze vrátit zpět",
        content: "<div><strong>Název dokumentu: </strong> "+ filename +"</div>",
        actions: [
            {
                caption: "Odstranit",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=revize_failure_document_remove&id="+document_id;
                    var response = submitData(data);
                    if (response){

                        parent.Fancybox.close(false);
                        parent.Fancybox.show([{src: "form.php?action=revize_form_zavada_edit&id="+failure_id+"&source="+source,type: "iframe",width:"700", height:"600"}]);
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_document_list&id="+revize_id+"&source="+source+"&remove=1","revize_content_document_list"); 
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&source=revize&id="+revize_id,"revize_content_note");  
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

function revizeRemoveDocument(id,revize_id,source,filename){
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Skutečně chcete odstranit Dokument?",
        content: "<div><strong>Název dokumentu: </strong> "+ filename +"</div>",
        actions: [
            {
                caption: "Odstranit",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=revize_document_remove&id="+id;
                    var response = submitData(data);
                    if (response){
                        if (source=="renew"){
                            parent.AjaxReloadContent("ajax.php?action=reload_revize_renew&id="+revize_id,"revize_renew_box");  
                            parent.reloadTable();
                        }else if (source=="review"){
                            AjaxReloadContent("ajax.php?action=reload_revize_document_list&id="+revize_id+"&source="+source+"&remove=1","renew_content_document_list"); 
                        }else{
                            parent.AjaxReloadContent("ajax.php?action=reload_revize_document_list&id="+revize_id+"&source="+source+"&remove=1","revize_content_document_list"); 
                            parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&source=revize&id="+revize_id,"revize_content_note");  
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

function revizeReturnEmailToEDA(id){
    
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Vrátit zpátky",
        content: "Skutečne chcete email vrátit zpátky ke zpracování EDA ?",
        actions: [
            {
                caption: "Vrátit",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=revize_return_email&id="+id;
                    var response = submitData(data);
                    if (response){
                           parent.reloadTable();
                    }
                }
            },
            {
                caption: "Zrušit akci",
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



function revizeRenewFormSubmit(formId){
        $("input, select").each(function(){
            $(this).removeAttr("disabled");
        });
        var id = $("#form_item_id").val();
        var response = submitFormJSON(formId);
        var notify = parent.Metro.notify;
        if (response.result == true){
            notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:1500});
            notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
            notify.reset();
            // aktualizujeme jak nahled, tak i tabulku
                parent.reloadTable();
                
                if ($("#form_action").val()=="revize_renew_supplier"){
                     if ($("#form_source").val()=="revizeDetail"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_renew&id="+id,"revize_renew_box");  
                    } 
                }else if ($("#form_action").val()=="revize_renew_order"){
                    parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_order&id="+id,"revize_content_renew_order");  
                    parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_realize&id="+id,"revize_content_renew_realize");  
                }else if ($("#form_action").val()=="revize_order_email"){
                    if ($("#form_source").val()=="revizeDetail"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_renew&id="+id,"revize_renew_box");  
                        parent.Fancybox.close(false);
                        return false;
                    }
                }else if ($("#form_action").val()=="revize_email_single"){
                    if ($("#form_source").val()=="revizeDetail"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_renew&id="+id,"revize_renew_box");  
                        parent.Fancybox.close(false);
                        return false;
                    }
                    
                }else if ($("#form_action").val()=="revize_note"){
                    console.log($("#form_source").val());
                    if ($("#form_source").val()=="revize"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&source=revize&id="+id,"revize_content_note");     
                    }else if ($("#form_source").val()=="renew"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_renew&id="+id,"revize_renew_box");  
                    }else if ($("#form_source").val()=="list"){
                        parent.reloadTable();
                        parent.Fancybox.close(true);
                        return false;
                    }
                    parent.reloadTable();
                    parent.Fancybox.close(false);
                    return false;
                }else if ($("#form_action").val()=="revize_renew_realize"){
                    if ($("#form_source").val()=="revizeDetail"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_renew&id="+id,"revize_renew_box");  
                        parent.Fancybox.close(false);
                        return false;
                    } 
                }else if ($("#form_action").val()=="revize_renew_start"){
                    if ($("#form_source").val()=="revizeDetail"){
                        parent.Fancybox.close(true);
                        parent.revizePreview(id);
                    } 
                    return false;
                }else if ($("#form_action").val()=="revize_new_entry"){
                    parent.reloadTable();
                    parent.Fancybox.close(true);
                    return false;
                }else if ($("#form_action").val() == "revize_cancel_renew_process"){
                     parent.AjaxReloadContent("ajax.php?action=reload_revize_renew&id="+$("#form_parent_id").val(),"revize_renew_box");  
                     parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&source=revize&id="+$("#form_parent_id").val(),"revize_content_note");  
                     return false; // do not close Fancy
                }else if ($("#form_action").val() == "revize_zavada_add"){
                      console.log($("#form_source").val());
                    if ($("#form_source").val()=="renew"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_zavada_list&id="+id+"&source="+$("#form_source").val()+"&remove=1","revize_content_renew_zavada_list"); 
                    }else if ($("#form_source").val()=="review"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_zavada_list&id="+id+"&source="+$("#form_source").val()+"&remove=1","revize_content_review_zavada_list"); 
                    }else{
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&id="+id+"&source="+$("#form_source").val(),"revize_content_note");  
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_zavada_list&id="+id+"&source="+$("#form_source").val()+"&remove=1","revize_content_zavada_list"); 
                    }
                    parent.reloadTable();
                    parent.Fancybox.close(false);
                    return false;
                }else if ($("#form_action").val() == "revize_failure_edit"){
                    if ($("#form_source").val()=="revize"){
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&id="+$("#form_revize_id").val()+"&source="+$("#form_source").val(),"revize_content_note");  
                        parent.AjaxReloadContent("ajax.php?action=reload_revize_zavada_list&id="+$("#form_revize_id").val()+"&source="+$("#form_source").val()+"&remove=1","revize_content_zavada_list"); 
                    }
                    if (response == true){
                        parent.reloadTable();
                        parent.Fancybox.close(false);
                    }
                }else if ($("#form_action").val() == "revize_stop_processing"){
                    
                }

                  

               // parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_renew_state&id="+id,"revize_content_renew_state"); 
               // parent.AjaxReloadContent("ajax.php?action=reload_revize_detail_note&id="+id,"revize_content_renew_note");  
                parent.Fancybox.close(false);
                 
            
        }else{
            notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:5000});
            notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
            notify.reset();
        }
    return false;
}

function reloadRevizeDocument(file,color,txt){
    $("#attachmentPreview").html("<embed id='attPreview' src='getfile.php?action=revize_get_document&id="+ file +"'  width='100%' height='100%'/>");
    $("#attachmentName").removeClass("fg-cyan").removeClass("fg-emerald").addClass("fg-"+color);
    $("attachmentName").html(txt);

}
function revizeRenewConfirm(formId){
    var response = getFormData(formId);
    console.log(response);
}

function revizeCreateNewEntry(formId){
    if ($("#subject_id").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte objekt</h6>'});
        return false; 
    }
    if ($("#supplier_id").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte dodavatele</h6>'});
        return false; 
    }
    if ($("#template_id").val()=="" || $("#template_id").val()==null){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte šablonu</h6>'});
        return false; 
    }
    if ($("#valid_till").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte datum platnosti Do</h6>'});
        return false; 
    }

    if ($("#valid_from").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte datum platnosti Od</h6>'});
        return false; 
    }

    if ($("#supplier_contact_id").val()=="" || $("#supplier_contact_id").val()==null ){
        if ($("#supplier_contact_name").val()==""){
            Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte kontaktní osobu, nebo zadejte novou</h6>'});
            return false;
        }
    }
    
    revizeRenewFormSubmit(formId);
    return false;
}

function revizeConfirmIgnoreEmail(formId){
    ignoreConfimration = $("#ignoreEmailConfirmation").is(":checked");
    if (ignoreConfimration == false){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '600px',title: 'Chyba ',content: '<h6>Potvrďte, že email lze ignorovat.</h6>'});
        return false;  
    }else{
        revizeRenewFormSubmit(formId);
    }
    return false;
}


function revizeRenewSubmit(formId){
    if ($("#form_validFrom").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zadejte datum vystavení protokolu / zprávy</h6>'});
        return false; 
    }

    failureCount = $("#revize_content_review_zavada_list").find("tr").length;
    failureConfimration = $("#noFailureConfirmation").is(":checked");

    if (failureCount == 0){
        if (failureConfimration == false){
            Metro.dialog.create({clsTitle: "bg-red fg-white",width: '600px',title: 'Chyba ',content: '<h6>Vyplňte seznam závad,<br/><br/> nebo potvrďte, že protokol neobsahuje závady</h6>'});
            return false;  
        }
    }

        failureText = failureCount == 0 ? "POTVRZENO, bez závad" : failureCount + ' '+ revizeGetUserFriendlyInterval(failureCount,"Z");
        failureColor = failureCount == 0 ? "fg-green" : "fg-red";
        Metro.dialog.create({
            clsTitle: "bg-red fg-white",
            width: '500px',
            title: 'Potvrzení',
            content: '<div class="row"><div class="cell"><h4>Potvrzuji správnost údajů:</h4></div></div><div class="row"><div class="cell-6">Platnost Od:</div><div class="cell-6">'+$("#form_validFrom").val()+'</div></div><div class="row"><div class="cell-6">Datum další obnovy:</div><div class="cell-6">'+$("#validTillText").text()+'</div></div><div class="row"><div class="cell-6 text-right:">Počet závad</div><div class="cell-6 text-bold '+ failureColor +'">'+ failureText +'</div></div>',
            actions: [
                {
                    caption: 'Obnovit',
                    cls: "js-dialog-close bg-green fg-white text-bold",
                    onclick: function(){
                        var response = submitData(getFormData(formId));
                        console.log("Submit data response:"+response);
                        if (response){
                            parent.reloadTable();
                            parent.Fancybox.close(true);
                            parent.revizePreview($("#form_item_id").val());
                        }

                    }
                },
                {
                    caption: 'Zpátky',
                    cls: "ml-10 js-dialog-close bg-red fg-white",
                    onclick: function(){
                    }
                }
            ]
        });
   
}

function revizeDocumentUploadForm(){
    if ($("#document_upload_type").val()==""){
        $("#uploadAreaRow").hide();
    }else{
        $("#uploadArea").attr("data-doctype",$("#document_upload_type").val());
        $("#uploadAreaRow").show();
    }
}

function revizeCancelRenewalProcess(formId){
      Metro.dialog.create({
            clsTitle: "bg-red fg-white",
            width: '550px',
            title: 'Potvrzení',
            content: '<div class="row"><div class="cell"><h4>Skutečne chcete zrušit proces obnovy ?</h4></div></div><P>Odstraní se všechny záznamy včetně dokumentů. Akci nelze vráti zpět',
            actions: [
                {
                    caption: 'Zrušit proces obnovy',
                    cls: "js-dialog-close bg-red fg-white text-bold",
                    onclick: function(){
                        revizeRenewFormSubmit(formId);
                    }
                },
                {
                    caption: 'Ne, ponechat tak jak je',
                    cls: "ml-10 js-dialog-close bg-green fg-white",
                    onclick: function(){
                    }
                }
            ]
        });
}









