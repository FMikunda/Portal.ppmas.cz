<?php



?>



    <div class="bg- pt-1 pb-1"> 
        <h2 class="text-light m-2 fg-darkRed">Seznam Dokumentů</h2>
        <hr class="bg-darkRed"/>
    </div>
    
    <div class="grid" style="height:10rem">
        <div class="row"  style="height:8rem; overflow:auto">
            <div class="cell" id="smlouva_document_list">
                <?php
                    require("view/partial/smlouva_document_list.php");
                ?>
            </div>
        </div>
    </div>
