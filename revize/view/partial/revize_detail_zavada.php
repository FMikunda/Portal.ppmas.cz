<div class="border bd-darkCobalt m-1 bg-white  border-radius-10">
    <div class="bg-darkCobalt pt-1 pb-1  border-radius-10">
        <h2 class="text-light m-2 fg-white">Závady
            <?php
                 //if (securityCheckRoleAccess(Array("spravce")) && (($source=="revize" && $revize["renewID"]=="") || $source=="review") ){
                 if (securityCheckRoleAccess(Array("spravce")) && $revize["active"]==1){
            ?>
            <small class="mif-plus m-1 fg-white place-right" style='cursor:pointer' onClick="Fancybox.show([{src: 'form.php?action=revize_form_zavada_add&id=<?php echo @$revize["id"]?>&source=<?php echo $failureSource;?>&remove=1',type: 'iframe',width:'700', height:'500'}]);"></small>
            <?php
                }
            ?>
        </h2>
    </div>
     <div class="row" style="height:10rem">
        <div class="cell" style="height:9rem; overflow:auto" id="<?php echo $failureListID?>">
            <?php
                $remove = 1;
                $source = $failureSource;
                require_once("view/partial/revize_zavada_list.php");
            ?>
        </div>
    </div>
    
   
            
   
</div>