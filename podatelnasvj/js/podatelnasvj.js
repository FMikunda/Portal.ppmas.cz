// Upravi castku na xxx yyy.zz 
function formatCurrency(item){
    $(item).formatCurrency({
        symbol: '',
        digitGroupSymbol : ' ',
        positiveFormat: '%n',
        negativeFormat: '-%n',
      });
}


// Povoli jenom cisla
function formatNumberOnly(item){
    $(item).val($(item).val().replace(/[^0-9]/g, ''));
      if ($(item).val() == "") {
        $(item).val("");
      }
}

// Zmeni carku na tecku, povoli jenom cisla a tecku
function formatCastka(item){
    item.value = item.value.replace(/,/g, '.');
    item.value = item.value.replace(/[^-0-9.]/g, '');
     if (item.value == "") {
        item.value = ""
     }
}

function verifyDraft(id){
    window.open("verify.php?invoice_id="+ id,"_blank");
}

function showInvoice(id){
    window.open("invoice.php?invoice_id="+ id,"_blank");
}

function createSelect2Druh(color =""){
    $("#formDruh").select2({
        placeholder:"Zvolte Druh Faktury",
        allowClear:1,
        dropdownCssClass: 'select2-result-300',
        containerCssClass:color
    });
}

function createSelect2FiscalYear(color =""){
    $("#formFiscalYear").select2({
        placeholder:"Zvolte účetní rok",
        allowClear:1,
        minimumResultsForSearch: Infinity, 
        dropdownCssClass: 'select2-result-300',
        containerCssClass:color
    });
}

function createSelect2Subject(color ="aaa"){
    $("#formSubject").select2({
        placeholder:"Zvolte Objekt",
        allowClear:1,
        dropdownCssClass: 'select2-result-400',
        containerCssClass: color
    });
}
function createSelect2Typ(color =""){
    $("#formTyp").select2({
        placeholder:"Zvolte Typ Faktury",
        allowClear:1,
        dropdownCssClass: 'select2-result-300',
        containerCssClass:color,
        val:""
    });
}  
function createSelect2Vendor(color =""){
    $("#formVendor").select2({
        placeholder:"Zvolte Dodavatele",
        allowClear:1,
        dropdownCssClass: 'select2-result-400',
        containerCssClass:color
    });
}



function PodatelnaSvjSubmitHead(){
    var totalResult = true;
    var result = true;
    $(".validate").each(function(){
        result = PodatelnaSvjValidateItem(this);
        totalResult = (totalResult == false) ? false : result;
    });
    if (totalResult == true){
        $("input, select").each(function(){
            $(this).removeAttr("disabled");
        });
        console.log("serialize start");
        console.log($("#invoiceHeaderForm").serialize());
        console.log("serialize end");
        submitForm("invoiceHeaderForm","dataToDisplay");
    }
    return false;
}

function PodatelnaSvjSubmitHeadEdit(type){
    var totalResult = true;
    var result = true;
    var id = $("#form_item_id").val();
    $(".validate").each(function(){
        result = PodatelnaSvjValidateItem(this);
        totalResult = (totalResult == false) ? false : result;
    });
    if (totalResult == true){
        $("input, select").each(function(){
            $(this).removeAttr("disabled");
        });
        var response = submitFormJSON("invoiceHeaderForm");
        var notify = parent.Metro.notify;
        if (response.result == true){
            notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
            notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
            notify.reset();
            // Vracime fakturu, aktualizujeme jak nahled, tak i tabulku
            if (type=="save&return"){
                parent.reloadTable();
                parent.Fancybox.close(true);
                parent.invoicePreview(id);
            }else{
                parent.AjaxReloadContent("ajax.php?action=reload_invoice_finance&id="+id,"invoice_content_finance");
                parent.AjaxReloadContent("ajax.php?action=reload_invoice_head&id="+id,"invoice_content_head");
                parent.Fancybox.close(false);
            }
        }else{
            notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
            notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
            notify.reset();
        }
    }
    return false;
}

function PodatelnaSvjSubmitFinanceEdit(type){
    var totalResult = true;
    var result = true;
    var id = $("#form_item_id").val();
    
    console.log("serialize start");
    console.log($("#invoiceFinanceForm").serialize());
    console.log("serialize end");

    var response = submitFormJSON("invoiceFinanceForm");
    var notify = parent.Metro.notify;
    if (response != undefined){
        if (response.result == true){
            notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:1500});
            notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
            notify.reset();
            // Vracime fakturu, aktualizujeme jak nahled, tak i tabulku
            if (type=="save&return"){
                parent.reloadTable();
                parent.Fancybox.close(true);
                parent.invoicePreview(id);
            }else{
                parent.AjaxReloadContent("ajax.php?action=reload_invoice_finance&id="+id,"invoice_content_finance");
                parent.AjaxReloadContent("ajax.php?action=reload_invoice_head&id="+id,"invoice_content_head");
                parent.Fancybox.close(false);
            }
        }else{
            notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
            notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
            notify.reset();
        }
    }else{
        notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
        notify.create("Chybný požadavek","<h5>Chyba ! </h5>",{cls:'alert'});
        notify.reset();
    }
    console.log(response);

    return false;
}

function invoiceApprovalCancel(id,faktura_id){
    var data = "action=podatelnasvj_cancelApprovalProcess&id="+ id;
    showMetroDialog("bg-darkViolet fg-white","500","Potvrzení volby - Vrátit fakturu správci","<div>Faktura: "+ faktura_id +"</div>","Ano, vrátit","alert","Ne, Ponechat","success",data,id);
}



function invoiceApprovalReset(id,faktura_id){
    var data = "action=podatelnasvj_resetApprovalProcess&id="+ id;
    showMetroDialog("bg-darkCyan fg-white","500","Potvrzení volby - Reset schvalovacího procesu","<div>Faktura: "+ faktura_id +"</div>","Ano, resetovat","alert","Ne, Ponechat","success",data,id);
}



function invoiceConfirmStorn(id,faktura_id){
    Metro.dialog.create({
        clsTitle:  "bg-darkCrimson fg-white",
        width: 500,
        title: "Potvrzení volby - Potvrzení storna",
        content: "<div>Faktura: "+ faktura_id +"</div>",
        actions: [
            {
                caption: "Ano, stornovat",
                cls: "js-dialog-close alert ",
                onclick: function(){
                    processRequest("action=podatelnasvj_stornoConfirm&id="+ id);
                }
            },
            {
                caption: "NE, vrátit správci",
                cls: "ml-10 js-dialog-close warning",
                onclick: function(){
                    processRequest("action=podatelnasvj_returnToSpravce&id="+ id);
                    if (id!=""){
                        $("#actionButton"+ id).toggleClass('active');
                    }
                }
            }
        ]
    });

}




function PodatelnaSvjSubmitFinance(){
    var totalResult = true;
    var result = true;
    $(".validate").each(function(){
        result = PodatelnaSvjValidateItem(this);
        totalResult = (totalResult == false) ? false : result;
    });
    if (totalResult == true){
        submitForm("invoiceFinance","dataToDisplay");
    }
}

function PodatelnaSvjDraftSubmitFinal(){
    submitForm("invoiceDraftFinal","dataToDisplay");
}

function PodatelnaSvjSubmitAttachment(){
    submitForm("invoiceAttachments","dataToDisplay");
}

function PodatelnaSvjFinishProcess(){
    opener.reloadTable();
    window.close();
}

function PodatelnaSvjReturnRequest(id,type){
    var field = "#reasonText_"+type;
    reason = $(field).val();
    if (reason.length > 5){
        $(".reasonErrorText").hide();
        data = "action=podatelnasvj_returnRequest&type="+ type +"&reason="+ reason +"&id="+id;
        console.log(data);
        processRequest(data,true);
    }else{
        $(".reasonErrorText").show();
    }
}

function PodatelnaSvjAddNote(id){
    var note = $("#invoice_note").val();
    var showVybor = $("#showVyborFlag").is(':checked') ? 1 : 0;;
    if (note.length > 5){
        $(".reasonErrorText").hide();
        data = "action=podatelnasvj_invoiceAddNote&note="+ note +"&showVybor="+ showVybor +"&id="+id;
        console.log(data);
        var response = processRequest(data,true);
        if(response == true){
            AjaxReloadContent("ajax.php?action=reload_invoice_notes&id="+id,"invoice_content_notes");
        }
    }else{
        $(".reasonErrorText").show();
    } 
}


function PodatelnaSvjValidateItem(item,groupCheck = 1){
    var validate    = $(item).attr("data-validate");
    var type        = $(item).attr("data-type");
    var optional    = $(item).attr("data-optional")=="true" ? true : false;
    var group       = ($(item).attr("data-group")=="" || $(item).attr("data-group")===undefined) ? "" : $(item).attr("data-group");
    var groupIds    = ($(item).attr("data-groupCheckId")=="" || $(item).attr("data-groupCheckId")===undefined) ? "" : $(item).attr("data-groupCheckId");
    var result      = true;
    
    // pokud je volitelne a ma hodnotu, kontroluj
    if ((optional == true && $(item).val()!="") || optional == false){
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
        $.each(groupIds.split(","),function(index,value){
           result =  (result == false) ? false : PodatelnaSvjValidateItem("#"+value,0)
        });
    }
    // Pokud je kontrolovany partner skupiny, vrat hned vysledek
    if (groupCheck==0){
        return result;
    }

    console.log ($(item).attr("id")+":"+$(item).val()+":"+validate+":"+group+":"+result)+":"+val;
    PodatelnaSvjUpdateItem(item,type,result,group);
    return result;
    
}


function PodatelnaSvjUpdateItem(item,type,result,group){
    var id              = group == "" ? $(item).attr("id") : group;
    var bdColor         = (result==true) ? "bd-green" : "bd-red";
    var fgColor         = (result==true) ? "fg-green" : "fg-red";
    var invertBdColor   = (bdColor == "bd-green") ? "bd-red" : "bd-green";
    var invertFgColor   = (fgColor == "fg-green") ? "fg-red" : "fg-green";
    var dataFunc        = $(item).attr("data-function");
    
    if (type=="select2"){
        if (dataFunc !=""){
            var func = dataFunc+"('"+ bdColor +"');"
            eval(func);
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
        },1000);
}

function submitfancyform(){
	$("#form_fancyform input, #form_fancyform select").each(function(){
		$(this).removeAttr("disabled");
	});

		var arr = $("#form_fancyform").serialize(); 
	    console.log(arr);
		var btnakce = $("#form_btnakce").val();
		if (btnakce=="remove"){
			if(!confirm("Skutečně chcete záznam odstranit ?  Akci nelze vrátit zpět !")){
				return false;
			}
		}
		if (btnakce=="disable"){
			if(!confirm("Skutečně chcete záznam zneaktivnit ? Akci nelze vrátit zpět !")){
				return false;
			}
		}
		$.ajax({	
			type: "POST",
			url: "savedata.php",
			data: arr,
			success: function(datas) {
				$("#fancyformid").html(datas);
			}
		});
		return false;
	}

function submitForm(formId,returnId){
	var formElements = "#"+ formId +" input, #"+ formId +" select";
	var form = "#"+ formId;
	$(formElements).each(function(){
		$(this).removeAttr("disabled");
	});
	$.ajax({	
		type: "POST",
		url: "savedata.php",
		data: $(form).serialize(),
		success: function(datas) {
			$("#"+returnId).html(datas);
		}
	});
	return false;
}

function submitFormJSON(formId){
	var formElements = "#"+ formId +" input, #"+ formId +" select";
	var form = "#"+ formId;
    var result = "aaa";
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

function AjaxReloadContent(url,target){
    $.ajax({	
		type: "GET",
		url: url,
		success: function(datas) {
			$("#"+target).html(datas);
		}
	});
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

function AjaxPOSTLoad(url,formData,returnType){
		var result = "";
		$.ajax({
		url     :url,
		type    :'POST',
        data    : formData,
		dataType: returnType,
		async:false,
		success : function(data){
			result =  data;
		}
	});
	return result;
}

function genHash()
{
    var text = "";
    var possible = "ABCDEFGHJKLMNPRSTUVWXabcdefghijkmnopqrstuvwx23456789";

    for( var i=0; i < 10; i++ )
        text += possible.charAt(Math.floor(Math.random() * possible.length));

    return text;
}

function previewAttachment(id){
    var data = "ajax.php?action=podatelnasvj_attPreview&id="+id;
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
function previewEmail(id){
    var data = "ajax.php?action=podatelnasvj_emailPreview&id="+id;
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

function reloadPDF(file,color,txt){
    $("#attachmentPreview").html("<embed id='attPreview' src='getfile.php?action=podatelnasvj_getEmailAttachment&id="+ file +"'  width='100%' height='100%'/>");
    $("#attachmentName").removeClass("fg-cyan").removeClass("fg-emerald").addClass("fg-"+color);
    $("#attachmentName").html(txt);

}

function removeInvoiceAttachment(id,item){
    var remove      = $(item).attr('data-remove');
    var skipPrimary     = $(item).attr('data-skipPrimary');
    var invoiceId      = $(item).attr('data-invoiceId');
    var manualOnly          =  $(item).attr('data-manualOnly');
    var skipConfirmation    = $(item).attr('data-skipConfirmation');
    Metro.dialog.create({
        clsTitle: "bg-red fg-white",
        width: '800px',
        title: 'Potvrzení akce',
        content: '<h6>Skutečne chcete odstranit přílohu faktury ? </h6>',
        actions: [
            {
                caption: 'Ano, odstranit',
                cls: "js-dialog-close bg-red fg-white",
                onclick: function(){
                    var data = "action=podatelnasvj_removeInvoiceAttachment&id="+id
                    $.ajax({	
                        type: "POST",
                        url: "savedata.php",
                        data: data,
                        dataType: 'JSON',
                        success: function(response) {
                            if (response.result == true){
                                var notify = Metro.notify;
                                notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:1500});
                                notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
                                notify.reset();
                               
                                var url = "ajax.php?action=invoice_documents&id="+invoiceId+"&remove="+remove+"&skipPrimary="+skipPrimary+"&manualOnly="+manualOnly+"&skipConfirmation="+skipConfirmation;
                                AjaxReloadContent(url,'invoiceDocuments');
                            }else{
                                var notify = Metro.notify;
                                notify.setup({width: 300,duration: 1500,animation: 'easeOutBounce',distance:80,timeout:5000});
                                notify.create(response.message,"<h5>Chyba ! </h5>",{cls:'alert'});
                                notify.reset();
                            }
                        }
                    });
                }
            },
            {
                caption: 'Ne, ponechat',
                cls: "ml-10 js-dialog-close bg-green fg-white",
            }
        ]
    });
}

function convertDatetoCz(dateString){
    // Datum jiz je v spravnem tvaru
    if (dateString.charAt(4) == "."){
        let d = dateString.split("-");
        return d[2] + '.' + d[1] + '.' + d[0];    
    }else{
        return dateString;
    }
    
}

function invoicePreview(id){
    var data = "invoice.php?invoice_id="+id;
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

function processRequest(data,isFancy = false){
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
            flag = response.result;
            if (response.result == true){
                flag = true;
                var notify = Metro.notify;
                notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:1500});
                notify.create(response.message,"<h5>Hotovo ! </h5>",{cls:'success'});
                notify.reset();
                if (isFancy == true){
                    console.log("closing fancy");
                    Fancybox.close(false);
                }
               
            }else{
                var notify = Metro.notify;
                notify.setup({width: 300,duration: 1000,animation: 'easeOutBounce',distance:80,timeout:5000});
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


function showMetroDialog(clsTitle,width,title,content,YesCaption,YesCls,NoCaption,NoCls,ajaxData,id=""){
    Metro.dialog.create({
            clsTitle: clsTitle,
            width: width,
            title: title,
            content: content,
            actions: [
                {
                    caption: YesCaption,
                    cls: "js-dialog-close "+ YesCls,
                    onclick: function(){
                        processRequest(ajaxData);
                    }
                },
                {
                    caption: NoCaption,
                    cls: "ml-10 js-dialog-close "+ NoCls,
                    onclick: function(){
                        if (id!=""){
                            $("#actionButton"+ id).toggleClass('active');
                        }
                    }
                }
            ]
        });
}

function showBankAccounts(){
    var content = $("#bankAccountList").html();
    var bankAccountWindow = Metro.window.create({
        title:"Seznam bankovních účtů",
        content:"",
        btnMax:"false",
        btnMin:"false",
        top:300,
        left:1000,
        height:300,
        width:600,
        draggable:true,
        content:content
    });
}

function loadSupplierBankAccounts(id){
    $("#datatableAccountList").DataTable().clear();
    $("#datatableAccountList").DataTable().destroy();
    if (id!=""){
        var zalohyTable = $("#datatableAccountList");
        zalohyTable.DataTable ({
            ajax: 'json/json.php?action=supplier_getBankAccountList&id='+id,
            'bFilter':false,
            'bInfo':false,
            'bPaginate':false,
            "columns" : [
                { "data" : "prefix" },
                { "data" : "account" },
                { "data" : "bankCode" },
                {
                    data:null,
                    render:  function(data,type,row,meta){
                        return `<a href="#" class='fg-emerald' onClick="setBankAccount('`+row.prefix+`','`+row.account+`','`+row.bankCode+`'); $('.btn-close').trigger('click');"><span class='mif-checkmark'></span> Použít</a>`;
                    }    
                }
            ],
            rowCallback: function(row, data) {
                $(row).attr('title', 'Kliknutím odstraníte řádek');
            }
        });
        $("#reloadZalohyTableLink").hide();
    }
}

function setBankAccount(prefix,account,bankCode){
    $("#formBankAccountPrefix").val(prefix);
    $("#formBankAccountNumber").val(account);
    $("#formBankAccountCode").val(bankCode);
}

function ApproveInvoice(decision){
    $("#form_decision").val(decision);
    //PodatelnaSvjDraftSubmitFinal();
    var response = AjaxPOSTLoad("savedata.php",$("#invoiceDraftFinal").serialize(),"json");
    if (response.result == true){
        var infobox = Metro.infobox.create("<h3><span class='mif-done'></span> Faktura byla zpracována</h3><div class='text-center'><button class='button  light large' onclick='Metro.infobox.close($(\".info-box\"))'>Zavřít</button></div>", "success",
                {
                    closeButton:true, 
                    onOpen: function(){
                    },
                    onClose: function(){
                        console.log("closing infobox");
                        opener.reloadTable();
                        window.close();
                    }
                });
    }
    console.log(response);
    return false;
}

