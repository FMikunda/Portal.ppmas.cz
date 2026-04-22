<?php
session_start();
include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");

?>



<!DOCTYPE html>
<html lang="en">
  <head>
  <?php require_once("header.php"); ?>
        <style>
            .table.row-hover tbody tr:hover,
            .table.row-hover .tbody tr:hover,
            .table.row-hover tbody .tr:hover,
            .table.row-hover .tbody .tr:hover {
                background-color: rgba(233, 143, 203, .1);
                cursor:pointer;
            }
        </style>
        
 </head>
  <body>
    <?php require_once("navigation.php"); ?>

<div class="container-flex p-20">

<div class="row">
    <div class="cell-8">
        <h1 class="fg-darkPink"><span class="mif-books fg-darkPink"></span> Kniha faktur<small class="text-light fg-pink"> Podatelna SVJ</small></h1>
        

    </div>
    <div class="cell-4">
        <h2 class="text-right"><a href="#" onclick="Fancybox.show([{src:'#filterform',type:'inline'}])"><span class="mif-search"></span></a></h2>
    </div>
    
</div>

<div class="row">
    <div class="cell ">
    <hr class="bg-lightPink"/>
    <table id="datatable" class="display table compact row-hover cell-border" style="width:100%">
        <thead>
            <tr>
                <th>id</th>    
                <th>subject_id</th>    
                <th>state</th>
                <th>ID Faktury</th>    
                <th>Objekt</th>    
                <th>DodavatelIC</th>
                <th>Dodavatel</th>
                <th>VS</th>
                <th>DruhFaktury</th>
                <th>Částka</th>
                <th>fiscalYear</th>
                <th>Vystaveno</th>
                <th>Splatnost</th>
                <th>Akce</th>
            </tr>
        </thead>
    </table>
    </div>
</div>

<input type="text" id="aaa"/>


<div class="grid" id="filterform" style="width:900px; display:none">
    <div class="row">
    <div class="cell">
        <h2> <span class="mif-search"></span> Vyhledávání</h2>
    </div>
    </div>
    <div class="row bg-lightGray">
                    <!-- Objekt -->
                    <div class="cell border-left bd-gray border-bottom" style="width:49%" >
                        <div class="m-3 mr-2 ml-2">
                            <?php
                                echo "<h5 class=\"m-0 mt-1\" id=\"formSubjectLabel\">Objekt</h5>";        
                                echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"subject_id\" id=\"filterSubject\" style='width:98%'>";
                                echo "<OPTION value=\"\"></OPTION>";
                                echo PodatelnaSvjGetListSubjects("");                           
                                echo "</SELECT>";
                            ?>
                        </div>
                    </div>
                    <!-- Dodavatel -->
                    <div class="cell border-left bd-gray border-bottom" style="width:49%">
                        <div class="m-3 mr-2 ml-2">
                            <?php
                                echo "<h5 class=\"m-0 mt-1\" id=\"formVendorLabel\">Dodavatel </h5>";        
                                echo "<SELECT class='' autocomplete='off'  data-type=\"select2\" id='filterVendor' name=\"vendorId\" class=\"\" style='width:98%'>";
                                echo "<OPTION value=\"\"></OPTION>";    
                                echo PodatelnaSvjGetListVendors("");
                                echo "</SELECT>";
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="row bg-lightGray">
                    <!-- Stav Faktury -->
                    <div class="cell border-left bd-gray border-bottom">
                        <div class="m-3 mr-2 ml-2">
                            <?php
                                echo "<h5 class=\"m-0 mt-1\" id=\"formTypLabel\">Stav Faktury</h5>";       
                            ?>
                            <SELECT class="" autocomplete='off'  data-type="select2" id="filterState" name="state" style="width:95%">
                                <OPTION value=""></OPTION>
                                <?php echo PodatelnaSvjGetListTyp("");?>
                            </SELECT>
                        </div>
                    </div>
                    <!-- Druh Faktury -->
                    <div class="cell border-left bd-gray border-bottom">
                        <div class="m-3 mr-2 ml-2">
                            <?php
                                echo "<h5 class=\"m-0 mt-1\" id=\"formDruhLabel\">Druh Faktury</h5>";       
                            ?>
                            <SELECT class="" autocomplete='off'  data-type="select2"  id="filterDruh" name="druh_id" style="width:95%">
                                <OPTION value=""></OPTION>    
                                <?php echo PodatelnaSvjGetListDruh("",1);?>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Variabilni symbol -->
                    <div class="cell border-left bd-gray border-bottom">
                        <div class="m-3 mr-2 ml-2">
                            <?php
                                echo"<h5 class=\"m-0 mt-1\" id=\"filterVariableSymbolLabel\">Variabilní symbol</h5>";  
                            ?>
                            <input type="text" autocomplete='off' class="metro-input " id="filterVariableSymbol" name="variableSymbol" value=""/>
                        </div>
                    </div>
                </div>

                <div class="row bg-lightGray">
                    <!-- Datum vystaveni -->
                    <div class="cell border-left bd-gray border-bottom">
                        <div class="m-3 mr-2 ml-2">
                            <?php
                                $value = "";
                                echo "<h5 class=\"m-0 mt-1\" id=\"formInvoiceDateLabel\">Datum vystavení</h5>";  
                            ?>
                            <input type="text" autocomplete='off'  class="metro-input" id="filterFinvoiceDate" name="finvoiceDate" value=""/>
                        </div>
                    </div>
                    <!-- Datum splatnosti -->
                    <div class="cell border-left bd-gray border-bottom">
                        <div class="m-3 mr-2 ml-2">
                            <?php
                                $value = "";
                                echo "<h5 class=\"m-0 mt-1\" id=\"formDueDateLabel\">Datum splatnosti</h5>";
                            ?>
                            <input type="text" autocomplete='off' class="metro-input"  id="filterFinvoiceDueDate" name="finvoiceDueDate" value=""/>
                        </div>
                    </div>
                    <!-- ucetni rok -->
                    <div class="cell border-left bd-gray border-bottom">
                        <div class="m-3 mr-2 ml-2">
                        <?php
                                $value =  "";
                                echo "<h5 class=\"m-0 mt-1\" id=\"formFiscalYearLabel\">Účetní rok</h5>";   
                                echo "<SELECT class='' autocomplete='off' data-type=\"select2\"  id='filterFiscalYear' name=\"fiscalYear\" class=\"\" style='width:98%'>";
                               echo "<OPTION value=\"\"></OPTION>";   
                               echo PodatelnaSvjGetListFiscalYear("");
                               echo "</SELECT>";
                           ?>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="cell text-right">
                        <button class="button primary" onClick="invoiceSearch(); return false;"><span class="mif-search" ></span> Hledat</button>
                    </div>
                </div>

</div>



<script>
    $(document).ready(function(){
        $("#filterFinvoiceDate").datepicker({
            showButtonPanel: true
        });
        $("#filterFinvoiceDueDate").datepicker({
            showButtonPanel: true
        });

        $("#filterSubject").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });

        $("#filterVendor").select2({
            placeholder:"Zvolte Dodavatele",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });


        $("#filterDruh").select2({
            placeholder:"Zvolte Druh Faktury",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
        $("#filterState").select2({
            placeholder:"Zvolte Stav Faktury",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
        $("#filterFiscalYear").select2({
            placeholder:"Zvolte rok",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
    });

new DataTable('#datatable', {
    ajax: 'json/invoice.php?action=podatelnasvj_get_invoicelist',
    //serverSide:true,
    //searchDelay:1000, 
    initComplete : function(settings,json){
        $("#datatable_filter").after("<div id='filterbar' class='m-2 bg-lighter' style='clear:both'></div>");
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
            data:null,
            name: 'faktura_id',
            visible:true,
            searchable:true,
            sortable:true,
            render:  function(data,type,row,meta){
                return '<h6 class="text-center text-light m-0 p-0 fg-'+ row.stavColor +'" title="'+ row.stavName +'"><span class="place-left mif-'+ row.stavIcon +'"></span> '+ row.faktura_id +'</h6>';
            }    
        },{   
            data:'state',
            name: 'state',
            searchable:true,
            visible:false,
            sortable:false
        },{
            data: 'subjectName',
            name: 'subjectName',
            searchable:false,
            sortable:true,
            visible:true
        },{ 
            data:'vendorId',
            name: 'vendorId',
            searchable:true,
            visible:false,
            sortable:false
        },{
            data: null,
            name: 'vendorName',
            searchable:false,
            sortable:true,
            visible:true,
            render:  function(data,type,row,meta){
                return '<span>'+ row.vendorName +'</span><br/><small class="fg-darkGray">IČ: '+ row.vendorId +'</small>';
            }    
        },{   
            data: 'variableSymbol',
            name : 'variableSymbol',
            className: 'text-right'
        },{   
            data: 'druh_id',
            name : 'druh_id',
            sortable:false,
            searchable:true,
            visible:false
        },{ 
            data:'ftotalAmount',
            name :'ftotalAmount',
            searchable:false,
            className: 'text-right'   
        },{   
            data: 'fiscalYear',
            name : 'fiscalYear',
            sortable:false,
            searchable:true,
            visible:false
        },{ 
          
            data : 'finvoiceDate',
            name : 'finvoiceDate',
            className: 'text-center'
        },{ 
            data : 'fdueDate',
            name : 'fdueDate',
            className: 'text-center',
        }, { data:null,
            sortable:false,
            searchable:false,
            render:  function(data,type,row,meta){
                return '<button onClick="previewAttachment('+ row.attachment_id +')" class=" button primary cycle" title="Zobrazit Přílohu"><span class=" mif-attachment"></span></button> <button onClick="previewEmail('+ row.emailId +')" class=" m-1 button primary cycle" title="Zobrazit Email"><span class=" mif-mail"></span></button>';
                //return '<button onClick="showInvoice('+ row.id +')" class=" button primary cycle" title="Zkontrolovat / Zpracovat přílohu"><span class=" mif-forward"></span></button>';
            }    
        }
       
    ]
});

$('#datatable  tbody').on( 'click', 'td', function () {
    var table = $("#datatable").DataTable();
    var cellIndex = table.cell(this).index();
    //    console.log( cellIndex.columnVisible);
    // Email preview click
    if ( cellIndex.columnVisible<6){
        //showInvoice(table.row(this).data().id);
        invoicePreview(table.row(this).data().id);
    }
    
} );


function updateAttachmentStav(state){
    $("#form_activeButtonStav").val(state);
    submitfancyform();
    reloadTable();
}

function reloadTable(){
    setTimeout(function(){
        var table = $("#datatable").DataTable();
            table.ajax.reload(null,false)
        },1000);
}




function invoiceSearch(){
    var table = $("#datatable").DataTable();
    var items = ["filterSubject","filterVendor","filterState","filterDruh","filterVariableSymbol","filterFinvoiceDate","filterFinvoiceDueDate","filterFiscalYear"];
    var names = ["Objekt","Dodavatel","Stav","Druh","VS","Vystaveno","Splatnost","Rok"];
    var types = ["select2","select2","select2","select2","text","text","text","select2"];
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
        .column(5).search($("#filterVendor").val())
        .column(3).search($("#filterState").val())
        .column(8).search($("#filterDruh").val())
        .column(7).search($("#filterVariableSymbol").val())
        .column(11).search($("#filterFinvoiceDate").val())
        .column(12).search($("#filterFinvoiceDueDate").val())
        .column(10).search($("#filterFiscalYear").val())
        .draw();

    Fancybox.close();

}


</script>


</body>
</html>