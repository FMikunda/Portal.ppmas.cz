<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_revize.php");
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

<div class="row">
    <div class="cell">
        <h1 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-books fg-<?php echo $config["darkColor"]?>"></span> Přehled <small class="text-light fg-<?php echo $config["color"]?>"> Revize & Servis</small></h1>
        <hr class="bg-<?php echo $config["color"]?>"/>
    </div>
</div>

<div class="row">
    <div class="cell  p5">
    <table id="datatable" class="display table compact row-hover cell-border" style="width:100%">
        <thead>
            <tr>
                <th width="50">Typ</th>    
                <th width="200">Objekt</th>    
                <th width="300">Název</th>    
                <th width="">Dodavatel</th>  
                <th width="170">Stav Závad</th>
                <th width="170">Průběh</th>
                <th width="200">Proces Obnovy</th>
                <th width="50">Akce</th>
            </tr>
        </thead>
       
    </table>
    </div>
</div>




<script>
    $(document).ready(function(){
        var suppliers     = AjaxLoad('json/json.php?action=get_used_suppliers','JSON'); 
        new DataTable('#datatable', {
            ajax: 'json/json.php?action=listRevize&<?php echo $_SERVER["QUERY_STRING"]?>',
            lengthMenu: [15,25,50,75,100,{ label: 'Všechno', value: -1 }],
            dom: 'B<"mt-1 place-left"l><"#filtertagsPlaceholder">ft<"mt-1 place-left"i><"mt-1 place-right"p>',
            buttons: [ { extend: 'excel', 'text':'<span class="fg-white"><span class="mif-file-excel fg-white"></span></span>',className: 'info button place-left mr-10 ',exportOptions: {columns: ':visible'}}],
        createdRow: function (row, data, dataIndex) {
                $(row.cells[0]).addClass("fg-white").addClass("bg-" + data.typeColor);
            },
        columns: [
                {
                    data:'type',
                    name: 'type',
                    searchable:false,
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                    return '<h4 class="text-center m-0 p-0" title="'+ row.typeName +'"><span class="mif-'+ row.typeIcon +'"></span></h4>';
                    } 
                },{   
                    data: null,
                    name: 'subjectName',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return row.subject_address_street +`<br/><small class='fg-darkGrayBlue'><span class='mif-user'></span> </small>`;
                    }
                },{   
                    data: null,
                    name: 'name',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return `<strong class=' pace-right fg-darkGrayBlue'>`+ row.name + ` (`+ row.repeat_interval +` `+ revizeGetUserFriendlyInterval(row.repeat_interval, row.repeat_unit)+`) </strong>`;
                    }
                },{
                    data: null,
                    name: 'supplierName',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        var vendor = suppliers.data.find(x => x.supplier_id == row.supplier_id) ? suppliers.data.find(x => x.supplier_id == row.supplier_id) :{name:"Neznámy dodavatel", ic:row.supplier_id};
                        return '<span>'+ vendor.name +'</span><br/><small class="fg-darkGrayBlue">IČ: '+ vendor.ic +'</small>';
                    }    
                },{
                    data: null,
                    name: 'state',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    //className: 'text-center',
                    render:  function(data,type,row,meta){
                        if (row.zavadaArray == null){
                            return '<div class="fg-green text-center"> <span class="mif-checkmark fg-green"></span> Bez závad</div>';
                        }else{
                            var out ='<div class="row">';
                            $.each(JSON.parse(row.zavadaArray), function(key,value) {
                                if (value.type==1){
                                    out +=  `<div class='cell ' title='Závady nebránící užívání'><span class='mif-warning fg-orange'></span> <span class='fg-green'>`+ value.resolved +`</span> / <span class='fg-red'>`+ value.unresolved +`</span></div>`
                                }
                                if (value.type==2){
                                    out +=  `<div class='cell ' title='Závady bránící užívání'><span class='mif-cancel fg-red'></span> <span class='fg-green'>`+ value.resolved +`</span> / <span class='fg-red'>`+ value.unresolved +`</span></div>`
                                }
                            }); 
                            out += "</div>";
                            return '<span>'+ out +'</small>';
                        }
                        
                    }    
                },{ 
                
                    data : null,
                    //orderData: [12],
                    name : 'progress',
                    className: 'text-center',
                    sortable:true,
                    searchable:true,
                    render:  function(data,type,row,meta){
                        var progressValue =  Math.floor(100 * row.daysRemain / row.daysValid)
                        var progressColor = row.renew_alarm <= row.daysRemain ? "lime" : (row.daysRemain < 7 ? "red": "orange");
                        var out = `<div title='Zbýva: `+row.daysRemain +` `+ revizeGetUserFriendlyInterval(row.daysRemain,'D') +` z `+ row.daysValid +`'><div class='text-small'><span class='place-left'><span class='mif-calendar fg-green'></span> `+ moment(row.validFrom).format('DD.MM.YYYY') + `</span> <span class='place-right'><span class=' mif-calendar fg-red'></span> `+ moment(row.validTill).format('DD.MM.YYYY') +`</span></div>`
                        out += `<div data-role="progress" data-type="buffer" data-cls-bar="bg-`+ progressColor +`" data-value="`+ progressValue +`" data-cls-back="bg-gray" data-small="true"></div></div>`
                        return out
                    }   
                },{   
                    data: null,
                    name: 'renew_alarm',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        var progressValue = Math.floor(100 * (row.daysRemain-row.renew_alarm) / row.daysValid);
                        var progressColor = row.renew_alarm+(row.renew_alarm/10) <= (row.daysRemain-row.renew_alarm) ? "lime" : (row.daysRemain < 7 ? "red": "orange");
                        if (row.renewArray!=null ){
                            renewArray =  JSON.parse(row.renewArray);
                            if (renewArray != null){
                                console.log(renewArray);
                                var tpl = ' <div class="bg-color text-center place-left ml-1" style="border-radius:8px; width:20px; height:8px; position:relative;"></div>';
                                var b1 = renewArray[0]['supplier_confirm_date']==null ? tpl.replace('bg-color','bg-gray') :tpl.replace('bg-color','bg-darkCyan');
                                var b2 = renewArray[0]['order_confirm_date']==null ? tpl.replace('bg-color','bg-gray') :tpl.replace('bg-color','bg-cyan') ;
                                var b3 = renewArray[0]['realize_confirm_date']==null ? tpl.replace('bg-color','bg-gray') :tpl.replace('bg-color','bg-lightCyan') ;
                                return `<div>`+ b1 + b2 + b3 +`</div>`;
                            }
                            
                        }else{
                            if (progressValue > 0){
                                var out = `<div class='text-center '><div class='text-small'><span class='place-left'>`+ (row.daysRemain - row.renew_alarm) +` `+ revizeGetUserFriendlyInterval((row.daysRemain - row.renew_alarm),'D') +` do započetí obnovy</span> </div>`
                                out += `<div data-role="progress" data-type="buffer" data-cls-bar="bg-`+ progressColor +`"" data-value="`+ progressValue +`" data-cls-back="bg-gray" data-small="true"></div></div>`
                                return out
                            }else{
                                var out = `<div class='text-center fg-red'><div class='text-small'><span class='place-left'>`+ (row.daysRemain - row.renew_alarm)*(-1) +` `+ revizeGetUserFriendlyInterval((row.daysRemain - row.renew_alarm)*(-1),'D') +` po termínu</span> </div>`
                                return out;                            
                            }
                        }
                    }
                },{ 
                    data:null,
                    sortable:false,
                    searchable:false,
                    render:  function(data,type,row,meta){
                        return `<div class="multi-action m-0 p-0">
                                            <button class="action-button second rotate-minus bg-magenta fg-white" id="actionButton`+row.id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.id+`').removeClass('active');},10000);">
                                                <span class="icon"><span class="mif-flash-on"></span></span>
                                            </button>
                                            <ul class="actions drop-left">
                                                <li class="bg-darkCyan"><a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=revize_history_list&id=`+ row.id +`',type: 'ajax', preloader: 'true',width: '600',height : '400',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii"><span class="mif-history"></span></a></li>
                                               <!-- <li class="bg-darkCyan"><a href="#" onclick="revizeZavady(`+ row.id +`);$('.action-button').each(function(){$(this).removeClass('active');});" title="Náhled přílohy"><span class="mif-mail"></span></a></li>
                                                -->
                                                <li class="bg-darkGreen"><a href="#" onclick="renewPreview(`+row.id+`);$('.action-button').each(function(){$(this).removeClass('active');});" title="Proces Obnovy"><span class="mif-loop2"></span></a></li>

                                               
                                            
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
            console.log(cellIndex);
            if ( cellIndex.columnVisible<4){
                revizePreview(table.row(this).data().id);
            }
            
            //proces obnovy
            if ( cellIndex.columnVisible==6){
                renewPreview(table.row(this).data().id);
            }
        });



    });


</script>






</body>
</html>