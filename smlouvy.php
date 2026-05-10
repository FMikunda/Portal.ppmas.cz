<?php
session_start();
include ("config.php");

include ($portal["rootPath"]."/func/mysql_connect.php");
include ($portal["rootPath"]."/func/mysql.php");
include ($portal["rootPath"]."/func/func_shared.php");
include ($portal["rootPath"]."/func/func_doc.php");
include ($portal["rootPath"]."/func/security.php");



if (!securityCheckRoleAccess(Array("spravce"))){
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
    cursor:pointer
}
    
 </style>
   </head>
<body>
  <?php 
      require_once("navigation.php"); ?>

<div class="container-flex p-20" id="mainContent">

<div class="row border-bottom border-size-2 bd-darkRed>">
    <div class="cell-3">
        <h1 class="fg-darkRed"><span class="mif-books fg-darkRed"></span> Smlouvy</h1>
    </div>
    <div class="cell-8 mt-5">
        <form id="filtr_smlouva" method="GET" action="smlouvy.php">
            <div class='container-fluid'>
                <div class="row">
                    <div class="cell-3">
                        <?php
                            echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"subject_id\" id=\"filterSubject\" style='width:98%' onChange=\"this.form.submit()\">";
                            echo "<OPTION value=\"\"></OPTION>";
                            echo listSubjects(Array("spravce"),@$_GET["subject_id"]);                           
                            echo "</SELECT>";
                        ?>
                    </div>
                    <div class="cell-3">
                        <?php
                            echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"supplier_id\" id=\"filterSupplier\" style='width:98%' onChange=\"this.form.submit()\">";
                            echo "<OPTION value=\"\"></OPTION>";
                            echo listVendors(@$_GET["supplier_id"],1);                           
                            echo "</SELECT>";
                        ?>
                    </div>
                    <div class="cell-3">
                        <?php
                            echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"type_id\" id=\"filterSmlouvaType\" style='width:98%' onChange=\"this.form.submit()\">";
                            echo "<OPTION value=\"\"></OPTION>";
                            echo listSmouvaType(@$_GET["type_id"],1);                           
                            echo "</SELECT>";
                        ?>
                    </div>
                    <div class="cell-3">
                       <?php
                            echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"state\" id=\"filterSmlouvaState\" style='width:98%' onChange=\"this.form.submit()\">";
                            echo listSmlouvaState(@$_GET["state"],1);                           
                            echo "</SELECT>";
                        ?>
                        
                    </div>
                </div> 
            </div>
        </form>
    </div>
    <div class="cell-1 ">
        <div class='container-fluid'>
            <div id="filterButtons" class='row flex-justify-end  mt-2' >
              
                  <button class="button success cycle large" title='Přidat smlouvu' onClick="Fancybox.show([{src: 'form.php?action=smlouva_add&source=smlouva',type: 'iframe',width:'750',height:'650',preloader: 'true',cache: false,}]);"><span class="mif-plus"></span></button>
            </div>
        </div>
    </div>
</div>

<div class="row bg-light flex-justify-center">
    <div class="cell" >
                 


    <table id="datatable" class="display table compact  row-hover cell-border">
        <thead>
            <tr class="bg-gray">
                <th width="300">Objekt</th>    
                <th width="">Nazev smlouvy</th>   
                <th width="">Kategorie</th>     
                <th width="">Dodavatel</th>    
                <th width="150">Platnost Od</th>
                <th class="hidden">Platnost Od - YMD</th>
                <th width="150">Platnost Do</th>
                <th class="hidden">Platnost Do - YMD</th>
                <th width="200">Autor</th>  
                <th width="130">Datum vložení</th>
                <th class="hidden">Datum vložení - YMD</th>
                <th  width="50"></th>

            </tr>
        </thead>
       
    </table>
    </div>
</div>




<script>
    $(document).ready(function(){

        $("#filterSubject").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
        });

        $("#filterSupplier").select2({
            placeholder:"Zvolte Dodavatele",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
        });

        $("#filterSmlouvaType").select2({
            placeholder:"Zvolte Kategorii",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
       });
        $("#filterSmlouvaState").select2({
            placeholder:"Zvolte Stav",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
             minimumResultsForSearch: Infinity
       });


        const currentDate = new Date();




        new DataTable('#datatable', {
             fixedHeader: true,
            ajax: 'json/json.php?action=get_smlouvy&<?php echo $_SERVER["QUERY_STRING"]?>',
            pageLength: 50,
            lengthMenu: [50,75,100,{ label: 'Všechno', value: -1 }],
            dom: 'B<"mt-1 place-left "l><"#filtertagsPlaceholder" " place-left"><"mt-1 place-right "f><"#filterselects">t<"mt-1 place-left "i><"mt-1 place-right"p>',
            buttons: [ { extend: 'excel', 'text':'<span class="fg-white"><span class="mif-file-excel fg-white"></span></span>',className: 'success button place-left mr-10 ',exportOptions: {columns: [1,2,3,4]}}],
        columns: [
                {
                    data: null,
                    name: 'subject_name',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return row.subject_name;
                    }
                },{   
                    data: null,
                    name: 'type_name',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        //return `<a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=smlouva_doc&id=`+ row.smlouva_id +`',type: 'ajax', preloader: 'true',width: '800',height : '400',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii">`+ row.type_name + `</a>`;
                       // return `<a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=document_preview&type=S&id=`+ row.smlouva_id +`',type: 'ajax', preloader: 'true',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii">`+ row.type_name + `</a>`;
                        return `<a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=document_preview&type=S&id=`+ row.smlouva_id +`',type: 'ajax',preloader: 'true',width: '100%',height : '400',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii">`+ row.smlouva_name + `</a>`;
                    } 
                },{   
                    data: null,
                    name: 'type_name',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        //return `<a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=smlouva_doc&id=`+ row.smlouva_id +`',type: 'ajax', preloader: 'true',width: '800',height : '400',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii">`+ row.type_name + `</a>`;
                        return `<a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=document_preview&type=S&id=`+ row.smlouva_id +`',type: 'ajax', preloader: 'true',autoSize: 'true',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii">`+ row.type_name + `</a>`;
                    }
                },{
                    data: null,
                    name: 'supplier_name',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return row.supplier_name;
                    }    
                },{
                    data:null,
                    name: 'valid_from',
                    searchable:false,
                    visible:true,
                    orderData: [4],
                    render:  function(data,type,row,meta){
                        return  moment(row.valid_from).format('DD.MM.YYYY');
                    } 
                },{
                    data:null,
                    searchable:false,
                    visible:false,
                    name: 'valid_from',
                    render:  function(data,type,row,meta){
                        return  moment(row.valid_from).format('YYYY-MM-DD');
                    } 
                },{
                    data:null,
                    name: 'valid_till',
                    searchable:false,
                    visible:true,
                    orderData: [6],
                    render:  function(data,type,row,meta){
                        if (row.valid_till=="" || row.valid_till==null){
                            return '<span class="fg-cyan text-small">doba neurčitá</span>'
                        }else{
                            return  moment(row.valid_till).format('DD.MM.YYYY');
                        }

                    } 
                },{
                    data:null,
                    searchable:false,
                    visible:false,
                    name: 'valid_till',
                    render:  function(data,type,row,meta){
                        if (row.valid_till=="" || row.valid_till==null){
                            return '0000-00-00';
                        }else{
                            return  moment(row.valid_till).format('YYYY-MM-DD');
                        }
                        
                    } 
                },{
                    data:null,
                    name: 'displayName',
                    searchable:false,
                    visible:true,
                    render:  function(data,type,row,meta){
                        //return  row.displayName;
                        return '';
                    } 
                },{
                    data:null,
                    name: 'createdby',
                    searchable:false,
                    visible:true,
                    orderData: [9],
                    render:  function(data,type,row,meta){
                         return  moment(row.createdby).format('DD.MM.YYYY');
                    } 
                },{
                    data:null,
                    name: 'createdby',
                    searchable:false,
                    visible:false,
                    render:  function(data,type,row,meta){
                         return  moment(row.createdby).format('YYYY-MM-DD');
                    } 
                },
                { 
                    // Akcni tlacitka
                    data:null,
                    sortable:false,
                    searchable:false,
                    className: 'text-left',
                    render:  function(data,type,row,meta){
                        var extraIcons = "";
                        return `<div class="multi-action m-0 p-0 " style="height:32px;">
                                            <button class="action-button second rotate-minus bg-magenta fg-white m-0 p-0" 
                                                        style="height:30px; width:30px"
                                                        id="actionButton`+row.smlouva_id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.smlouva_id+`').removeClass('active');},5000);">
                                                <span class="icon m-0 p-0" style="margin-top:-10px"><span class="mif-flash-on text"></span></span>
                                            </button>
                                            <ul class="actions drop-left">
                                                <li class="bg-darkCyan"><a href="#" onclick="Fancybox.show([{src: 'form.php?action=smlouva_edit&source=smlouva&id=`+row.smlouva_id+`',type: 'iframe',width:'750',height:'590',preloader: 'true',cache: false,}]); return false;" title="Upravit smlouvu"><span class="mif-pencil"></span></a></li>
                                                <li class="bg-crimson"><a href="#" onclick=" $('#form_remove_id').val('`+ row.smlouva_id +`');  $('#form_remove_name').val('`+ row.type_name +`');  documentRemove('formDocumentRemove');  ;$('.action-button').each(function(){$(this).removeClass('active');});" title="Odstranit záznam"><span class="mif-bin"></span></a></li>
                                            </ul>
                                        </div>
                                    `;
                    }    
                }
        ]
        });


      



    });


</script>


<form id="formDocumentRemove" style="display:none">
    <input type="hidden" name="action"  value="document_remove" />\
    <input type="hidden" name="type"    id="form_remove_type" value="S" />
    <input type="hidden" name="name"    id="form_remove_name" value="" />
    <input type="hidden" name="id"      id="form_remove_id" value="" />
</form>




</body>
</html>