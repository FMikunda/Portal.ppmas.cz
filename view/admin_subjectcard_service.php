<?php

$subject = GetSubject($id);
$data = GetSubjectCardServices($id);


?>
<div class="border  m-1 bg-white  border-radius-10">
    <div class="pt-1 pb-1  border-radius-10">
        <h3 class="text-light m-1"> Rozsah služeb PPM</h3>
        <h4 class="text-light m-1"> <?php echo $subject["address_street"]?></h4>
    </div>
    
    <div class="grid">
        <div class="row" >
            <table class='table compact hovered'>
                <thead>
                    <tr>
                        <th width='350'>Název služby </th>
                        <th width='100'>Stav</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if ($data){
                            foreach($data as $d){
                                $emergency = $d["relationship_id"]!="" ? "<span class='mif-checkmark fg-green'></span>" : "<span class='mif-cross fg-red'></span>";
                                echo "<tr>";
                                echo    "<td><h6 class='m0 p0'>".$d["serviceName"]."</h6?></td>";
                                echo    securityCheckRoleAccess(Array()) ? "<td><a href='#' onClick=\"adminSubjectCardServiceToggle('".$d["relationship_id"]."',".$id.",".$d["service_id"].",'".$d["serviceName"]."')\">".$emergency."</a></td>" : "<td>".$emergency."</td>";
                                echo "</tr>";
                            }
                        }
                    
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>