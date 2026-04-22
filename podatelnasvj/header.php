 <!-- Required meta tags -->
   <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<!-- Metro UI -->
    <link rel="stylesheet" href="<?php echo  $podatelnaSvj["urlPath"]?>/css/metro.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaSvj["urlPath"]?>/css/icons.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaSvj["urlPath"]?>/css/fancybox.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaSvj["urlPath"]?>/css/datatables.min.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaSvj["urlPath"]?>/css/select2.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaSvj["urlPath"]?>/css/jquery-ui.min.css">
    
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/metro.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/fancybox.umd.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/jquery-3.7.0.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/datatables.min.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/select2.full.min.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/jquery.formatCurrency-1.4.0.min.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/podatelnasvj.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlRootPath"]?>/js/shared.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/jquery-ui.min.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/moment.js"></script>
    <script src="<?php echo  $podatelnaSvj["urlPath"]?>/js/upload.js"></script>
    



    <script>

      console.log(window.screen.availHeight);
      console.log(window.screen.availWidth);

      var url = "savedata.php?action=saveResolution&width="+window.screen.availWidth
      var response = AjaxLoad(url,'json');

    </script>
