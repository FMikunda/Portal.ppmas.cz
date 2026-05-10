<?php
session_start();

include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");

if (!securityCheckRoleAccess(Array("spravce","ucetni","podatelna"))){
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
            }
        </style>
   </head>
<body>
  <?php require_once("navigation.php"); ?>
  

<div class="container-flex p-20">

<div class="row">
    <div class="cell">
        <h1 class="fg-darkPink"><span class="mif-search fg-darkPink"></span> Vyhledávání Faktur<small class="text-light fg-pink"></small></h1>
        <hr class="bg-pink"/>
    </div>
</div>

<div class="row">
    <div class="cell  p5">


    <table id="datatable" class="table row-hover compact cell-border  sortable-column" style="width:100%">
    <thead>
            <tr>
                <th>id</th>    
                <th>subject_id</th>    
                <th width="40">Stav</th>
                <th width="110">ID Faktury</th>    
                <th>Objekt</th>    
                <th>DodavatelIC</th>
                <th>Dodavatel</th>
                <th class="text-center">VS</th>
                <th>DruhFaktury</th>
                <th  width="150" class="text-center">Částka</th>
                <th>fiscalYear</th>
                <th width="150" class="text-center">Vystaveno</th>
                <th width="150">Vystaveno-EN</th><!-- 12 -->
                <th width="150" class="text-center">Splatnost</th>
                <th width="150">Splatnost-EN</th><!-- 14 -->
                <th width="40">Akce</th>
            </tr>
        </thead>
    </table>
    </div>
</div>
<style>
    #datatable_filter{
        display:none !important;
    }
    </style>
<script>



console.log($(location).attr("href"));


$(document).ready(function(){
   

    var role        = `<?php echo $_SESSION["role"];?>`;
    var approverList= [<?php echo $_SESSION["permissions"]["invoice_approver"]?>];
    // Ziskej seznam stavu FA 
    var invoiceStates       = AjaxLoad('json/invoice.php?action=podatelnasvj_get_invoiceStates','JSON'); 
    var invoiceApprovers    = AjaxLoad('json/invoice.php?action=podatelnasvj_get_invoiceApprovers','JSON');
    var invoiceSubjects     = AjaxLoad('json/invoice.php?action=podatelnasvj_get_invoiceSubjects','JSON'); 
    var invoiceVendors      = AjaxLoad('json/invoice.php?action=podatelnasvj_get_invoiceVendors','JSON'); 


    console.log(role);
    console.log(approverList);

    console.log($("#generalSearchForm").serialize());
    
    new DataTable('#datatable', {
        ajax: 'json/invoice.php?action=podatelnasvj_doSearch&'+$("#generalSearchForm").serialize(),
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'Všechno']
        ],
        order:[[11,'desc']],
        dom: 'B<"mt-1 place-left"l>f<"filteroptions">t<"mt-1 place-left"i><"mt-1 place-right"p>',
        buttons: [ 
            { extend: 'excel', 'text':'<span class="fg-white"><span class="mif-file-excel fg-white"></span></span>',className: 'info button place-left mr-10',
                exportOptions: {
                    columns: ':visible',
                    modifier: {
                        page: 'all',
                        search: 'none'   
                    }
                }
            }
        ],
        initComplete : function(settings,json){
            $(".filteroptions").after("<div id='filterbar' class='m-2 bg-lighter place-right text-right' style='place:right'></div>");
            buildFilterbar();
        }, 
        createdRow: function (row, data, dataIndex) {
            var item = invoiceStates.data.find(x => x.id == data.state);
            $(row.cells[0]).addClass("fg-white").addClass("bg-" + item.stavColor);
        },
        drawCallback: function () {
            var api = this.api();
            // Zkopiruj radici sipky z hidden cols na visible (datumy)
            api.column(11).header().className = api.column(12).header().className
            api.column(13).header().className = api.column(14).header().className

            },
        columns: [
            {   data:'id',
                name: 'id',
                searchable:false,
                visible:false,
                sortable:false
            },{
                data:'subject_id',
                name: 'subject_id',
                searchable:true,
                visible:false,
                sortable:false
            },{
                data:'state',
                name: 'state',
                searchable:true,
                sortable:false,
                className: 'text-center',
                render:  function(data,type,row,meta){
                   var item = invoiceStates.data.find(x => x.id == row.state);
                   return '<h4 class="text-center m-0 p-0" title="'+ item.stavName +'"><span class="mif-'+ item.stavIcon +'"></span></h4>';
                }    
            },{
                data:null,
                name: 'faktura_id',
                visible:true,
                searchable:true,
                sortable:true,
                render:  function(data,type,row,meta){
                    var text = (row.faktura_id != null ) ? row.faktura_id : row.draftId;
                    return '<span class="text-center m-0 p-0">'+ text +'</span>';
                }    
            },{   
                data: null,
                name: 'subjectName',
                searchable:true,
                sortable:true,
                visible:true,
                render:  function(data,type,row,meta){
                    var subject = invoiceSubjects.data.find(x => x.subject_id == row.subject_id);
                    var approver = invoiceApprovers.data.find(x => x.id == row.approver);
                    if (approver == undefined){
                        return subject.address_street +`<br/><small class='fg-darkGrayBlue'><span class='mif-user'>undefined</span> </small>`;
                    }else{
                        return subject.address_street +`<br/><small class='fg-darkGrayBlue'><span class='mif-user'></span> `+ approver.displayName +`</small>`;
                    }
                }
            },{ 
                data:'vendorId',
                name: 'vendorId',
                searchable:true,
                visible:false,
                sortable:false
            },{
                data: null,
                name: 'vendorName',
                searchable:true,
                sortable:true,
                visible:true,
                render:  function(data,type,row,meta){
                    var vendor = invoiceVendors.data.find(x => x.supplier_id == row.vendorId) ? invoiceVendors.data.find(x => x.supplier_id == row.vendorId) :{name:"Neznámy dodavatel", ic:row.vendorId};
                    if (type == "display"){
                        return '<span>'+ vendor.name +'</span><br/><small class="fg-darkGrayBlue">IČ: '+ vendor.ic +'</small>';
                    }else if (type == "filter"){
                        return vendor.name;
                    }
                    return null;
                    
                }    
            },{   
                data: 'vs',
                name : 'vs',
                searchable:true,
                sortable:true,
                visible:true,
                className: 'text-right'
            },{   
                data: 'druh_id',
                name : 'druh_id',
                sortable:false,
                searchable:true,
                visible:false
            },{ 
                data:null,
                name :'ftotalAmount',
                searchable:true,
                className: 'text-right',
                render:  function(data,type,row,meta){
                    return type == "display" ? row.ftotalAmount : row.totalAmount;
                }    
            },{   
                data: 'fiscalYear',
                name : 'fiscalYear',
                sortable:false,
                searchable:true,
                visible:false,
               
            },{ 
                data : null,
                orderData: [12],
                name : 'invoiceDate',
                className: 'text-center',
                sortable:true,
                searchable:true,
                render:  function(data,type,row,meta){
                   // return type == "display" ? moment(row.invoiceDate).format('DD.MM.YYYY') : row.invoiceDate;
                   return  moment(row.invoiceDate).format('DD.MM.YYYY');
                }   
            },{ 
                data : 'invoiceDate',
                name : 'invoiceDate',
                sortable:true,
                visible:false,
            },{ 
                data : null,
                name : 'dueDate',
                orderData: [14],
                className: 'text-center',
                sortable:true,
                searchable:true,
                render:  function(data,type,row,meta){
                   // return type == "display" ? moment(row.dueDate).format('DD.MM.YYYY') : row.dueDate;
                   return moment(row.dueDate).format('DD.MM.YYYY') ;
                }   
            },{ 
                data : 'dueDate',
                name : 'dueDate',
                sortable:true,
                visible:false,
            },{ 
                data:null,
                sortable:false,
                searchable:false,
                render:  function(data,type,row,meta){
                  //  return '<button onClick="previewAttachment('+ row.attachment_id +')" class=" button primary cycle" title="Zobrazit Přílohu"><span class=" mif-attachment"></span></button> <button onClick="previewEmail('+ row.email_id +')" class=" m-1 button primary cycle" title="Zobrazit Email"><span class=" mif-mail"></span></button>';
                  var allowApprovalCancel       = ((role== 'admin' || (jQuery.inArray(row.subject_id,approverList)>-1)) && row.aclAprReset==1) ? `<li class="bg-violet"><a href="#" onclick="invoiceApprovalCancel(`+ row.id +`,'`+ row.faktura_id +`');$('.action-button').each(function(){$(this).removeClass('active');});" title="Vrátit fakturu správci"><span class="mif-user-minus"></span></a></li>`:``;
                  var allowApprovalRestart      = ((role== 'admin' || (jQuery.inArray(row.subject_id,approverList)>-1)) && row.aclAprReset==1) ? `<li class="bg-amber"><a href="#" onclick="invoiceApprovalReset(`+ row.id +`,'`+ row.faktura_id +`');$('.action-button').each(function(){$(this).removeClass('active');});" title="Restartovat schvalovací proces"><span class="mif-history"></span></a></li>`:``;
                  var returnedInvoiceDecide     = ((role== 'admin' || (jQuery.inArray(row.subject_id,approverList)>-1)) && (row.state==15 || row.state==35) ) ? `<li class="bg-amber"><a href="#" onclick="Fancybox.show([{src: 'ajax.php?action=invoice_doDecision&id=`+ row.id +`&source=processDraftList',type: 'ajax',preloader: 'true',cache: false,}]) ;$('.action-button').each(function(){$(this).removeClass('active');});" title="Zpracovat fakturu"><span class="mif-magic-wand"></span></a></li>`:``;
                  var stornoProcess             = ((role== 'admin' ||  role == 'podatelna') && row.state==36) ? `<li class="bg-crimson"><a href="#" onclick=" invoiceConfirmStorn('`+ row.id +`','`+ row.faktura_id +`');$('.action-button').each(function(){$(this).removeClass('active');});" title=""><span class="mif-cancel"></span></a></li>`:``;
                    return `<div class="multi-action m-0 p-0">
                                        <button class="action-button second rotate-minus bg-magenta fg-white" id="actionButton`+row.id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.id+`').removeClass('active');},10000);">
                                            <span class="icon"><span class="mif-flash-on"></span></span>
                                        </button>
                                        <ul class="actions drop-left">
                                            <li class="bg-darkCyan"><a href="#" onclick="previewAttachment(`+ row.attachment_id +`);$('.action-button').each(function(){$(this).removeClass('active');});" title="Náhled přílohy"><span class="mif-attachment"></span></a></li>
                                            <li class="bg-darkCyan"><a href="#" onclick="previewEmail(`+ row.email_id +`);$('.action-button').each(function(){$(this).removeClass('active');});" title="Náhled přílohy"><span class="mif-mail"></span></a></li>
                                            `+ allowApprovalCancel +`
                                            `+ allowApprovalRestart +`
                                            `+ returnedInvoiceDecide +`
                                            `+ stornoProcess +`
                                        </ul>
                                    </div>
                                `;
                }    
            }
        
        ]
    });

    
    //invoiceSearch();

    $('#datatable  tbody').on( 'click', 'td', function () {
        var table = $("#datatable").DataTable();
        var cellIndex = table.cell(this).index();
        //    console.log( cellIndex.columnVisible);
        // Email preview click
        if ( cellIndex.columnVisible<6){
            //showInvoice(table.row(this).data().id);
            invoicePreview(table.row(this).data().id);
        }
        
    });

});

function buildFilterbar(){
    var items = ["filterSubject","filterVendor","filterState","filterDruh","filterVariableSymbol","filterFinvoiceDateFrom","filterFinvoiceDateTill","filterFinvoiceDueDateFrom","filterFinvoiceDueDateTill","filterFiscalYear"];
    var types = ["select2","select2","select2","select2","text","text","text","text","text","select2"];
    var names = ["Objekt","Dodavatel","Stav","Druh","VS","Vystaveno Od","Vystaveno Do","Splatnost Od","Splatnost Do","Rok"];
    var columns = [1,5,3,8,7,11,12]
    $("#filterbar").html("");
    $.each(items,function(key,val){
        var value = $("#"+val).val();
        var name = $("#"+val).attr('name');
        console.log(val,name,value);
        
        if (value !=""){
            if (types[key]=="select2"){
                $("#filterbar").append(`<code class=' place-left ml-1 bg-lightPink fg-white'><strong>`+ names[key] +`</strong> = `+  $("#"+ items[key]).select2('data')[0]['text'] +`<a href='#' onClick='removeSearchItem("`+ items[key] +`")'><span class='ml-1 mif-cancel fg-red'></span><a/></code>`);
            }else{
                $("#filterbar").append(`<code class=' place-left ml-1 bg-lightPink fg-white'><strong>`+ names[key] +`</strong> = `+ value +`<a href='#' onClick='removeSearchItem("`+ items[key] +`")'><span class='ml-1 mif-cancel fg-red'></span><a/></code>`);
            }
            
        }
        
    }) 
}


function invoiceSearch(){
    var table = $("#datatable").DataTable();
    var items = ["filterSubject","filterVendor","filterState","filterDruh","filterVariableSymbol","filterFinvoiceDateFrom","filterFinvoiceDateTill","filterFinvoiceDueDateFrom","filterFinvoiceDueDateTill","filterFiscalYear"];
    var types = ["select2","select2","select2","select2","text","text","text","text","text","select2"];
    var names = ["Objekt","Dodavatel","Stav","Druh","VS","Vystaveno Od","Vystaveno Do","Splatnost Od","Splatnost Do","Rok"];
    var columns = [1,5,3,8,7,11,12]
    $("#filterbar").html("");
    $.each(items,function(key,val){
        var value = $("#"+val).val();
        var name = $("#"+val).attr('name');
        console.log(val,name,value);
        
        if (value !=""){
            if (types[key]=="select2"){
                $("#filterbar").append(`<code class=' place-left ml-1 bg-lightPink fg-white'><strong>`+ names[key] +`</strong> = `+  $("#"+ items[key]).select2('data')[0]['text'] +`<a href='#' onClick='removeSearchItem("`+ items[key] +`")'><span class='ml-1 mif-cancel fg-red'></span><a/></code>`);
            }else{
                $("#filterbar").append(`<code class=' place-left ml-1 bg-lightPink fg-white'><strong>`+ names[key] +`</strong> = `+ value +`<a href='#' onClick='removeSearchItem("`+ items[key] +`")'><span class='ml-1 mif-cancel fg-red'></span><a/></code>`);
            }
            
        }
        
    })
    console.log($("#filterSubject").select2('data')[0]['text']);

    table.search();
    table
        .column(1).search($("#filterSubject").val())
        .column(2).search($("#filterState").val())
        .column(5).search($("#filterVendor").val())
        .column(7).search($("#filterVariableSymbol").val())
        .column(8).search($("#filterDruh").val())
        .column(10).search($("#filterFiscalYear").val())
        .column(11).search($("#filterFinvoiceDate").val())
        .column(12).search($("#filterFinvoiceDueDate").val())
        .draw();

    Fancybox.close();

}
function removeSearchItem(item){
    var items = ["filterSubject","filterVendor","filterState","filterDruh","filterVariableSymbol","filterFinvoiceDateFrom","filterFinvoiceDateTill","filterFinvoiceDueDateFrom","filterFinvoiceDueDateTill","filterFiscalYear"];
    var types = ["select2","select2","select2","select2","text","text","text","text","text","select2"];
    $.each(items,function(key,val){
        var value = $("#"+val).val();
        if (val == item ){
            if (types[key] == "select2"){
                $("#"+item).val("").trigger('change');
            }else{
                $("#"+item).val("");
            }
        }
    });
    var url = window.location.href.split('?')[0];
    window.location.replace(url+"?"+$("#generalSearchForm").serialize())   ;

}


</script>






</body>
</html>