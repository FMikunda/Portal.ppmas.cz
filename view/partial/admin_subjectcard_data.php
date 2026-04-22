<?php

if ($action_type == "U"){
    $header = "Základní provozní informace - Společné části domu";
    
}else{
    $header = "Základní provozní informace - Jednotka majitele";
}
$data   = GetSubjectCardBasicInfo($subject_id,$action_type);


?>
<div class="detail-section">
    <h4 class="fg-white p-2" style='background-color: #0072c6;'><span class="mif-info"></span> <?php echo $header ." (". @count($data).")"?> 
    <?php if (@$mode=="edit"): ?>
         <small class="mif-plus p-1 fg-green place-right  bg-white border border-radius-20 bd-white" style='cursor:pointer' onClick="Fancybox.show([{src: 'form.php?action=admin_subjectcard_data&source=<?php echo @$source?>&type=<?php echo $action_type?>&id=<?php echo $subject_id?>&do=add',type: 'iframe',width:'800', height:'700'}]);"></small>
    <?php endif; ?>
    </h3>
    <table class='table compact' style='width:100%'>
        <thead>
            <tr>
                <th width='250'>Oblast </th>
                <th width=''>Postup</th>
                <th width='100'>Pohotovost</th>
                <th width=''>Dodavatel</th>
                <th width='150'>Kontakt</th>
                <th width=''>Poznámka</th>
                <th width='100'>Akce</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if ($data){
                    foreach($data as $d){
                        $emergency = $d["emergency_flag"]==1 ? "<span class='mif-checkmark fg-green'></span>" : "<span class='mif-cross fg-red'></span>";
                        echo "<tr>";
                        echo    "<td>".$d["area_name"]."</td>";
                        echo    "<td>".$d["action_name"]."</td>";
                        echo    "<td>".$emergency."</td>";
                        echo    "<td>".$d["supplier_name"]."</td>";
                        echo    "<td>".$d["supplier_contact_name"]."</br><small>".$d["supplier_contact_phone"]."</td>";
                        echo    "<td>".$d["note"]."</td>";
                        echo    securityCheckRoleAccess(Array() && @$mode=="edit") ? "<td><a href='#' onClick=\"adminSubjectCardDataRemove(".$d["data_id"].",".$d["subject_id"].",'".$action_type."','".$d["area_name"]."','".$d["action_name"]."','".@$source."')\"><span class='mif-bin fg-red'></span></a></td>" : "<td></td>";
                        echo "</tr>";
                    }
                }
            ?>
        </tbody>
    </table>
</div>