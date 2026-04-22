<?php
    $headerSize = "h6";
    $supplierSize = "H6";
    $contactSize = "H6";
    $allowEdit = true;
    $margin=1;
?>


<div class="border bd-darkRed m-1 bg-white border-radius-10">
    <div class="bg-darkRed pt-1 pb-1 border-radius-10">
        <<?php echo $headerSize;?> class="text-light m-2 fg-white">  <span class="mif-cogs place-left mif-1x m-1 mr-2"></span>Dodavatel 
            <?php 
            if ($allowEdit==true){?>
            <small class="mif-pencil fg-white pl-2 m-1 fg-white place-right" style='cursor:pointer' onClick="Fancybox.show([{src: 'form.php?action=revize_form_supplier&id=<?php echo $renew["id"];?>&source=revizeDetail',type: 'iframe',width:700, height:'100%'}]); "></small>
            <?php } ?>
        </<?php echo $headerSize;?>>
    </div>
    
    <div class="grid" style="height:10rem">
        <div class="row mr-3 ml-3 ">
            <div class="cell-lg-12 cell-md-12">
                <<?php echo $supplierSize;?> class="text-light m-0 p-0" style='white-space:nowrap;'><strong><?php echo $renew["supplierName"]?></strong></<?php echo $supplierSize;?>>
            </div>
        </div>
        <div class="row mr-3 ml-3 ">
            <div class="cell-12 m-0 p-0">
                <small class="fg-darkGray">Kontaktní osoba</small>
                 <address>
                    <strong><?php echo $renew["contactName"]?></strong><br>
                        <?php echo $renew["contactPhone"]?><br>
                    <?php echo $renew["contactEmail"]?><br>
                </address>
            </div>
        </div>
    </div>
</div>
           