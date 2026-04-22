<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_helpdesk.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."func/security.php");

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

<div class="row border-bottom border-size-2 bd-<?php echo $config["color"]?>">
    <div class="cell-5">
        <h1 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-books fg-<?php echo $config["darkColor"]?>"></span> Archív požadavků</h1>
    </div>
    <div class="cell-7 ">
        <div class='container-fluid'>
            <div id="filterButtons" class='row flex-justify-end  mt-3' >
              
                    <div class='cell-8 '>
                        <div class="row flex-justify-start">
                            <?php HelpdeskOtherFilterButtons(); ?>
                        </div>
                    </div>
                    <div class='cell-4 '>
                        <?php //RevizeTypeFilterButtons();?>
                    </div>
            </div>
        </div>
    </div>
</div>

<div id="filtertags" class="ml-5" style='display:none'><?php ?></div>


<div class="row">
    <div class="cell  p5">

    <?php

    ?>
    <table id="datatable" class="display table compact row-hover cell-border" style="width:100%">
        <thead>
            <tr class="bg-gray">
                <th width="100"># Požadavek</th>    
                <th width="250">Žadatel</th>    
                <th width="250">Objekt</th>  
                <th width="150">Přiřazeno</th>
                <th width="">Detail</th>
                <th width='120' class='text-center bg-lightCyan fg-white'>Vyřešeno</th>    
                <th width="50">Akce</th>
            </tr>
        </thead>
        <tbody>
           
        </tbody>
    </table>
    </div>
</div>




<script>
    $(document).ready(function(){
        
        new DataTable('#datatable', {
            fixedHeader: true,
            ajax: 'json/json.php?action=listArchivedTickets&<?php echo $_SERVER["QUERY_STRING"]?>',
            lengthMenu: [15,25,50,75,100,{ label: 'Všechno', value: -1 }],
            dom: '<"mt-1 place-left "l><"#filtertagsPlaceholder" " place-left"><"mt-1 place-right "f><"#filterselects">t<"mt-1 place-left "i><"mt-1 place-right"p>',
            createdRow: function (row, data, dataIndex) {
                
               
                   
                },
            initComplete : function(settings,json){
                $("#filtertagsPlaceholder").after("<div id='filterbar' class='m-2 bg-lighter place-left'></div>");
                $("#filtertags").appendTo("#filtertagsPlaceholder").show();

        } ,
        columns: [
              {
                    data:null,
                    name: 'ticket_id',
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return `<strong>#`+row.ticket_id+`</strong>`;
                    } 
                },{
                    data:null,
                    name: 'requestor_name',
                    className: 'text-left',
                    render:  function(data,type,row,meta){
                        var icon = "";
                        if (row.requestor_type=="OWNERS"){
                            icon =`<span class='mif-home fg-white bg-cyan p-1 mr-1 border-radius-7'></span>`;
                        }else if(row.requestor_type=="DEPUTY"){
                            icon =`<span class='mif-verified fg-white bg-emerald p-1 mr-1 border-radius-7'></span>`;
                        }else if(row.requestor_type=="RENTAL"){
                            icon =`<span class='mif-users fg-white bg-orange p-1 mr-1 border-radius-7'></span>`;
                        }
                        return icon+ `<strong>`+row.requestor_name+`</strong><br/><small class='fg-steel'>`+row.requestor_phone+` | `+row.requestor_email+`</small>`;
                    } 
                },{
                    data:null,
                    name: 'subject_name',
                    className: 'text-left',
                    render:  function(data,type,row,meta){
                        var unit = row.unit_name != null ? row.unit_type +`| `+ row.unit_name : "";
                        return `<strong>`+row.subject_name+`<br/><small class='fg-steel'>`+ unit +`</small></strong>`;
                    } 
                },{
                    data:null,
                    name: 'assigned_displayName',
                    className: 'text',
                    render:  function(data,type,row,meta){
                        return `<strong>`+row.assigned_displayName+`</strong><div class='fg-darkCyan'><span class='mif-folder-open2'></span> `+ row.category_name +`</div>`;
                    } 
                },{
                    data:null,
                    name: 'issue_preview',
                    className: 'text',
                    render:  function(data,type,row,meta){
                        return `<div class='text-small fg-crimson'>`+row.issue_preview+`<div><div class='text-small fg-emerald'>`+row.resolved_text+`<div>`;
                    } 
                },{
                    data:null,
                    name: 'last_update',
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return  moment(row.resolved_date).format('DD.MM.YYYY');
                    } 
                },{ 
                    // Akcni tlacitka
                    data:null,
                    sortable:false,
                    searchable:false,
                    render:  function(data,type,row,meta){
                       return '';
                    }    
                }
                
            ]   
       
        });


         $('#datatable  tbody').on( 'click', 'td', function () {
            var table = $("#datatable").DataTable();
            var cellIndex = table.cell(this).index();
            //console.log(cellIndex);
            if ( cellIndex.columnVisible<6){
                var data = "ajax.php?action=ticket_detail&id="+table.row(this).data().ticket_id;
                Fancybox.show([
                {
                    src: data,
                    type: "ajax",
                   cache: false
                }
                ]);
                //HelpdeskTicketPreview(table.row(this).data().ticket_id);
            }
            //proces obnovy
          
        });



    });


</script>






</body>
</html>