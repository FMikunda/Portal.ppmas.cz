<?php

$email = PodatelnaSvjGetEmail($id);

?>
    <div class="row" style="width:800px !important">
        <h2 class="text-light m-0 p-0"><?php echo $email["subject"];?></h2>
    </div>
    <div class="row" style="border-bottom:1px #808080 solid; p-1porta">
        <div class="cell-md-6">
            Od : <span class="text-bold"><?php echo $email["senderEmail"];?></span>
        </div>
        <div class="cell-md-6 text-right-md debg" >
            <?php echo $email["receivedDateTime"];?>
        </div>
    </div>
    <div>
        <?php
            // Pokud email obsahuje PRE element, doplnt White space
            $text = file_get_contents($podatelnaSvj["emlPath"]."/".$email["emailHash"]);
            $text = str_replace("<pre>","<pre style=\"white-space:pre-wrap\">",$text);
            echo $text;
        ?>
    </div>


<?php


?>

