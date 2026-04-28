<?php
session_start();
include ("config.php");

include ($portal["rootPath"]."/func/mysql_connect.php");
include ($portal["rootPath"]."/func/mysql.php");
include ($portal["rootPath"]."/func/func_shared.php");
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
        <h1 class="fg-darkRed"><span class="mif-books fg-darkRed"></span> Dokumenty</h1>
    </div>
    <div class="cell-5">
        <div class='container-fluid'>
            <div id="filterButtons" class='row flex-justify-end  mt-3' >
              
                   
            </div>
        </div>
    </div>
    <div class="cell-2 ">
        <div class='container-fluid'>
            <div id="filterButtons" class='row flex-justify-end  mt-2' >
              
                  <button class="button success cycle large" title='Přidat dokument' onClick="Fancybox.show([{src: 'form.php?action=document_add&source=dokument',type: 'iframe',width:'700',height:'500',preloader: 'true',cache: false,}]);"><span class="mif-plus"></span></button>
            </div>
        </div>
    </div>
</div>

<div class="row bg-light ">
    <div class="cell debug ">
                 


  <table id="datatable" class="display table row-hover cell-border" style="width:100%;">
        <thead>
            <tr class="bg-gray">
                <th width="300">Objekt</th>    
                <th width="">Název Dokumentu</th>    
                <th width="300">Autor</th>  
                <th width="150">Datum vložení</th>
                <th width="150" class='hidden'>Datum vložení | SORT</th>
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
            ajax: 'json/json.php?action=get_documents&<?php echo $_SERVER["QUERY_STRING"]?>',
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
                    name: 'document_name',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return `<a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=document_preview&type=D&id=`+ row.document_id +`',type: 'ajax', preloader: 'true',autoSize: 'true',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii">`+ row.document_name + `</a>`;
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
                    data:null,
                    orderData: [4],
                    name: 'created_format',
                    searchable:false,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return  moment(row.created).format('DD.MM.YYYY');
                    } 
                },{
                    data:null,
                    searchable:false,
                    visible:false,
                    name: 'created',
                    render:  function(data,type,row,meta){
                        return  moment(row.created).format('YYYY-MM-DD');
                    } 
                },
                { 
                    // Akcni tlacitka
                    data:null,
                    sortable:false,
                    searchable:false,
                    render:  function(data,type,row,meta){
                        var extraIcons = "";
                        return `<div class="multi-action m-0 p-0 " style="height:32px;">
                                            <button class="action-button second rotate-minus bg-magenta fg-white m-0 p-0" 
                                                        style="height:30px; width:30px"
                                                        id="actionButton`+row.dokument_id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.dokument_id+`').removeClass('active');},5000);">
                                                <span class="icon m-0 p-0" style="margin-top:-10px"><span class="mif-flash-on text"></span></span>
                                            </button>
                                            <ul class="actions drop-left">
                                                <li class="bg-darkCyan"><a href="#" onclick="$('#form_document_id').val('`+ row.document_id +`'); $('#form_document_name').val('`+ row.document_name +`'); Fancybox.show([{src:'#documentUpdate',type:'inline'}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Upravit dokument"><span class="mif-pencil"></span></a></li>
                                                <li class="bg-crimson"><a href="#" onclick=" $('#form_remove_id').val('`+ row.document_id +`');  $('#form_remove_name').val('`+ row.document_name +`');  documentRemove('formDocumentRemove');  ;$('.action-button').each(function(){$(this).removeClass('active');});" title="Odstranit dokument"><span class="mif-bin"></span></a></li>
                                           
                                            </ul>
                                        </div>
                                    `;
                    }    
                }
            ]
        });



        $("#form_docuemnt_subject_id").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#documentUpdate')
        });
    });



</script>

	<form id="formDocumentRemove" style="display:none">
        <input type="hidden" name="action"  value="document_remove" />\
        <input type="hidden" name="type"    id="form_remove_type" value="D" />
        <input type="hidden" name="name"    id="form_remove_name" value="" />
        <input type="hidden" name="id"      id="form_remove_id" value="" />
    </form>

<!-- Vyhledavaci formular -->
<div class="grid" id="documentUpdate" style="width:700px; display:none">
	<form id="formDocumentUpdate">
        <input type="hidden" name="action" value="document_update" />
        <input type="hidden" name="id" id="form_document_id" value="" />
		<div class="row">
			<div class="cell">
				<h2 class='fg-darkRed'> <span class="mif-pencil"></span>&nbsp; Upravit dokument</h2><hr class="bg-darkRed"/>
			</div>
		</div>
        <div class="row bg-lightGray">
            <div class="cell-4"><h6>Název dokumetnu</h6></div>
			<div class="cell-8"><input type="text" name="document_name" id="form_document_name" value="" style="width:98%"/></div>
        </div>
        <div class="row">
			<div class="cell border-left border-right text-center bd-gray border-bottom text-center" >
				<button class="button primary mt-3" onClick="quickActionUpdateData('formDocumentUpdate'); return false;"><span class="mif-checkmark" ></span> &nbsp; Uložit</button>
			</div>
		</div>
        
    </form>
</div>





</body>
</html>