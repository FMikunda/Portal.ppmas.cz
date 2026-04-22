<?php
$attachment    = PodatelnaSvjGetEmailAttachmentById($id);


?>


<div class="grid" style="min-width:800px !important;">
    <div class="row">
        <h2>Náhled přílohy</h2>
        <hr class="bg-dark"/>
    </div>
    <div class="row">
        <div class="cell">
                <?php
                if ($attachment){
                    if ($attachment["contentType"] =="application/octet-stream" || $attachment["contentType"] =="application/pdf"){
                       echo "<embed id='attPreview' src='getfile.php?action=podatelnasvj_getEmailAttachment&id=".$attachment["id"]."'  width='100%' height='600px'/>";
                    }else{
                       echo "<div class='h2 text-light mt-3 pt-1 text-center fg-gray'>Náhled neni k dispozici</div>";
                    }
                }else{
                    echo "  <div class=\"h1 text-light mt-10 pt-5 text-center fg-gray\"> Zvolte přílohu</div>
                            <div class=\"h3 text-light mt-5 text-center fg-gray\"> Zvolte přílohu v horní části</div>";
                }
                ?>
                
            </div>
        </div>
</div>



<form style="display:none" id="form_fancyform">
    <input type="hidden" name="id" value="<?php echo $attachment["id"];?>" id="form_activeButtonId"/>
    <input type="hidden" name="form_btnakce" value="update"/>
    <input type="hidden" name="action" value="podatelnasvj_updateAttachmentState"/>
    <input type="hidden" name="state" value="<?php echo $activeStav?>" id="form_activeButtonStav"/>
</form>
