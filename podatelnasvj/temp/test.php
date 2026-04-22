<?php
$amount = "68.224,00";
    if (strpos($amount,".") && strpos($amount,",")){
        echo "a";
    $invoiceTotal = str_replace(".","",$amount);
}else{
    $invoiceTotal = $amount;
}

echo $invoiceTotal;


?>