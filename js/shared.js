function AjaxReloadContent(url,target){
    $.ajax({	
		type: "GET",
		url: url,
		success: function(datas) {
			$("#"+target).html(datas);
		}
	});
}

function AjaxLoadData(url,type){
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


function ValidateFormItem(item,groupCheck = 1){
    var validate    = $(item).attr("data-validate");
    var type        = $(item).attr("data-type");
    var optional    = $(item).attr("data-optional")=="true" ? true : false;
    var group       = ($(item).attr("data-group")=="" || $(item).attr("data-group")===undefined) ? "" : $(item).attr("data-group");
    var operand     = ($(item).attr("data-group-operand")=="" || $(item).attr("data-group-operand")===undefined) ? "" : $(item).attr("data-group-operand");
    var groupIds    = ($(item).attr("data-group-ids")=="" || $(item).attr("data-group-ids")===undefined) ? "" : $(item).attr("data-group-ids");
    var result      = true;
    
    // pokud je volitelne a ma hodnotu, kontroluj
    if ((group =="" && optional == true && $(item).val()!="") || optional == false){
        if (validate == "required"){
            result = ($(item).val()=="" || $(item).val()==null) ? false : true;
        }
        if (validate == "number"){
            result = ($(item).val().match(/[0-9]+$/)) ? true : false;
        }
        if (validate == "decimal"){
            var val = $(item).val().replace(/\s+/g,''); // remove spaces
            result = val.match(/^(-)?\d+\.\d{1,2}$/) ? true : false;
        }
        if (validate == "checkbox"){
            var val = $(item).is(':checked') ? 1 : 0;
            result = val == 1 ? true : false;
        }
    }
    // Pokud je definovna skupina, zjisti vysledek
    if (group !="" && groupCheck==1){
        // Vsechny IDcka musi splnovat kriteria
        if (operand == "AND"){
            $.each(groupIds.split(","),function(index,value){
                result =  (result == false) ? false : ValidateFormItem("#"+value,0)
            });
        }else{
            var res = false;
            result = false;
            $.each(groupIds.split(","),function(index,value){
                console.log ("Check Group item " +value);
                res = ValidateFormItem("#"+value,0);
                console.log("result: "+ res);
                result = res == true ? true : result;
            });
            console.log("Final state: "+ result);
        }
        
    }



    // Pokud je kontrolovany partner skupiny, vrat hned vysledek
    if (groupCheck==0){
        return result;
    }

    console.log ($(item).attr("id")+":"+$(item).val()+":"+validate+":"+group+":"+result)+":"+val;
    UpdateFormItem(item,type,result,group);
    return result;
}

function UpdateFormItem(item,type,result,group){
    var id              = group == "" ? $(item).attr("id") : group;
    var bdColor         = (result==true) ? "bd-green" : "bd-red";
    var fgColor         = (result==true) ? "fg-green" : "fg-red";
    var invertBdColor   = (bdColor == "bd-green") ? "bd-red" : "bd-green";
    var invertFgColor   = (fgColor == "fg-green") ? "fg-red" : "fg-green";
    var dataFunc        = $(item).attr("data-function");
    
    if (type=="select2"){
        if (dataFunc !="" && dataFunc != undefined){
            var func = dataFunc+"('"+ bdColor +"');"
            eval(func);
        }else{
            $('*[aria-labelledby="select2-'+ id +'-container"]').removeClass(invertBdColor);
            $('*[aria-labelledby="select2-'+ id +'-container"]').addClass(bdColor);
        }
    }else{
        $(item).removeClass(invertBdColor);
        $(item).addClass(bdColor);
    }
    
   // Label & Icon
    var icon = "#"+id+"Icon";
      if (result == true){
        $(icon).hide();
    }else{
        $(icon).show();
    }
    var label = "#"+id+"Label";
    $(label).removeClass(invertFgColor);
    $(label).addClass(fgColor);
}


function reloadTable(){
    setTimeout(function(){
        var table = $("#datatable").DataTable();
            table.ajax.reload(null,false)
        },100);
}


function submitFormJSON(formId){
	var formElements = "#"+ formId +" input, #"+ formId +" select";
	var form = "#"+ formId;
    var result = "";
	$(formElements).each(function(){
		$(this).removeAttr("disabled");
	});
	$.ajax({	
		type: "POST",
		url: "savedata.php",
		data: $(form).serialize(),
        dataType: 'JSON',
        async:false, // Async call turned off
        success: function(response) {
			result = response;
		}
	});
	return result;
}

// prirav data na odeslani
function getFormData(formId){
    var formElements = "#"+ formId +" input, #"+ formId +" select";
	var form = "#"+ formId;
	$(formElements).each(function(){
		$(this).removeAttr("disabled");
	});
    return $(form).serialize();
}

//odesli data
function submitData(data,isFancy = false){
    console.log("Processing savedata: "+ data);
    console.log("isFancy: "+ isFancy);
    var flag = false;
    $.ajax({	
        type: "POST",
        url: "savedata.php",
        data: data,
        dataType: 'JSON',
        async:false, // Async call turned off
        success: function(response) {
            console.log("Full response:"+response);
            flag = response.result;
            if (response.result == true){
                flag = true;
                var notify = parent.Metro.notify;
                notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:1500});
                notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
                notify.reset();

                
                if (isFancy == true){
                    console.log("closing fancy");
                    Fancybox.close(false);
                }
               
            }else{
                var notify = parent.Metro.notify;
                notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:5000});
                notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
                notify.reset();
            }
        }
        
    });
    console.log("Processing done, response result: "+flag);
    return flag;
}
function userSettingsToggleGlobal(formId){
    var response = submitData(getFormData(formId),true);
    if (response){
        location.reload(true);
    }
}

function docSmlouvaUpdate(formId){
    var response = submitData(getFormData(formId),true);
    if (response){
        parent.Fancybox.close(false);
        parent.reloadTable();
    }
}
function docSmlouvaAttUpdate(formId){
    var response = submitData(getFormData(formId),true);
    if (response){
        parent.Fancybox.close(true);
        parent.Fancybox.show([{src: `ajax.php?action=document_preview&type=S&id=`+ $("#form_parent_id").val(),type: `ajax`, preloader: `true`,autoSize: `true`,cache: false}]);
    }
}


function quickActionUpdateData(formId){
    var response = submitData(getFormData(formId),true);
    if (response){
        reloadTable();
    }
}


function quickActionRemoveData(formId){
    var response = submitData(getFormData(formId),true);
    if (response){
        reloadTable();
    }
}

function documentLoadPreview(node){
    var id = $(node).data("attachmentid");
    var isRemoved = $(node).data("isremoved");
    // Kliknuti na ikonku odstraneni - nenahrajeme dokument
    if (isRemoved == 1 ){
        return false;
    }
    $("#attachmentPreview").html("<embed id='attPreview' src='getfile.php?action=document&id="+ id +"'  width='100%' height='100%'/>");
}


function documentRemove(formId){
    var id          = $("#form_remove_id").val()
    var displayName = $("#form_remove_name").val()
    var type        = $("#form_remove_type").val()
    var types = {
        "dokument":"Dokument",
        "smlouva" :"Smlouvu",
        "zapis"   : "Zápis",
        "report"  : "Report"
    };
    
    //console.log($(node).data("id"));
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Skutečně chcete odstranit "+ types[type]+"? <br/> Akci nelze vrátit zpět !",
        content: "<div><strong>Název: </strong> "+ displayName +"</div>",
        actions: [
            {
                caption: "Odstranit",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=document_remove&type="+ type +"&id="+id;
                    var response = submitData(data);
                    if (response == true){
                        reloadTable();
                    }
                }
            },
            {
                caption: "Ponechat",
                cls: "js-dialog-close success",
                onclick: function(){
                    $(".action-button").each(function(){
                                
                    });
                }
            }
        ]
    });
}



function documentRemoveAttachment(attachment_id){
    var node        = "#attachment_item_"+attachment_id;
    var id          = $(node).data("parentid");
    var displayName = $(node).data("name");
    var type        = $(node).data("type");
    
    //console.log($(node).data("id"));
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        title: "Skutečně chcete odstranit Přílohu? <br/> Akci nelze vrátit zpět !",
        content: "<div><strong>Název dokumentu: </strong> "+ displayName +"</div>",
        actions: [
            {
                caption: "Odstranit",
                cls: "js-dialog-close alert",
                onclick: function(){
                    var data = "action=doc_remove_attachment&&id="+attachment_id;
                    var response = submitData(data);
                    if (response == true){
                        AjaxReloadContent("ajax.php?action=document_preview&type="+ type +"&id="+id+"&reload=1","fancyformid"); 
                    }
                }
            },
            {
                caption: "Ponechat",
                cls: "js-dialog-close success",
                onclick: function(){
                    $(".action-button").each(function(){
                                
                    });
                }
            }
        ]
    });
}