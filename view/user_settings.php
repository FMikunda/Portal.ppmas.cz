<?php


$item           = getUserSimple($id);
$data           = getPermissionsOverviewForUser($id);

$roles      = getRoles(0); //ne-globalni

$globalRole = securitGetGlobalRole();

$checked = ($globalRole && IsSet($_SESSION["role"]) && $_SESSION["role"]==$globalRole["role_id"]) ? "checked" : "";

?>
<div class="grid" style="width:1200px !important">
    <div class="row border-bottom border-size-2 bd-dark">
        <div class="cell-10" >
            <h3 class="text-light fg-dark m-0 p-0 mb-5"><?php echo $_SESSION["displayName"]?></h3>
        </div>
        <div class="cell-2">
            <form name="" action="savedata.php" id="user_settings_toggleGlobal" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="form_action" value="user_settings_toggleGlobal"/>
            <?php
                if($globalRole){
                    echo "<input type=\"checkbox\" data-role=\"switch\" ".$checked." data-material=\"true\" id=\"globalRole\" data-caption=\"".$globalRole["name"]."\" onClick=\"userSettingsToggleGlobal('user_settings_toggleGlobal')\">";
                }
            ?>
            
        </div>
    </div>


    <div class="row">
        <table class="table border cell-border compact">
            <tr>
                <th width="50">ID</td>
                <th>Název objektu</td>
                <?php
                    foreach($roles as $role){
                        echo "<th>".$role["name"]."</th>";
                    }
                ?>
            </tr>
            <?php
                foreach ($data as $item){
                    $userRoles = explode(",",$item["roles"]);
                    echo "<tr>";
                    echo "<td>".$item["internal_id"]."</td>";
                    echo "<td>".$item["subjectName"]."</td>";
                    foreach($roles as $role){
                        $icon = in_array($role["role_id"],$userRoles) ? "<span class='mif-checkmark fg-green'></span>" : "<span class='mif-cross fg-red'></span>";
                        echo "<td align='center'>".$icon."</td>";
                    }
                    echo "</tr>";
                }
            ?>
        </table>
<?php


?>

    </div>

</div>




<script>
    $(document).ready(function(){
var checkbox = $(el).data('checkbox');
checkbox.disable();
    });
</script>