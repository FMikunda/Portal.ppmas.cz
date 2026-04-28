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
    <div class="cell-5">
        <h1 class="fg-darkRed"><span class="mif-books fg-darkRed"></span> Zápisy</h1>
    </div>
    <div class="cell-5">
        <div class='container-fluid'>
            <div class="row">
             <?php ZapisFilterButtons(); ?>
        </div> 
        </div>
    </div>
    <div class="cell-2 ">
        <div class='container-fluid'>
            <div id="filterButtons" class='row flex-justify-end  mt-2' >
              
                  <button class="button success cycle large" title='Přidat zápis' onClick="Fancybox.show([{src: 'form.php?action=zapis_add&source=zapis',type: 'iframe',width:'700',height:'500',preloader: 'true',cache: false,}]);"><span class="mif-plus"></span></button>
            </div>
        </div>
    </div>
</div>

<div class="row bg-light flex-justify-center">
    <div class="cell" >
                 


    <table id="datatable" class="display table  row-hover cell-border">
        <thead>
            <tr class="bg-gray">
                <th width="300">Objekt</th>    
                <th width="">Typ zápisu</th>    
                <th width="150">Datum konání</th>
                <th width="150" class="hidden">Datum konání-YMD</th>
                <th width="150">Datum vložení</th>
                <th width="150" class="hidden">Datum vložení - YMD</th>
                <th width="300">Autor</th>  
                <th width="50" class=''></th>
            </tr>
        </thead>
       
    </table>
    </div>
</div>




<script>
    $(document).ready(function(){
        const currentDate = new Date();

        new DataTable('#datatable', {
             fixedHeader: true,
            ajax: 'json/json.php?action=get_zapisy&<?php echo $_SERVER["QUERY_STRING"]?>',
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
                    name: 'zapis_type',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return `<a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=document_preview&type=Z&id=`+ row.zapis_id +`',type: 'ajax', preloader: 'true',autoSize: 'true',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii">`+ row.zapis_type + `</a>`;
                    }
                },{
                    data:null,
                    name: 'zapis_date',
                    searchable:false,
                    visible:true,
                    orderData: [4],
                    render:  function(data,type,row,meta){
                        return  moment(row.zapis_date).format('DD.MM.YYYY');
                    } 
                },{
                    data:null,
                    searchable:false,
                    visible:false,
                    name: 'zapis_date',
                    render:  function(data,type,row,meta){
                        return  moment(row.zapis_date).format('YYYY-MM-DD');
                    } 
                },{
                    data:null,
                    name: 'crearted',
                    searchable:false,
                    visible:true,
                    orderData: [6],
                    render:  function(data,type,row,meta){
                        return  moment(row.created).format('DD.MM.YYYY');
                        //return row.subject_name;
                    } 
                },{
                    data:null,
                    searchable:false,
                    visible:false,
                    name: 'created',
                    render:  function(data,type,row,meta){
                        return  moment(row.created).format('YYYY-MM-DD');
                    } 
                },{
                    data: null,
                    name: 'displayName',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return row.displayName;
                    }    
                },{ 
                    // Akcni tlacitka
                    data:null,
                    sortable:false,
                    searchable:false,
                    render:  function(data,type,row,meta){
                        var extraIcons = "";
                        return `<div class="multi-action m-0 p-0 " style="height:32px;">
                                            <button class="action-button second rotate-minus bg-magenta fg-white m-0 p-0" 
                                                        style="height:30px; width:30px"
                                                        id="actionButton`+row.zapis_id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.zapis_id+`').removeClass('active');},5000);">
                                                <span class="icon m-0 p-0" style="margin-top:-10px"><span class="mif-flash-on text"></span></span>
                                            </button>
                                            <ul class="actions drop-left">
                                                <li class="bg-crimson"><a href="#" onclick=" $('#form_remove_id').val('`+ row.zapis_id +`');  $('#form_remove_name').val('`+ row.zapis_type +`');  documentRemove('formDocumentRemove');  ;$('.action-button').each(function(){$(this).removeClass('active');});" title="Odstranit záznam"><span class="mif-bin"></span></a></li>
                                           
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
    <input type="hidden" name="type"    id="form_remove_type" value="Z" />
    <input type="hidden" name="name"    id="form_remove_name" value="" />
    <input type="hidden" name="id"      id="form_remove_id" value="" />
</form>




</body>
</html>