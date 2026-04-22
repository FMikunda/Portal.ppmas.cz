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
    <div class="cell-4">
        <h1 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-magic-wand fg-<?php echo $config["darkColor"]?>"></span> Aktivní požadavky</h1>
    </div>
    <div class="cell-8 ">
        <div class='container-fluid'>
            <div id="filterButtons" class='row flex-justify-end  mt-3' >
                    <div class='cell-10 debug'>
                        <div class="row flex-justify-start">
                            <div class='cell-2'>
                                <select id="stateFilter" class="input-small" style="width:95%">
                                    <option value="">Všechny stavy</option>
                                    <?php //HelpdeskStateFilterOptions();?>
                                </select>
                            </div>
                            <div class='cell-2'>
                            <select id="priorityFilter" class="input-small" style="width:95%">
                                <option value="">Všechny priority</option>
                                <?php list_HelpdeskPriorities();?>    
                            </select>
                            </div>  
                            <div class='cell-5'>
                            <select id="subjectFilter" class="input-small " style="width:95%">
                                <option value="">Všechny objekty</option>
                                <?php 	echo listSubjects(Array("spravce"),@$_GET["subject_id"], Array("showAll"=>1,"showAllMy"=>1));    ?>
                            </select>
                            </div>
                            <div class='cell-3'>
                            <select id="assignedFilter" class="input-small" style="width:95%">
                                <option value="">Všechny přiřazené</option>
                                <?php //HelpdeskAssignedFilterOptions();?>
                            </select>
                            </div>

                        </div>
                    </div>
                    <div class='cell-2 '>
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
                <th width="30">Stav</th>    
                <th width="30">Prio</th>    
                <th width="100"># Požadavek</th>    
                <th width="250">Žadatel</th>    
                <th width="250">Objekt</th>  
                <th width="150">Přiřazeno</th>
                <th width="">Detail</th>
                <th width='120' class='text-center bg-lightCyan fg-white'>Aktualizováno</th>    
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
        
    $("#stateFilter").select2({
        minimumResultsForSearch: -1,
        placeholder: "Stav požadavku",
        allowClear: true
    });
    $("#priorityFilter").select2({
        minimumResultsForSearch: -1,    
        placeholder: "Priorita požadavku",
        allowClear: true
    });
    $("#subjectFilter").select2({
        minimumResultsForSearch: -1,
        placeholder: "Objekt",
        allowClear: true
    });
    $("#assignedFilter").select2({
        minimumResultsForSearch: -1,
        placeholder: "Přiřazeno",
        allowClear: true
    });
        $("#stateFilter").on("change", function(){
            $("#datatable").DataTable().ajax.url('json/json.php?action=listActiveTickets&state='+$(this).val()).load();
        });

        new DataTable('#datatable', {
            fixedHeader: true,
            ajax: 'json/json.php?action=listActiveTickets&<?php echo $_SERVER["QUERY_STRING"]?>',
            lengthMenu: [15,25,50,75,100,{ label: 'Všechno', value: -1 }],
            dom: '<"mt-1 place-left "l><"#filtertagsPlaceholder" " place-left"><"mt-1 place-right "f><"#filterselects">t<"mt-1 place-left "i><"mt-1 place-right"p>',
            createdRow: function (row, data, dataIndex) {
                $(row.cells[0]).addClass("fg-white").addClass("bg-" + data.state_color);
                $(row.cells[1]).addClass("fg-white").addClass("bg-" + data.priority_color);
                   
                },
            initComplete : function(settings,json){
                $("#filtertagsPlaceholder").after("<div id='filterbar' class='m-2 bg-lighter place-left'></div>");
                $("#filtertags").appendTo("#filtertagsPlaceholder").show();

        } ,
        columns: [
                {
                    data:null,
                    name: 'stav',
                    searchable:false,
                    sortable:false,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return `<h3 class="text-center m-0 p-0" title="`+ row.state_name +`"><span class="mif-`+ row.state_icon +`" ></span></h4>`;
                    } 
                },{
                    data:null,
                    name: 'priority',
                    searchable:false,
                    sortable:false,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return `<h3 class="text-center m-0 p-0" title="`+ row.priority_name +`"><span class="mif-`+ row.priority_icon +`" ></span></h4>`;
                    } 
                },{
                    data:null,
                    name: 'ticket_id',
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return `<a class="nostyle" href="detail.php?id=`+row.ticket_id+`"><strong>#`+row.ticket_id+`</strong></a>`;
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
                        return `<div class='text-small fg-dark'>`+row.issue_preview+`<div>`;
                    } 
                },{
                    data:null,
                    name: 'last_update',
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return  moment(row.last_update).format('DD.MM.YYYY');
                    } 
                },{ 
                    // Akcni tlacitka
                    data:null,
                    sortable:false,
                    searchable:false,
                    render:  function(data,type,row,meta){
                        var extraIcons = "";

                        return `<div class="multi-action m-0 p-0">
                                            <button class="action-button second rotate-minus bg-magenta fg-white" id="actionButton`+row.ticket_id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.ticket_id+`').removeClass('active');},10000);">
                                                <span class="icon"><span class="mif-flash-on"></span></span>
                                            </button>
                                            <ul class="actions drop-left">
                                                <li class="bg-cyan"><a href="detail.php?id=`+ row.ticket_id +`" title="Detail požadavku"><span class="mif-eye"></span></a></li>
                                                <li class="bg-darkViolet"><a href="#" onclick=" Fancybox.show([{src: 'form.php?action=ticket_priority&source=table&id=`+ row.ticket_id +`',type: 'iframe', preloader: 'true',width: '800',height : '420',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Změnit Prioritu"><span class="mif-list-numbered"></span></a></li>
                                                <li class="bg-orange"><a href="#" onclick=" Fancybox.show([{src: 'form.php?action=ticket_state&source=table&id=`+ row.ticket_id +`',type: 'iframe', preloader: 'true',width: '800',height : '420',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Změna Stavu"><span class="mif-cogs"></span></a></li>
                                                <li class="bg-green"><a href="#" onclick=" Fancybox.show([{src: 'form.php?action=ticket_close&source=table&id=`+ row.ticket_id +`',type: 'iframe', preloader: 'true',width: '800',height : '420',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Uzavřít požadavek"><span class="mif-checkmark"></span></a></li>
                                                <li class="bg-emerald"><a href="#" onclick=" Fancybox.show([{src: 'form.php?action=ticket_category&source=table&id=`+ row.ticket_id +`',type: 'iframe', preloader: 'true',width: '800',height : '400',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Změna Kategorie"><span class="mif-folder-open2"></span></a></li>
                                                <li class="bg-magenta"><a href="#" onclick=" Fancybox.show([{src: 'form.php?action=ticket_reassign&source=table&id=`+ row.ticket_id +`',type: 'iframe', preloader: 'true',width: '800',height : '400',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Přiřadit požadavek"><span class="mif-user-plus"></span></a></li>
                                                <li class="bg-red"><a href="#" onclick=" Fancybox.show([{src: 'form.php?action=ticket_accident&source=table&id=`+ row.ticket_id +`',type: 'iframe', preloader: 'true',width: '800',height : '400',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Nastavit jako Havárii"><span class="mif-warning"></span></a></li>
                                                
                                               
                                               
                                                
                                                 
                                            `+ extraIcons +`
                                               
                                            
                                            </ul>
                                        </div>
                                    `;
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
                   cache: false,
                }
                ]);

            }
            //proces obnovy
          
        });



    });


</script>






</body>
</html>