<?php


$header     = "Nastavení pro uživatele";
$users      = getAllUsers();
$subjects   = GetSubjects();
$roles      = getRoles(0); //ne-globalni
$userPermissions  = getRolesBySubjectForUser($id);
$user       = getUserSimple($id);

?>

<div class="row">
    <div class="cell" style="width:1100px !important">
        <h2><?php echo @$header ;?></h2>
        <h4 class="text-light fg-dark m-0 p-0 mb-5"><?php echo $user["displayName"]?></h4>
    </div>
</div>

<hr class="bd-red bg-dark fg-red"/>

<ul data-role="tabs" data-expand="md" data-expand-point="sm"  data-tabs-type="" class="">
    <li><a href="#global">Globální práva</a></li>
    <li><a href="#modul">Práva pro moduly</a></li>
    <li><a href="#local">Lokální práva</a></li>    
</ul>
<div class="border border-size-2 bd-gray p-2">
    <div id="global">
        <form id="globalPermissions">
            <input type="hidden" name="action" value="userGlobalPermissions"/>
            <input type="hidden" name="id"  value="<?php echo @$_GET["id"]?>"/>
            <div class="row">
                <div class="cell-4 ">
                    <h6>Zvolte globáílni roli</h6>
                    <SELECT autocomplete='off' data-type="sele2ct2" name="role_id" id="globalPermissions_global_role" style='width:98%'>";
                        <?php echo selectUserGlobalRole($user["role_id"]); ?>
                    </SELECT>
                </div>
            </div>
            <div class="row">
                <div class="cell text-right  border-top border-size-2 bd-gray m-2">
                <button class='button large primary' onclick='return AdminUserSettings("globalPermissions");'>Uložit oprávnění</button>
                </div>
            </div>
        </form>
    </div>

    <div id="modul">
        <form id="modulePermissions" style="width:1200px;">
            <input type="hidden" name="action" value="userModulePermissions"/>
            <input type="hidden" name="id" value="<?php echo @$_GET["id"]?>"/>
            <div class="row">
                <div class="cell ">
                    <h6>Zvolte Admin práva pro moduly</h6>
                    <SELECT autocomplete='off' name="module_id[]" multiple id="form_moduleRoles" style='width:98%'>";
                        <?php echo selectUserModuleRole($user["moduleAdmin"]); ?>
                    </SELECT>
                </div>
            </div>
            <div class="row">
                <div class="cell text-right  border-top border-size-2 bd-gray m-2">
                <button class='button large primary' onclick='return AdminUserSettings("modulePermissions");'>Uložit oprávnění</button>
                </div>
            </div>
        </form>
    </div>

    <div id="local" class="m-2">
        <div class="row">
            <div class="cell-2 border-right border-size-2 bd-gray">
                <ul data-role="tabs" data-tabs-position="vertical" >
                    <?php
                        foreach($roles as $k=>$v){
                            echo "<li class='text-left'><a href='#".$v["role_id"]."' >".$v["name"]."</a>
                            </li>\n";
                        }
                    ?>
                </ul>
            </div>
            <div class="cell-10" style="">
                <form id="localPermissions" style="" class="">
                    <input type="hidden" name="action" value="userPermissions"/>
                    <input type="hidden" name="id" value="<?php echo @$_GET["id"]?>"/>

                    <?php
                        foreach($roles as $k =>$role){
                            echo "<input type='hidden' name='".$role["role_id"]."' id='form-".$role["role_id"]."' value='".(array_key_exists($role["role_id"],$userPermissions) ? implode(",",$userPermissions[($role["role_id"])]) : "")."'/>";
                        }

                        foreach($roles as $k =>$role){
                            echo "<div id='".$role["role_id"]."' class=''>\n";
                                echo "<div class='row'>\n";
                                    echo "<div class='cell border-right bd-gray text-center'>\n";
                                        echo "<h3 class='text-light fg-green'>Aktivní objekty</h2>\n";
                                        echo "<select size='10' style='width:100%'  id='".$role["role_id"]."-active'>";
                                        if (array_key_exists($role["role_id"],$userPermissions)){
                                            foreach($subjects as $s){
                                                echo  in_array($s["subject_id"],$userPermissions[($role["role_id"])]) ? "<OPTION value='".$s["subject_id"]."' data-role='".$role["role_id"]."' data-move-to='inactive' title='".$s["subjectName"]."' style='font-size:10px'>".$s["subjectName"]."</OPTION>" : "";
                                            }
                                        }
                                        echo "</select>";
                                    echo "</div>\n";
                                    echo "<div class='cell text-center'>\n";
                                        echo "<h3 class='text-light fg-orange'>Ostatní objekty</h2>\n";
                                        echo "<select size='10' style='width:100%'  id='".$role["role_id"]."-inactive'>";
                                        if (array_key_exists($role["role_id"],$userPermissions)){
                                            foreach($subjects as $s){
                                                echo  !in_array($s["subject_id"],$userPermissions[($role["role_id"])]) ? "<OPTION value='".$s["subject_id"]."' data-role='".$role["role_id"]."' data-move-to='active' title='".$s["subjectName"]."' style='font-size:10px'>".$s["subjectName"]."</OPTION>" : "";
                                            }
                                        }else{
                                            foreach($subjects as $s){
                                                echo   "<OPTION value='".$s["subject_id"]."' data-role='".$role["role_id"]."' data-move-to='active' title='".$s["subjectName"]."' style='font-size:10px'>".$s["subjectName"]."</OPTION>";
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
            <button class='button large primary' onclick='return AdminUserSettings("localPermissions");'>Uložit oprávnění</button>
            </div>
        </div>
    </div>
</div>

</div>
</div>








</form>

<script>
$(document).on("dblclick","option",function () {
    //console.log($(this).attr("data-role") +" - "+ $(this).attr("data-move-to"));
    var selectId      ="#"+$(this).attr("data-role") +"-active";
    var formId        ="#form-"+$(this).attr("data-role");
    var role    = $(this).attr("data-role");
    var moveTo  = $(this).attr("data-move-to");
    var newMoveTo = moveTo == "active" ? "inactive" : "active";
    const clickedElement = event.target;
    clickedElement.remove();
    $(clickedElement).appendTo('#' + $(this).attr("data-role")+"-"+ moveTo);
    $(clickedElement).attr("data-move-to",newMoveTo);
    
    var users = [];
    $(selectId+" option").each(function(i){
        users.push($(this).val());
    });
    $(formId).val(users.join(","));
});



$("#form_moduleRoles").select2({
        placeholder:"Zvolte Admin práva pro moduly",
        allowClear:1,
        dropdownCssClass: 'select2-result-300'
    });

</script>