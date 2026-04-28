<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."func/security.php");

if (!securityCheckRoleAccess(Array("spravce","helpdesk"))){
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
        <h1 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-books fg-<?php echo $config["darkColor"]?>"></span> Přehled <small class="text-light fg-<?php echo $config["color"]?>"> Revize, Servis a Kalibrace</small></h1>
    </div>
    <div class="cell-7 ">
        <div class='container-fluid'>
            <div id="filterButtons" class='row flex-justify-end  mt-3' >
              
                    <div class='cell-8 '>
                        <div class="row flex-justify-start">
                            <?php RevizeOtherFilterButtons(); ?>
                        </div>
                    </div>
                    <div class='cell-4 '>
                        <?php RevizeTypeFilterButtons();?>
                    </div>
            </div>
        </div>
    </div>
</div>

<div id="filtertags" class="ml-5" style='display:none'><?php RevizeShowFilterTags();?></div>

<div class="row">
    <div class="cell  p5">

    <table id="datatable" class="display table compact row-hover cell-border" style="width:100%">
        <thead>
            <tr class="bg-gray">
                <th width="40">Typ</th>    
                <th class='hidden'>Typ </th>    
                <th width="200">Objekt</th>    
                <th width="300">Název</th>    
                <th width="">Dodavatel</th>  
                <th width="100">Stav Závad</th>
                <th width="180">Průběh</th>
                <th class='hidden'>Platnost Od</th>
                <th class='hidden'>Platnost Do</th>
                <th width='80' class='text-center bg-lightCyan fg-white'>Aktualizace</th>    
                <th width='80' class='text-center bg-lightCyan fg-white'>Objednávka</th>
                <th width='80' class='text-center bg-lightCyan fg-white'>Realizace</th>
                <th width='80' class='text-center bg-lightCyan fg-white'>Protokol</th>
                <th width='80' class='hidden'>Protokol A/N</th>
                <th width="50">Akce</th>
                <th class='hidden'>Platnost y-m-d</th>
            </tr>
        </thead>
       
    </table>
    </div>
</div>




<script>
    $(document).ready(function(){
        const currentDate = new Date();

        var suppliers     = AjaxLoad('json/json.php?action=get_used_suppliers','JSON'); 
        new DataTable('#datatable', {
            fixedHeader: true,
            ajax: 'json/json.php?action=listRevize&<?php echo $_SERVER["QUERY_STRING"]?>',
            pageLength: 50,
            lengthMenu: [50,75,100,{ label: 'Všechno', value: -1 }],
            dom: 'B<"mt-1 place-left "l><"#filtertagsPlaceholder" " place-left"><"mt-1 place-right "f><"#filterselects">t<"mt-1 place-left "i><"mt-1 place-right"p>',
            buttons: [ { extend: 'excel', 'text':'<span class="fg-white"><span class="mif-file-excel fg-white"></span></span>',className: 'success button place-left mr-10 ',exportOptions: {columns: [1,2,3,4,5,7,8,9,10,11,13]}}],
            order:[],
            createdRow: function (row, data, dataIndex) {
                    $(row.cells[0]).addClass("fg-white").addClass("bg-" + data.typeColor);
                    if (data.active==1){
                        if (data.daysRemain < 0){
                            d = new Date(data.validTill);
                            if (d.getMonth() == currentDate.getMonth() && d.getYear()==currentDate.getYear()){
                                $(row.cells[5]).addClass('warning');
                            }else{
                                $(row.cells[5]).addClass('alert');
                            }
                        }else{
                            $(row.cells[5]).addClass('success');
                        }
                    }else{
                         $(row.cells[5]).addClass('light');
                    }
                    
                },
            initComplete : function(settings,json){
                $("#filtertagsPlaceholder").after("<div id='filterbar' class='m-2 bg-lighter place-left'></div>");
                $("#filtertags").appendTo("#filtertagsPlaceholder").show();

        }, 
        columns: [
                {
                    // 0
                    data:'type',
                    name: 'type',
                    searchable:false,
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return '<h2 class="text-center text-bold m-0 p-0 mt-1">'+row.type+'</h2>';
                    return '<h4 class="text-center m-0 p-0" title="'+ row.typeName +'"><span class="mif-'+ row.typeIcon +'" title="' + row.typeName + '"></span></h4>';
                    } 
                },{
                    // 1
                    data:null,
                    name: 'Typ',
                    searchable:false,
                    visible:false,
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                    return row.typeName;
                    } 
                },{   
                    // 2
                    data: null,
                    name: 'subjectName',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        if (row.subject_address_street == null){
                            return row.subjectName +`<br/><small class='fg-darkGrayBlue'><span class='mif-user'></span> `+ row.spravceList +`</small>`;
                        }else{
                            return row.subject_address_street +`<br/><small class='fg-darkGrayBlue'><span class='mif-user'></span> `+ row.spravceList +`</small>`;
                        }
                        
                    }
                },{   
                    // 3
                    data: null,
                    name: 'name',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    render:  function(data,type,row,meta){
                        return `<strong class=' pace-right fg-darkGrayBlue'>`+ row.name + ` (`+ row.repeat_interval +` `+ revizeGetUserFriendlyInterval(row.repeat_interval, row.repeat_unit)+`) </strong>`;
                    }
                },{
                    // 4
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
                    // 5
                    // Zavady
                    data: null,
                    name: 'state',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    //className: 'text-center',
                    render:  function(data,type,row,meta){
                        var unresolvedCount = 0;
                        
                            if (row.zavadaArray == null){
                                return '<div class="fg-green text-center"> <span class="mif-checkmark fg-green"></span> Bez závad</div>';
                            }else{
                                var out ='<div class="row">';
                                $.each(JSON.parse(row.zavadaArray), function(key,value) {
                                    if (value.type==1){
                                        if (value.unresolved>0){
                                            out +=  `<div class='cell ' title='Závady nebránící užívání'><h6 class='m-0 p-0 fg-orange text-bold'><span class='mif-warning'></span> <span class='fg-red'>`+ value.unresolved +`</span></h6></div>`    
                                            unresolvedCount=value.unresolved;
                                        }
                                    }
                                    if (value.type==2){
                                        if (value.unresolved>0){
                                            out +=  `<div class='cell text-bold' title='Závady bránící užívání'><h6 class='m-0 fg-orange text-bold p-0'><span class='mif-cancel fg-red'></span> <span class='fg-red'>`+ value.unresolved +`</span></h6></div>`
                                            unresolvedCount+=value.unresolved;
                                        }   
                                    }
                                }); 
                                if (unresolvedCount == 0){
                                    return '<div class="fg-green text-center"> <span class="mif-checkmark fg-green"></span> Bez závad</div>';
                                }
                                out += "</div>";
                                return '<span>'+ out +'</small>';
                            }
                        
                    }    
                },{ 
                    // 6
                    // Proces
                    data : null,
                    orderData: [15],
                    name : 'progress',
                    className: 'text-center',
                    sortable:true,
                    searchable:true,
                    render:  function(data,type,row,meta){
                        var progressValue =  Math.floor(100 * row.daysRemain / row.daysValid)
                        var progressColor = row.renew_alarm <= row.daysRemain ? "lime" : (row.daysRemain < 0  ? "red": "orange");
                        if (row.active==1){
                            var out = `<div>
                                        <div class='text-small'>
                                            <div class='place-left'><span class='mif-calendar fg-emerald'></span> `+ moment(row.validFrom).format('DD.MM.YYYY') + `</div> 
                                            <div class='place-right'><span class=' mif-calendar fg-crimson'></span> `+ moment(row.validTill).format('DD.MM.YYYY') +`</div>
                                        </div>`
                            out += `<div data-role="progress" data-type="buffer" data-cls-bar="bg-`+ progressColor +`" data-value="`+ progressValue +`" data-cls-back="bg-crimson" data-small="true"></div></div>`
                        }else{
                            out =`<div class='text-center fg-dark'>Již se neprovádí</div>`;
                        }
                       return out
                    } 
                },{
                    // 7
                    data:null,
                    name: 'Platnost Od',
                    searchable:false,
                    visible:false,
                    render:  function(data,type,row,meta){
                        return  moment(row.validFrom).format('DD.MM.YYYY');
                    } 
                },{
                    // 8
                    data:null,
                    name: 'Platnost Do',
                    searchable:false,
                    visible:false,
                    render:  function(data,type,row,meta){
                        return  moment(row.validTill).format('DD.MM.YYYY');
                    } 
                },{   
                    // 9
                    data: null,
                    name: 'lastUpdate',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        if (row.active==1){
                            if (row.renewArray!=null ){
                                renewArray =  JSON.parse(row.renewArray);
                                if (renewArray != null){
                                    
                                    return  `<a href="#" onclick="Fancybox.show([{src: 'ajax.php?action=revize_detail_note&id=`+ renewArray[0]["renewID"]  +`&source=list',type: 'ajax',width:'950', height:'100%'}]);">`+ moment(renewArray[0]["lastUpdate"]).format('DD.MM.YYYY')+`</a>`;
                                }
                            }else{
                                return '';
                            }
                        }else{
                            return '';
                        }
                    }  
                },{   
                    // 10
                    //Objednavka
                    data: null,
                    name: 'renew_order',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        var progressValue = Math.floor(100 * (row.daysRemain-row.renew_alarm) / row.daysValid);
                        var progressColor = row.renew_alarm+(row.renew_alarm/10) <= (row.daysRemain-row.renew_alarm) ? "lime" : (row.daysRemain < 7 ? "red": "orange");
                        if (row.active==1){
                            if (row.renewArray!=null ){
                                renewArray =  JSON.parse(row.renewArray);
                                if (renewArray != null){
                                    if (renewArray[0]["order_confirm_date"]==null){
                                        return "Neodesláno";
                                    }else{
                                        if (renewArray[0]["order_urgency_date"]==null){
                                            return moment(renewArray[0]["order_confirm_date"]).format('DD.MM.YYYY');
                                        }else{
                                            return moment(renewArray[0]["order_confirm_date"]).format('DD.MM.YYYY') + `<div class='fg-lightRed text-small' title='Urgence objednávky'><span class='mif-warning'></span>`+  moment(renewArray[0]["order_urgency_date"]).format('DD.MM.YYYY') +`</div>`;
                                        }
                                    }
                                }
                                
                            }else{
                                if (progressValue > 0){
                                    var out = `<div class='text-center '><div class='text-small'><span class='place-left'>`+ (row.daysRemain - row.renew_alarm) +` `+ revizeGetUserFriendlyInterval((row.daysRemain - row.renew_alarm),'D') +` do obnovy</span> </div>`
                                    out += `<div data-role="progress" data-type="buffer" data-cls-bar="bg-`+ progressColor +`"" data-value="`+ progressValue +`" data-cls-back="bg-gray" data-small="true"></div></div>`
                                    return out
                                }else{
                                    var out = `<div class='text-center fg-red'><div class='text-small'><span class='place-left'>`+ (row.daysRemain - row.renew_alarm)*(-1) +` `+ revizeGetUserFriendlyInterval((row.daysRemain - row.renew_alarm)*(-1),'D') +` po termínu</span> </div>`
                                    return out;                            
                                }
                            }
                        }else{
                            return '';
                        }
                    }
                   
                },{   
                    // 11
                    // Termin realizace
                    data: null,
                    name: 'renew_realize',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        if (row.active==1){
                            if (row.renewArray!=null ){
                                renewArray =  JSON.parse(row.renewArray);
                                if (renewArray != null || renewArray!= ""){
                                    return renewArray[0]["realize_date"]!=null ?  moment(renewArray[0]["realize_date"]).format('DD.MM.YYYY') : "";
                                }else{
                                    return "";
                                }
                            }else{
                                return "";
                            }
                        }else{
                            return '';
                        }
                    }
                },
                {   
                    // 12
                    data: null,
                    name: 'renew_doc',
                    searchable:true,
                    sortable:true,
                    visible:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        if (row.active==1){
                            if (row.renewArray!=null ){
                                renewArray =  JSON.parse(row.renewArray);
                                if (renewArray != null){
                                    return renewArray[0]['documentCount'] > 0 ? "<span class='mif-checkmark fg-green'></span>" : "";
                                }else{
                                    return "";
                                }
                            }else{
                                return "";
                            }
                        }else{
                            return '';
                        }
                    }
                },
                {
                    // 13
                    data: null,
                    name: 'Protokol XLS',
                    visible:false,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        if (row.renewArray!=null ){
                            renewArray =  JSON.parse(row.renewArray);
                            if (renewArray != null){
                                return renewArray[0]['documentCount'] > 0 ? "Ano" : "Ne";
                            }else{
                                return "";
                            }
                        }else{
                            return "";
                        }      
                    }
                },
                { 
                    // 14
                    // Akcni tlacitka
                    data:null,
                    sortable:false,
                    searchable:false,
                    render:  function(data,type,row,meta){
                        var extraIcons = "";

                        if (row.renewArray!=null ){
                            renewArray =  JSON.parse(row.renewArray);
                            if (renewArray != null){
                                    // Objednavka
                                    if (renewArray[0]["order_confirm_date"]==null){
                                            extraIcons += `<li class="bg-cyan"><a href="#" onclick="Fancybox.show([{src: 'form.php?action=revize_form_order_email&type=O&isUrgency=0&id=`+ row.renewID +`&source=list',type: 'iframe',width:'950', height:'100%'}]); $('.action-button').each(function(){$(this).removeClass('active');});" title="Odeslat Objednávku"><span class="mif-mail"></span></a></li>`;
                                    }else{
                                        // Mozna urgence pokud chybi termin realizace
                                        if (renewArray[0]["order_confirm_date"]!=null && renewArray[0]["realize_confirm_date"]==null ){
                                            extraIcons += `<li class="bg-red"><a href="#" onclick="Fancybox.show([{src: 'form.php?action=revize_form_order_email&type=O&isUrgency=1&id=`+ row.renewID +`&source=list',type: 'iframe',width:'950', height:'100%'}]); $('.action-button').each(function(){$(this).removeClass('active');});" title="Odeslat Urgenci"><span class="mif-mail"></span></a></li>` ;
                                        }
                                    }

                                    //Termin Realizace
                                     if (renewArray[0]["order_confirm_date"]!=null && renewArray[0]["realize_confirm_date"]==null ){
                                        extraIcons += `<li class="bg-orange"><a href="#" onclick="Fancybox.show([{src: 'form.php?action=revize_form_realize&type=O&isUrgency=1&id=`+ row.renewID +`&source=list',type: 'iframe',width:'500', height:'400'}]); $('.action-button').each(function(){$(this).removeClass('active');});" title="Nastavit termín realizace"><span class="mif-alarm"></span></a></li>` ;
                                     }

                                    extraIcons += `<li class="bg-blue"><a href="#" onclick="Fancybox.show([{src: 'form.php?action=revize_form_note&type=O&isUrgency=1&id=`+ row.renewID +`&source=list',type: 'iframe',width:'700', height:'400'}]); $('.action-button').each(function(){$(this).removeClass('active');});" title="Přidat poznámku"><span class="mif-pencil"></span></a></li>` ;


                            }else{

                            }
                        }else{

                        }      
                        return `<div class="multi-action m-0 p-0">
                                            <button class="action-button second rotate-minus bg-magenta fg-white" id="actionButton`+row.id+`" onclick="$('.action-button').each(function(){$(this).removeClass('active');}) ;  $(this).toggleClass('active'); setTimeout(function(){$('#actionButton`+row.id+`').removeClass('active');},10000);">
                                                <span class="icon"><span class="mif-flash-on"></span></span>
                                            </button>
                                            <ul class="actions drop-left">
                                                <li class="bg-darkCyan"><a href="#" onclick=" Fancybox.show([{src: 'ajax.php?action=revize_history_list&id=`+ row.relationship_id +`',type: 'ajax', preloader: 'true',width: '800',height : '400',autoSize: 'false',cache: false}]);$('.action-button').each(function(){$(this).removeClass('active');});" title="Zobrazit Historii"><span class="mif-history"></span></a></li>
                                               
                                               
                                                
                                                 
                                            `+ extraIcons +`
                                               
                                            
                                            </ul>
                                        </div>
                                    `;
                    }    
                },{
                    //15
                    data:null,
                    name: 'Platnost Y-m-d',
                    searchable:false,
                    visible:false,
                    render:  function(data,type,row,meta){
                        return  row.validTill;
                    } 
                }
        ]
        });


        $('#datatable  tbody').on( 'click', 'td', function () {
            var table = $("#datatable").DataTable();
            var cellIndex = table.cell(this).index();
            //console.log(cellIndex);
            if ( cellIndex.columnVisible<6){
                revizePreview(table.row(this).data().id);
            }
            //proces obnovy
            if ( cellIndex.columnVisible==6){
                //if (table.row(this).data().renewArray == null){
                //    renewStart(table.row(this).data().id);
                //}else{
                //    renewPreview(table.row(this).data().id);
                // }
                
               //Fancybox.show([{src: 'form.php?action=revize_form_renew&id='+table.row(this).data().id,type: 'iframe',width:'700', height:'100%'}]);
            }
        });



    });


</script>






</body>
</html>