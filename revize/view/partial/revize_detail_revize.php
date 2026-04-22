<?php 
$color = $revize["supplier_confirm_date"]=="" ? "grey" : "darkAmber";
$allowEdit = ($allowEdit==1 && $revize["supplier_confirm_date"]!="") ? true : false;

$progressColor = $revize["renew_alarm"] < $revize["daysRemain"] ? "lime" : ($revize["daysRemain"] < 7 ? "crimson": "orange");
$progressValue =  $revize["daysValid"]==0 ? 0 : floor(100 * $revize["daysRemain"] / $revize["daysValid"]);
$background = $progressColor == "crimson" ? "crimson" : "grey";
?>


<div class="border bd-<?php echo $progressColor;?> m-1 bg-white border-radius-10">
    <div class="bg-<?php echo $progressColor;?> pt-1 pb-1 border-radius-10">
        <h2 class="text-light m-2 fg-white">Stav</h2>
    </div>
    <div class="grid" style="height:10rem">
      
        <div class="row mr-3 ml-3">
            <div class="cell ml-5 mr-5">
                <table class='table compact'>
                    <tr>
                        <td align='left'> <small>Platnost Od:</small><h4 class='m-0 p-0'><?php echo DateTime::createFromFormat("Y-m-d", $revize["validFrom"])->format("d.m.Y") ?></h4></td>
                        <td align='right'><small>Platnost Do:</small><h4 class='m-0 p-0'><?php echo DateTime::createFromFormat("Y-m-d", $revize["validTill"])->format("d.m.Y") ?></h4></td>
                    </tr>
                </table>
            <?php 

                echo "  <div title='Zbýva: ".revizeGetUserFriendlyInterval($revize["daysRemain"],'D')." z ".$revize["daysValid"]."'>
                            
                            <div data-role='progress' style='height:30px' data-type='' data-cls-bar='bg-".$progressColor."' data-value='".$progressValue."' data-cls-back='bg-".$background."' data-small='false'></div>
                        </div>";
            ?>
            </div>
        </div>
        <div class="row">
           <?php echo "<div class='cell text-center'>Zbýva: ".revizeGetUserFriendlyInterval($revize["daysRemain"],'D')." z ".$revize["daysValid"]."</div>";?>
        </div>
       
                  
      
    </div>
</div>