function processEmail(id){
    var data = "processeml.php?id="+id;
    Fancybox.show([
      {
          src: data,
          type: "iframe",
          preloader: "true",
          width: "100%",
          height: "100%",
          autoSize: "false",
          cache: false,
      }
      ]);
}

function HelpdeskSubmitNewTicket(formId){
    var finalResult = true;
    var result = true;
    $("#"+formId +".validate").each(function(){
        result = ValidateFormItem(this)
        finalResult = (totalResult == false) ? false : result;
    });
    if (finalResult == true){

        console.log("serialize start");
        console.log($("#"+formId).serialize());
        console.log("serialize end");
        HelpdeskSaveData(formId);

    }
    return false;
}

function HelpdeskTicketPreview(id){
    var data = "detail.php?id="+id;
    Fancybox.show([
      {
          src: data,
          type: "ajax",
          preloader: "true",
          width: "100%",
          height : "100%",
          autoSize: "false",
          cache: false,
      }
      ]);
}

function HelpdeskSaveData(formId){
    $("input, select").each(function(){
        $(this).removeAttr("disabled");
    });
    var id = $("#form_item_id").val();
    var response = submitFormJSON(formId);
    var notify = parent.Metro.notify;
    console.log(response);
    if (response.result == true){
        notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:1500});
        notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
        notify.reset();
        var action = $("#"+formId +" input[name='action']").val();
        var source = $("#"+formId +" input[name='source']").val();
        console.log(action);
        console.log(source);
        
        if (action=="helpdesk_email_save_ownership"){
            parent.reloadTable();
            AjaxReloadContent("ajax.php?action=reload_email_process_action&id="+id,"emailProcessRightSide");  
            
        }else if(action=="helpdesk_email_newticket"){
            parent.reloadTable();
            parent.Fancybox.close(false);    
        }else if(action=="helpdesk_newticket"){
            parent.reloadTable();
            parent.Fancybox.close(false);   
            
        }else if(action=="helpdesk_email_ignore"){
            parent.reloadTable();
            parent.Fancybox.close(false);

        }else if(action=="helpdesk_email_quickresponse_send"){
            parent.reloadTable();
            parent.Fancybox.close(true);

        }else if(action=="helpdesk_email_quickforward_send"){
            parent.reloadTable();
            parent.Fancybox.close(true);

        }else if(action=="helpdesk_ticket_state"){
            if (source=="table"){
                parent.reloadTable();
            }else if (source=="detail"){
                parent.AjaxReloadContent("ajax.php?action=ticket_detail&id="+id,"fancyformid");
            }
            parent.Fancybox.close(false);

        }else if(action=="helpdesk_ticket_close"){
            parent.reloadTable();
            if (source=="detail"){
               parent.Fancybox.close(false);
            }
            parent.Fancybox.close(false);

        }else if(action=="helpdesk_ticket_response"){
            parent.reloadTable();
                if (source=="detail"){
                    parent.AjaxReloadContent("ajax.php?action=ticket_detail&id="+id,"fancyformid");
                }
            parent.Fancybox.close(false);

        }else if (action=="helpdesk_ticket_priority"){
            if (source=="table"){
                parent.reloadTable();
            }else if (source=="detail"){
                parent.reloadTable();
                parent.AjaxReloadContent("ajax.php?action=ticket_detail&id="+id,"fancyformid");
            }
            parent.Fancybox.close(false);

        }else if (action =="helpdesk_ticket_category"){
             if (source=="table"){
                parent.reloadTable();
            }else if (source=="detail"){
                parent.reloadTable();
                parent.AjaxReloadContent("ajax.php?action=ticket_detail&id="+id,"fancyformid");
            }
            parent.Fancybox.close(false);
        }else if(action=="admin_edit_category"){
            parent.reloadTable();
            parent.Fancybox.close(false);
        }else if(action=="admin_add_category"){
            parent.reloadTable();
            parent.Fancybox.close(false);
        }else if(action=="admin_delete_category"){
            parent.reloadTable();
            parent.Fancybox.close(false);
        }
        
    }else{
        notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:5000});
        notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
        notify.reset();
    }
    return false;
}

function HelpdeskConfirmAction(formId){
    var conent = "";
    var actionYes = "";
    var actionNo = "";
    var cTitle = "bg-red fg-white";
    var width = "550px";
    var title = "Potvrzení";
    var buttonConfirmTxt = "Potvrzuji";
    var btttonCancelTxt  = "Ponechat";
    var buttonConfirmCls = "js-dialog-close bg-red fg-white text-bold";
    var confirmAction = "alert('No Action defined')";
    var buttonCancelCls = "ml-10 js-dialog-close bg-green fg-white";
    var cancelAction = "null";

    if (formId = "helpdesk_email_ignore"){
        content = '<div class="row"><div class="cell"><h4>Skutečne chcete email Ignorovat ?</h4></div></div><p>Akci nelze vráti zpět</p>'
        buttonConfirmTxt = "Odstranit email";
        btttonCancelTxt = "Ponechat email";
        confirmAction = "HelpdeskSaveData(formId)";
    }

      Metro.dialog.create({
            clsTitle: cTitle,
            width: width,
            title: title,
            content: content,
            actions: [
                {
                    caption: buttonConfirmTxt,
                    cls: buttonConfirmCls,
                    onclick: function(){
                        eval(confirmAction);
                    }
                },
                {
                    caption: btttonCancelTxt,
                    cls: buttonCancelCls,
                    onclick: function(){
                        eval(cancelAction);
                    }
                }
            ]
        });

}

function EmailSaveOwnership(formId){
    var id = $("#form_item_id").val();
    if ($("#form_ownership_person_id").val()==""){
        Metro.dialog.create({clsTitle: "bg-red fg-white",width: '400px',title: 'Chyba ',content: '<h6>Zvolte osobu/objekt</h6>'});
    }else{
        HelpdeskSaveData(formId);
    }
    return false; 
}
