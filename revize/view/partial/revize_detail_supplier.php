<?php
    $headerSize = "h2";
    $supplierSize = "h2";
    $contactSize = "h5";
    $margin = 3;
?>


<div class="border bd-darkCyan m-1 bg-white border-radius-10">
    <div class="bg-darkCobalt pt-1 pb-1 border-radius-10">
        <<?php echo $headerSize;?> class="text-light m-2 fg-white">  <span class="mif-cogs place-left mif-1x m-1 mr-2"></span>Dodavatel </<?php echo $headerSize;?>>
    </div>
    
    <div class="grid" style="height:10rem">
        <div class="row mr-3 ml-3 ">
            <div class="cell-lg-12 cell-md-12">
                <<?php echo $supplierSize;?> class="text-light m-0 p-0" style='white-space:nowrap;'><strong><?php echo $revize["supplierName"]?></strong></<?php echo $supplierSize;?>>
            </div>
        </div>
        <div class="row mr-3 ml-3 ">
            <div class="cell-12 m-0 p-0">
                <small class="fg-darkGray">Kontaktní osoba</small>
                <<?php echo $contactSize?> class="text-light m-0 p-0"><strong><?php echo $revize["contactName"]?></strong></<?php echo $contactSize?>>
            </div>
        </div>
        <div class="row ml-3">
            <div class="cell-lg-4 cell-md-12">
                <small class="fg-darkGray">Telefon</small>
                <<?php echo $contactSize?> class="text-light m-0 p-0"><strong><?php echo $revize["contactPhone"]?></strong></<?php echo $contactSize?>>
            </div>
            <div class="cell-lg-8 cell-md-12">
                <small class="fg-darkGray">Email</small>
                <<?php echo $contactSize?> class="text-light m-0 p-0"><strong><?php echo $revize["contactEmail"]?></strong></<?php echo $contactSize?>>
            </div>
        </div>
    </div>
</div>
           