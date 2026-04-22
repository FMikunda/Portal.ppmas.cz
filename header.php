 <!-- Required meta tags -->
 <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<!-- Metro UI -->
    <link rel="stylesheet" href="<?php echo  $portal["urlPath"]?>/css/metro.css">
    <link rel="stylesheet" href="<?php echo  $portal["urlPath"]?>/css/icons.css">
    <link rel="stylesheet" href="<?php echo  $portal["urlPath"]?>/css/fancybox.css">
    <link rel="stylesheet" href="<?php echo  $portal["urlPath"]?>/css/datatables.min.css">
    <link rel="stylesheet" href="<?php echo  $portal["urlPath"]?>/css/select2.css">
    <link rel="stylesheet" href="<?php echo  $portal["urlPath"]?>/css/jquery-ui.min.css">

    <script src="<?php echo  $portal["urlPath"]?>/js/metro.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/fancybox.umd.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/jquery-3.7.0.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/datatables.min.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/select2.full.min.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/jquery.formatCurrency-1.4.0.min.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/jquery-ui.min.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/admin.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/shared.js"></script>
    <script src="<?php echo  $portal["urlPath"]?>/js/moment.js"></script>

    <style>
        /* Color for Tabs /admin subject edit */
        .active {
             background-color: #647800 !important;
             color:#ffffff !important;
        }

    </style>




<script>
        /* Shared functions */


function AjaxLoad(url,type){
    var result = "";
		$.ajax({
		url     :url,
		type    :'GET',
		dataType: type,
		async:false,
		success : function(data){
			result =  data; /* return data: Array(result = true/false ,message = text)*/
		}
	});
	return result;
}

function AjaxSubmitForm(url,formData,returnType){
		var result = "";
		$.ajax({
		url     :url,
		type    :'POST',
        data    : formData,
		dataType: returnType,
		async:false,
		success : function(data){
			result =  data;
		}
	});
	return result;
}


    </script>