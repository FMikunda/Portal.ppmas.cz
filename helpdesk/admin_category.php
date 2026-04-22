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
        <h1 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-cog fg-<?php echo $config["darkColor"]?>"></span> Administrace kategorií</h1>
    </div>
    <div class="cell-7 ">
        <div class='container-fluid'>
            <div id="filterButtons" class='row flex-justify-end  mt-3' >
              
                    <div class='cell-8 '>
                        <div class="row flex-justify-start">
                            <!-- Filter buttons removed for categories -->
                        </div>
                    </div>
                    <div class='cell-4 '>
                        <button class="button bg-green fg-white" onclick="Fancybox.show([{src: 'form.php?action=admin_add_category', type: 'iframe', preloader: 'true', width: '600', height: '400', autoSize: 'false', cache: false}]);">
                            <span class="mif-plus"></span> Přidat kategorii
                        </button>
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
                <th width="50">ID</th>    
                <th width="300">Název kategorie</th>    
                <th width="100">Status</th>    
                <th width="150">Primární role</th>    
                <th width="100">Akce</th>
            </tr>
        </thead>
        <tbody>
           
        </tbody>
    </table>
    </div>
</div>

<form style="display:none" id="admin_delete_category" method="POST" action="savedata.php">
    <input type="hidden" name="action" value="admin_delete_category"/>
    <input type="hidden" name="id" id="category_id" value=""/>
    <input type="hidden" name="source" value="table"/>
</form>


<script>
    $(document).ready(function(){
        
        new DataTable('#datatable', {
            fixedHeader: true,
            ajax: 'json/json.php?action=listCategories',
            lengthMenu: [15,25,50,75,100,{ label: 'Všechno', value: -1 }],
            dom: '<"mt-1 place-left "l><"#filtertagsPlaceholder" " place-left"><"mt-1 place-right "f><"#filterselects">t<"mt-1 place-left "i><"mt-1 place-right"p>',
            initComplete : function(settings,json){
                $("#filtertagsPlaceholder").after("<div id='filterbar' class='m-2 bg-lighter place-left'></div>");
                $("#filtertags").appendTo("#filtertagsPlaceholder").show();

        } ,
        columns: [
                {
                    data: 'category_id',
                    name: 'category_id',
                    className: 'text-center'
                },{
                    data: 'category_name',
                    name: 'category_name',
                    className: 'text-left'
                },{
                    data: null,
                    name: 'active',
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                        return row.active == 1 ? '<span class="mif-checkmark fg-green mif-2x"></span>' : '<span class="mif-cross fg-red mif-2x"></span>';
                    }
                },{
                    data: 'primary_user_role',
                    name: 'primary_user_role',
                    className: 'text-left'
                },{
                    data: null,
                    sortable: false,
                    searchable: false,
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                        return `<button class="button bg-cyan fg-white" title="Upravit kategorii" onclick="Fancybox.show([{src: 'form.php?action=admin_edit_category&id=` + row.category_id + `', type: 'iframe', preloader: 'true', width: '600', height: '400', autoSize: 'false', cache: false}]);"><span class="mif-pencil"></span></button> 
                                <button class="button bg-red fg-white" title="Smazat kategorii" onclick="deleteCategory(` + row.category_id + `, '` + row.category_name.replace(/'/g, "\\'") + `')"><span class="mif-bin"></span></button>`;
                    }
                }
            ]
        });
    });

    function deleteCategory(categoryId, categoryName) {
        Metro.dialog.create({
            clsTitle: "bg-red fg-white",
            width: '500px',
            title: 'Potvrzení smazání',
            content: '<div class="row"><div class="cell"><h5>Skutečně chcete odstranit kategorii <strong>' + categoryName + '</strong>?</h5></div></div><p style="color: red;">Akci nelze vrátit zpět</p>',
            actions: [
                {
                    caption: 'Smazat kategorii',
                    cls: 'js-dialog-close bg-red fg-white text-bold',
                    onclick: function(){
                        $("#category_id").val(categoryId);
                        HelpdeskSaveData('admin_delete_category');
                    }
                },
                {
                    caption: 'Zrušit',
                    cls: 'ml-10 js-dialog-close bg-green fg-white',
                    onclick: function(){
                        // Nothing to do, just close
                    }
                }
            ]
        });
    }
</script>

</body>
</html>