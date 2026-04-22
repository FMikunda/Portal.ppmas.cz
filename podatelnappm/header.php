 <!-- Required meta tags -->
   <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<!-- Metro UI -->
    <link rel="stylesheet" href="<?php echo  $podatelnaPPM["urlPath"]?>/css/metro.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaPPM["urlPath"]?>/css/icons.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaPPM["urlPath"]?>/css/fancybox.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaPPM["urlPath"]?>/css/datatables.min.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaPPM["urlPath"]?>/css/select2.css">
    <link rel="stylesheet" href="<?php echo  $podatelnaPPM["urlPath"]?>/css/jquery-ui.min.css">
    
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/metro.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/fancybox.umd.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/jquery-3.7.0.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/datatables.min.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/select2.full.min.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/jquery.formatCurrency-1.4.0.min.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlPath"]?>/js/podatelnappm.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/jquery-ui.min.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/moment.js"></script>
    <script src="<?php echo  $podatelnaPPM["urlRootPath"]?>/js/upload.js"></script>
    



    <script>

      console.log(window.screen.availHeight);
      console.log(window.screen.availWidth);

      var url = "savedata.php?action=saveResolution&width="+window.screen.availWidth
      var response = AjaxLoad(url,'json');

    </script>
