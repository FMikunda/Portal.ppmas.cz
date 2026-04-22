<?php
require_once("revize/func/func_revize.php");



$revizeSQL = "
Select 
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='R' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill < NOW() ) as 'propadle',
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='R' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill > NOW() AND r1.validTill < NOW()+INTERVAL 30 day ) as '30day',
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='R' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill > NOW() AND r1.validTill < NOW()+INTERVAL 90 day ) as '90day',
                (Select JSON_ARRAYAGG(JSON_OBJECT('type',failure_type,'unresolved',unresolved)) FROM (Select rz.failure_type, SUM(IF(resolved=0,1,0)) as 'unresolved' FROM revize_zavada rz WHERE rz.revize_id IN (Select r1.id from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='R' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1").")  group by rz.failure_type) as a) as 'failureArray'";


$servisSQL = "Select 
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='S' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill < NOW() ) as 'propadle',
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='S' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill > NOW() AND r1.validTill < NOW()+INTERVAL 30 day ) as '30day',
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='S' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill > NOW() AND r1.validTill < NOW()+INTERVAL 90 day ) as '90day',
                (Select JSON_ARRAYAGG(JSON_OBJECT('type',failure_type,'unresolved',unresolved)) FROM (Select rz.failure_type, SUM(IF(resolved=0,1,0)) as 'unresolved' FROM revize_zavada rz WHERE rz.revize_id IN (Select r1.id from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='S' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1").")  group by rz.failure_type) as a) as 'failureArray'";


$kalibraceSQL = "Select 
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='K' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill < NOW() ) as 'propadle',
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='K' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill > NOW() AND r1.validTill < NOW()+INTERVAL 90 day ) as '90day',
                (Select count(r1.id) from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='K' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1")." AND r1.validTill > NOW() AND r1.validTill < NOW()+INTERVAL 1 year ) as '1year',
                (Select JSON_ARRAYAGG(JSON_OBJECT('type',failure_type,'unresolved',unresolved)) FROM (Select rz.failure_type, SUM(IF(resolved=0,1,0)) as 'unresolved' FROM revize_zavada rz WHERE rz.revize_id IN (Select r1.id from revize r1 JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.type='K' WHERE r1.active=1 AND r1.isDraft=0 AND r1.replacedBy IS NULL ".limitSubjectView(Array("spravce"),"r1").")  group by rz.failure_type) as a) as 'failureArray'";

$revize = SQL_SelectRow(DBConnection->prepare($revizeSQL));
$servis = SQL_SelectRow(DBConnection->prepare($servisSQL));
$kalibrace = SQL_SelectRow(DBConnection->prepare($kalibraceSQL));

$revizeFailures     = json_decode($revize["failureArray"]);
$servisFailures     = json_decode($servis["failureArray"]);
$kalibraceFailures  = json_decode($kalibrace["failureArray"]);

function RevizeDashboardFailureParseJson($json){
    $json = json_decode($json);
    if (is_array($json)){
        if (sizeof($json)==0){
            echo "<h1 class='icon m-0 p-0 pb-4 text-bold fg-green'>0</h3>" ;
        }elseif (sizeof($json)==1){
            echo "<div class='row'>";
            foreach($json as $f){
                    $colorText = $f->unresolved == 0 ? "fg-green" : ($f->type==1 ? "fg-orange" : "fg-red");
                    $colorIcon = $f->type ==1 ? "fg-orange" : "fg-red";
                    $icon  = $f->type == 1 ? "mif-warning" : "mif-cancel";
                    
                    echo "<div class='cell m-0 p-0 text-center'><h3 class='icon m-0 p-0 pb-4  text-bold ".$colorText."'><span class='".$colorIcon." ".$icon."'></span> ".$f->unresolved."</h3></div>" ;
            }
            echo "</div>";
        }else{
            echo "<div class='row'>";
            foreach($json as $f){
               
                    $colorText = $f->unresolved == 0 ? "fg-green" : ($f->type==1 ? "fg-orange" : "fg-red");
                    $colorIcon = $f->type ==1 ? "fg-orange" : "fg-red";
                    $icon  = $f->type == 1 ? "mif-warning" : "mif-cancel";
                    $align = $f->type == 1 ? "text-center" : "text-center";
                    echo "<div class='cell ".$align." p-0 m-0'><h3 class='icon m-0 p-0 pb-4  text-bold ".$colorText."'><span class='".$colorIcon." ".$icon."'></span> ".$f->unresolved."</h3></div>" ;
                
            }
            echo "</div>";
        
        }
    }else{
       echo "<h1 class='icon m-0 p-0 pb-4 text-bold fg-green'>0</h3>" ;
    }
}


function PodatelnaSvjDashboardInvoiceByApprover(){
  $query = "SELECT count(i.id) FROM podatelna_svj_invoice i 
	JOIN podatelna_svj_invoice_stav ss ON ss.id=i.state AND ss.waitingForApprover=1 
    JOIN subject s ON s.subject_id=i.subject_id AND i.approver=s.invoice_approver ".limitSubjectView(Array("spravce"))."
        WHERE i.draftComplete=1 ";
  $sql = DBConnection->prepare($query);
  return SQL_SelectValue($sql,MYSQLI_ASSOC);      
}



If (@$_SESSION["role"]=="admin"){
    $revizeCellOffset = "";
}else{
    $revizeCellOffset = "offset-1";
}


?>


<div class="row">
    <div class="cell-3 text-center">
        <div class="bd-darkCyan  border border-size-2 bg-lighter border-radius-10" style="height:23rem; ">
            <h3 class="fg-cyan bg- p-3 m-0 text-bold"><span class="mif-apps"></span> Revize</h3>
            <hr class="bg-darkCyan m-0  ml-2 mr-2 p-0 mb-2"/>
            <div class="row">
                <div class="cell-5 offset-1">
                    <a href='revize/list.php?overdue=1&R=1' style="text-decoration:none; ">
                     <div class="bd-red fg-lightCrimson  border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(206, 53, 44,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $revize["propadle"];?></h1>
                        <span class="text- text-center text-bold">Propadlé</span>
                    </div>
                    </a>
                </div>
                <div class="cell-5">
                    <a href='revize/list.php?expire30d=1&R=1' style="text-decoration:none; ">
                    <div class="bd-orange fg-orange border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(250, 104, 0,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $revize["30day"];?></h1>
                        <span class="text- text-center text-bold">Konec&lt;1 měsíc</span>
                    </div></a>
                </div>
            </div>
            <div class="row">
                <div class="cell-5 offset-1">
                    <a href='revize/list.php?expire90d=1&R=1' style="text-decoration:none; ">
                    <div class="bd-amber fg-amber border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(240, 163, 10,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $revize["90day"];?></h1>
                        <span class="text- text-center text-bold">Konec&lt;3 měsíce</span>
                    </div>
                    </a>
                </div>
                <div class="cell-5">
                <a href='revize/list.php?failureOnly=1&R=1' style="text-decoration:none; ">    
                <div class="bd-darkGray fg-dark border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(70, 70, 70, 0.1)">
                    
                    <div >
                        <?php RevizeDashboardFailureParseJson($revize["failureArray"]); ?>
                    </div>
                        <span class="text- text-center text-bold">Závady</span>
                    </div>
                </div></a>
            </div>
            
        </div>
    </div>

    <div class="cell-3 <?php echo $revizeCellOffset;?> text-center">
        <div class="bd-darkIndigo  border border-size-2 bg-lighter border-radius-10" style="height:23rem; ">
            <h3 class="fg-indigo text-bold p-3 m-0"><span class="mif-apps"></span> Servis</h3>
            <hr class="bg-darkIndigo m-0  ml-2 mr-2 p-0 mb-2"/>
            <div class="row">
                <div class="cell-5 offset-1 ">
                    <a href='revize/list.php?overdue=1&S=1' style="text-decoration:none; ">
                      <div class="bd-red fg-lightCrimson  border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(206, 53, 44,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $servis["propadle"];?></h1>
                        <span class="text- text-center text-bold">Propadlé</span>
                    </div>
                    </a>
                </div>
                <div class="cell-5">
                    <a href='revize/list.php?expire30d=1&S=1' style="text-decoration:none; ">
                    <div class="bd-orange fg-orange border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(250, 104, 0,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $servis["30day"];?></h1>
                        <span class="text- text-center text-bold">Konec&lt;1 měsíc</span>
                    </div></a>
                </div>
            </div>
            <div class="row">
                <div class="cell-5 offset-1">
                    <a href='revize/list.php?expire90d=1&S=1' style="text-decoration:none; ">
                    <div class="bd-amber fg-amber border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(240, 163, 10,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $servis["90day"];?></h1>
                        <span class="text- text-center text-bold">Konec&lt;3 měsíce</span>
                    </div>
                    </a>
                </div>
                <div class="cell-5">
                <a href='revize/list.php?failureOnly=1&S=1' style="text-decoration:none; ">    
                <div class="bd-darkGray fg-dark border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(70, 70, 70, 0.1)">
                    
                    <div >
                        <?php RevizeDashboardFailureParseJson($servis["failureArray"]); ?>
                    </div>
                        <span class="text- text-center text-bold">Závady</span>
                    </div>
                </div></a>
            </div>
            
        </div>
    </div>

  <div class="cell-3 <?php echo $revizeCellOffset;?> text-center">
        <div class="bd-darkViolet  border border-size-2 bg-lighter border-radius-10" style="height:23rem; ">
            <h3 class="fg-violet  text-bold p-3 m-0"><span class="mif-apps"></span> Kalibrace</h3>
            <hr class="bg-darkViolet m-0  ml-2 mr-2 p-0 mb-2"/>
            <div class="row">
                <div class="cell-5 offset-1 ">
                    <a href='revize/list.php?overdue=1&K=1' style="text-decoration:none; ">
                      <div class="bd-red fg-lightCrimson  border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(206, 53, 44,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $kalibrace["propadle"];?></h1>
                        <span class="text- text-center text-bold">Propadlé</span>
                    </div>
                    </a>
                </div>
                <div class="cell-5">
                    <a href='revize/list.php?expire30d=1&K=1' style="text-decoration:none; ">
                    <div class="bd-orange fg-orange border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(250, 104, 0,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $kalibrace["90day"];?></h1>
                        <span class="text- text-center text-bold">Konec&lt;3 měsíce</span>
                    </div></a>
                </div>
            </div>
            <div class="row">
                <div class="cell-5 offset-1">
                    <a href='revize/list.php?expire1y=1&K=1' style="text-decoration:none; ">
                    <div class="bd-amber fg-amber border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(240, 163, 10,0.1)">
                        <h1 class="icon m-0 p-0 pb-4 text-bold"><?php echo $kalibrace["1year"];?></h1>
                        <span class="text- text-center text-bold">Konec&lt;1 rok</span>
                    </div>
                    </a>
                </div>
                <div class="cell-5">
                <a href='revize/list.php?failureOnly=1&K=1' style="text-decoration:none; ">    
                <div class="bd-darkGray fg-dark border border-radius-10 border-size-3 text-center pt-4" data-role-tile="" style="width:100%; height:130px; background-color:rgba(70, 70, 70, 0.1)">
                    
                    <div >
                        <?php RevizeDashboardFailureParseJson($kalibrace["failureArray"]); ?>
                    </div>
                        <span class="text- text-center text-bold">Závady</span>
                    </div>
                </div></a>
            </div>
            
        </div>
    </div>
  
<?php 
    if (@$_SESSION["role"]=="admin"){

        echo "<div class='cell-3 text-center'>";
        echo "<div class='bd-red  border border-size-2 bg-lighter border-radius-10' style='height:23rem; '>
                <h3 class='fg-red  text-bold p-3 m-0'><span class='mif-warning'></span> Propadlé podle správce</h3>
                <hr class='bg-red m-0  ml-2 mr-2 p-0 mb-2'/>
                <div class=' m-2 pr-3'style='height:18rem; overflow:auto'>";
               
          $revize_overdue = RevizeGetOverduePerSpravce();
          if ($revize_overdue){
            foreach($revize_overdue as $k=>$v){
              $color = $v["pocet"]==0 ? "lime" : ($v["pocet"]<5 ? "orange" : "red");
              echo "
                <a href='revize/list.php?overdue=1&spravce_id=".$v["spravce_id"]."' style='color:inherit' title='Zobrazit detaily'>
                  <div class=\"mt-6\">
                    <div class=\"clear\">
                        <div class=\"place-left\">".$v["displayName"]."</div>
                        <div class=\"place-right\"><strong>".$v["pocet"]."</strong></div>
                    </div>
                    <div data-role=\"progress\" data-value=\"".$v["pocet"]."\" data-cls-bar=\"bg-".$color."\"></div>
                </div></a>
              ";
            }
          }
          echo "</div>";
        echo "</div>";
        echo "</div>";
    }
?>




</div>


<div class="row mt-10 pt-10 bd-lightGray  border-size-2 border-top">
    

    <div class="cell-3 text-center">
        <div class="bd-darkMagenta p-2 border border-size-2 bg-lighter border-radius-10" style="height:16rem">
            <h3 class="fg-magenta text-bold"><span class="mif-apps"></span> Podatelna SVJ</h3>
            <hr class="bg-darkMagenta"/>
            <table class='table compact m-0 p-0'>

            <?php

            $invoicesForApproval = PodatelnaSvjDashboardInvoiceByApprover();
            ?>
                <tr>
                    <td class='text-right fg-cyan' width='70%'><h5 class='m-0 p-0'><a href='podatelnasvj/processdraft.php' class='fg-cyan' style='text-decoration:none'>Faktury ke schválení</a></h5></td>
                    <td><h4 class='text-left m-0 p-0 ml-3 fg-cyan text-bold'><a href='podatelnasvj/processdraft.php' class='fg-cyan' style='text-decoration:none'><?php echo $invoicesForApproval ?></a></h4></td>
                </tr>
                <?php
                    $invoices = PodatelnaSvjDashboardInvoicesByState("main", $_SESSION["user_id"]);
                    if ($invoices){
                        foreach($invoices as $k=>$v){
                        echo "
                        <tr>
                            <td class='text-right fg-".$v["stavColor"]."' width='70%'><h5 class='m-0 p-0'><a href='podatelnasvj/invoices.php?state=".$v["id"]."|".$v["stavName"]."&approver=".$_SESSION["user_id"]."|".$_SESSION["displayName"]."' class='fg-".$v["stavColor"]."' style='text-decoration:none'>".$v["stavName"]."</a></h5></td>
                            <td><h4 class='text-left m-0 p-0 ml-3 fg-crimson text-bold'><a href='podatelnasvj/invoices.php?state=".$v["id"]."|".$v["stavName"]."&approver=".$_SESSION["user_id"]."|".$_SESSION["displayName"]."' class='fg-".$v["stavColor"]."' style='text-decoration:none'>".$v["pocet"]."</a></h4></td>
                        </tr>
                        ";
                        }
                    }
                
                ?>
            </table>
        </div>
    </div>

</div>





<div style="display:none">
<?php 
echo limitSubjectView(Array("spravce"),"r1");

echo $revizeSQL;

echo $kalibraceSQL;

echo $kalibraceSQL;



?>



</div>
</div>