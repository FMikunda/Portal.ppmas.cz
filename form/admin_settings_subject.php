<?php


$header     = "Nastavení objektu";
$users      = getListAllUsers();
$roles      = getRoles(0); //ne-globalni
$userRoles  = getRolesByUserForSubject($id);
$subject    = getSubjectSimple($id);
?>

<div class="row">
    <div class="cell" style="width:1200px !important">
        <!--<h2><?php echo @$header ;?></h2>-->
        <h2 class="text-light fg-dark m-0 p-0 mb-5"><?php echo $subject["address_street"]?></h2>
    </div>
</div>

<hr class="bd-red bg-dark fg-red"/>

<ul data-role="tabs" data-expand="md" data-expand-point="sm"  data-tabs-type="" class="">
    <li><a href="#aclppm">Nastavení práv PPM</a></li>
    <li><a href="#basic">Základní nastavení</a></li>    
    <li><a href="#svj">Nastavení výboru</a></li>
</ul>
<div class="border border-size-2 bd-gray p-2">
    
    <div id="aclppm" class="m-2">
        <div class="row">
            <div class="cell-3 border-right border-size-2 bd-gray">
                <ul data-role="tabs" data-tabs-position="vertical">
                    <?php
                        foreach($roles as $k=>$v){
                            echo "<li class='text-left'><a href='#".$v["role_id"]."' >".$v["name"]."</a>
                            </li>\n";
                        }
                    ?>
                </ul>
            </div>
            <div class="cell-9 ">
                <form id="ppmForm" style="width:1200px;">
                    <input type="hidden" name="action" value="subjectPPMPermissions"/>
                    <input type="hidden" name="mode" value="<?php echo @$_GET["mode"]?>"/>
                    <input type="hidden" name="id" value="<?php echo @$_GET["id"]?>"/>

                    <?php
                        foreach($roles as $k =>$role){
                            echo "<input type='hidden' name='".$role["role_id"]."' id='form-".$role["role_id"]."' value='".(array_key_exists($role["role_id"],$userRoles) ? implode(",",$userRoles[($role["role_id"])]) : "")."'/>";
                        }

                        foreach($roles as $k =>$role){
                            echo "<div id='".$role["role_id"]."' class=''>\n";
                                echo "<div class='row'>\n";
                                    echo "<div class='cell-5 border-right bd-gray text-center'>\n";
                                        echo "<h3 class='text-light fg-green'>Aktivní uživatelé</h2>\n";
                                        echo "<select size='8' style='width:50%'  id='".$role["role_id"]."-active'>";
                                        if (array_key_exists($role["role_id"],$userRoles)){
                                            foreach($users as $userId=>$userName){
                                                echo  in_array($userId,$userRoles[($role["role_id"])]) ? "<OPTION value='".$userId."' data-role='".$role["role_id"]."' data-move-to='inactive'>".$userName."</OPTION>" : "";
                                            }
                                        }
                                        echo "</select>";
                                    echo "</div>\n";
                                    echo "<div class='cell-5 text-center'>\n";
                                        echo "<h3 class='text-light fg-orange'>Ostatní uživatelé</h2>\n";
                                        echo "<select size='8' style='width:50%'  id='".$role["role_id"]."-inactive'>";
                                        if (array_key_exists($role["role_id"],$userRoles)){
                                            foreach($users as $userId=>$userName){
                                                echo  !in_array($userId,$userRoles[($role["role_id"])]) ? "<OPTION value='".$userId."' data-role='".$role["role_id"]."' data-move-to='active'>".$userName."</OPTION>" : "";
                                            }
                                        }else{
                                            foreach($users as $userId=>$userName){
                                                echo   "<OPTION value='".$userId."' data-role='".$role["role_id"]."' data-move-to='active'>".$userName."</OPTION>" ;
                                            }
                                        }
                                        echo "</select>";
                                    echo "</div>\n";
                                echo "</div>\n";
                            echo "</div>\n";
                        }
                    ?>
                </form>
                
            </div>
        </div>
        <div class="row">
            <div class="cell text-right  border-top border-size-2 bd-gray m-2">
            <button class='button large primary' onclick='return submitPPMForm("ppmForm");'>Uložit oprávnění</button>
            </div>
        </div>
    </div>
    
    <div id="basic">
            <form id="basicForm" style="width:1200px;">
                <input type="hidden" name="action" value="subjectPPMBasics"/>
                <input type="hidden" name="mode" value="<?php echo @$_GET["mode"]?>"/>
                <input type="hidden" name="id" id="form_id" value="<?php echo @$_GET["id"]?>"/>
        <div class="row">
            <div class="cell-4 debug">
                <h6>Fakturace</h6>
                <div> Schvalovatel PPM</div>
                <SELECT autocomplete='off' data-type="sele2ct2" name="invoice_approver" id="form_invoice_approver" style='width:98%'>";
                <?php echo selectSubjectUsersByRole($id,"spravce",$subject["invoice_approver"]); ?>
                </SELECT>
                <div> Počet hlasů výboru ke schválení</div>
                <SELECT autocomplete='off' data-type="selec2t2" name="invoice_approve_limit" id="form_invoice_approve_limit" style='width:98%'>";
                        <?php
                        $x=0;
                            for($x=0;$x<=5;$x++){
                                $selected = $x==$subject["invoice_approve_limit"] ? "SELECTED" : "";
                                echo "<OPTION value=\"".$x."\" ".$selected.">".$x."</OPTION>\n";
                            }
                        ?>
                </SELECT>
            </div>

        </div>
        <div class="row">
            <div class="cell text-right  border-top border-size-2 bd-gray m-2">
            <button class='button large primary' onclick='return submitPPMForm("basicForm");'>Uložit oprávnění</button>
            </div>
        </div>
                        </form>


    
    </div>
    <div id="svj">
        Cream soup is just not the same without basil
    </div>
</div>

   
    </div>

</div>


<script>

createSelect2("form_invoice_approver");

</script>








</form>

<script>

</script>