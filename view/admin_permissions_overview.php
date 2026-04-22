<?php

$allowDo = Array("user","subject");
if (!in_array($do,$allowDo)){
    die ("wrong data");
}

if ($do=="user"){
    $headerAppendix = "pro uživatele";
    $headerSubtext  = "displayName";
    $item           = getUserSimple($id);
    $data           = getPermissionsOverviewForUser($id);
}else{
    $headerAppendix = "pro objekt";
    $headerSubtext  = "name";
    $item           = getSubjectSimple($id);
}
$headerArray = Array("user"=>"pro uživatele","subject"=>"pro objekt");
$header     = "Přehled práv";

$roles      = getRoles(0); //ne-globalni

?>
<div class="grid">
    <div class="row">
        <div class="cell-12" style="width:1200px !important">
            <h4><?php echo @$header." ".$headerArray[$do] ;?></h4>
            <h3 class="text-light fg-dark m-0 p-0 mb-5"><?php echo $item[$headerSubtext]?></h3>
            <hr class="bd-red bg-dark fg-red"/>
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
                if ($do=="user"){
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
                }else{

                }
            ?>
        </table>
<?php


?>

    </div>

</div>




<script>

</script>