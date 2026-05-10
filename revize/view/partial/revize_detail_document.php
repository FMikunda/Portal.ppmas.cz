<?php
if (@$documentSource == "revize"){
    $headerSize = "h2";
    $supplierSize = "h2";
    $contactSize = "h5";
    $allowEdit = false;
    $margin = 3;
    $height = 10;
    $remove=0;
    $color = "darkCobalt";
    $id = $revize["id"];
    $subject_id = $revize["subject_id"];
}elseif($documentSource=="history"){
    $headerSize = "h4";
    $supplierSize = "h4";
    $contactSize = "h6";
    $allowEdit = false;
    $margin = 2;
    $height = 15;
    $remove=0;
    $color = "darkCobalt";
    $id = $revize["id"];
    $subject_id = $revize["subject_id"];
}else{
    $headerSize = "h6";
    $supplierSize = "H6";
    $contactSize = "H6";
    $allowEdit = true;
    $margin=2;
    $height=10;
    $color = "darkRed";
    $id = $renew["id"];
    $subject_id = $renew["subject_id"];
    $remove =1 ;
}


?>



<div class="border bd-<?php echo $color?> m-1 bg-white  border-radius-10">
    <div class="bg-<?php echo $color?> pt-1 pb-1  border-radius-10"> 
        <<?php echo $headerSize?> class="text-light m-<?php echo $margin?> fg-white">Dokumenty
            <?php
                if (securityCheckRoleAccessForSubject(Array("spravce"),Array($subject_id)) && $documentSource!="history" && ((IsSet($revize) && $revize["active"]==1) || !IsSet($revize))){
            ?>
                <small class="mif-plus m-1 fg-white place-right" style='cursor:pointer' onClick="Fancybox.show([{src: 'form.php?action=revize_upload_attachment&remove=1&id=<?php echo $id;?>&source=<?php echo $documentSource?>',type: 'ajax',preloader: 'true',cache: false,}]);"></small>
            <?php
                }
            ?>
            <?php 
            if ($allowEdit && $renew["realize_date"]!=""){?>
                <?php if (securityCheckRoleAccess(Array())){ ?><small class="mif-warning fg-crimson bg-orange m-1 mr-4 fg-white place-right" title='Odeslat urgenci' style='cursor:pointer' onclick="Fancybox.show([{src: 'form.php?action=revize_email_single&type=P&id=<?php echo $renew['id'];?>&source=revizeDetail',type: 'iframe',width:'1300', height:'100%'}]);"></small><?php } ?>
            <?php } ?>
        </<?php echo $headerSize?>>
    </div>
    
    <div class="grid" style="height:<?php echo $height?>rem">
        <div class="row"  style="height:<?php echo ($height-1);?>rem; overflow:auto">
            <div class="cell" id="<?php echo $documentListID;?>">
                <?php
                    require("view/partial/revize_document_list.php");
                ?>
            </div>
        </div>
    </div>
</div>