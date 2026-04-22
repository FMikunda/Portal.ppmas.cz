<?php 

$email = RevizeGetEmailbyId($id,$type);

?>

<div class="grid" style="min-width:800px !important">
   
        <div class="row border-bottom bd-gray">
            <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Náhled emailu </h2></div>
            <hr class="bg-darkGray"/>
        </div>
        <div class="row" >
            <div class="cell-2 text-right">Komu : </div>
            <div class="cell-10"><?php echo $email["toRecipients"];?></div>
        </div>
        <div class="row" style="">
            <div class="cell-2 text-right">Kopie:</div>
            <div class="cell-10"><?php echo $email["ccRecipients"];?></div>
        </div>
        <div class="row">
            <div class="cell-2 text-right ">Předmět:</div>
            <div class="cell-10"><?php echo $email["subject"];?></div>
        </div>
        <div class="row">
            <div class="cell-2 text-right ">Vytvořeno:</div>
            <div class="cell-10"><?php echo DateTime::createFromFormat("Y-m-d H:i:s", $email["created"])->format("d.m.Y H:i:s") ?></div>
        </div>
          <div class="row" style="border-bottom:1px #808080 solid; p-1">
            <div class="cell-2 text-right ">Status:</div>
            <div class="cell-10"><?php echo $type=="received" ? "Doručeno" : $email["status"] ?></div>
        </div>
        <div class="row" >
            <div class="cell">
                 <h4 class="mt-3 mb-0 p-0">Text Emailu:</h4>
            </div>
        </div>
        <div class="row"  style="border-top:1px #808080 solid; p-1">
            <div class="cell">
                <pre>
<?php
if ($type!="sent"){
// Pokud email obsahuje PRE element, doplnt White space
$text = file_get_contents($config["emlPath"]."/".$email["emailHash"]);
$text = str_replace("<pre>","<pre style=\"white-space:pre-wrap\">",$text);
echo $text;
}else{
echo $email["messageBody"];
}
?>
                </pre>
            </div>
        </div>
</div>
