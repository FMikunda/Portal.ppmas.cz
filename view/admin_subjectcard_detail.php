<?php
if ($id == 0) {
    die("Chyba: nebyl specifikován objekt");
}

// Načtení dat
$subject = GetSubject($id);
$subject_id = $subject["subject_id"];
$header = GetSubjectCardHeader($id);
$basicInfo = GetSubjectCardBasicInfo($id, 'S'); // S = společné části
$unitInfo = GetSubjectCardBasicInfo($id, 'U'); // U = jednotka majitele
$services = GetSubjectCardServices($id);
$contacts = GetSubjectCardUserContacts($id);

?>

<div  class='container-fluid p-0 m-0'>
        <style>
            .detail-section {
                background-color: #f5f5f5;
                border-left: 4px solid #0072c6;
                margin-bottom: 5px;

            }
            .detail-row {
                display: inline-block;
                width:180px;
                text-align: center      ;
                padding: 8px 0;
                border-bottom: 1px solid #e0e0e0;
            }
            .detail-container {
                padding: 5px 0px 5px 10px;
            }
            .detail-row:last-child {
                border-bottom: none;
            }
            .detail-label {
                font-weight: bold;
                color: #333;
                padding-right: 5px;
            }
            .detail-value {
                color: #666;
            }
            .tally {
                display: inline-block;
                padding: 3px 7px;
                margin-right: 5px;
                border-radius: 4px;
                color: white;
                font-size: 12px;
            }
            .tally.success {
                background-color: #6ab44e;
            }
            .tally.alert {
                background-color: #d9534f;
            }
        </style>
    



        <div class="row mb-4">
            <div class="cell">
                <h2 class="fg-dark"><span class="mif-home "></span> <span class='fg-gray'>Karta Objektu</span> <?php echo htmlspecialchars($subject["address_street"] ?? $subject["name"] ?? ""); ?></h2>
                <hr class="bg-crimson"/>
            </div>
        </div>
        <div class="row">
            <!-- Základní informace -->
            <div class="cell-3">
                <div class="detail-section">
                    <h5 class="fg-white p-2" style='background-color: #0072c6;'><span class="mif-info"></span> Info o objektu
                    <?php if (securityCheckRoleAccess(Array("admin")) && @$mode=="edit"): ?>
                        <a href="#" class="fg-white place-right ml-2"  onclick="Fancybox.show([{src: 'form.php?action=admin_subjectcard_head&source=detail&id=<?php echo $subject_id;?>',type: 'iframe',width:'700', height:'600'}]);"><span class="mif-pencil"></span> </a>
                    <?php endif; ?>
                    </h5>
                    <div class="detail-container"  style="height:13rem; overflow-y:auto">
                        <div class="detail-row">
                            <div class="detail-label">Vlastnictví:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($header["vlastnictvi"] ?? ""); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Pasportizace:</div>
                            <div class="detail-value">
                                <?php if (@$header["pasportizace"] == 1): ?>
                                    <span class="mif-checkmark fg-green"></span> Ano
                                <?php else: ?>
                                    <span class="mif-cross fg-red"></span> Ne
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Ve správě od:</div>
                            <div class="detail-value">
                                <?php echo (!empty($header["sprava_od"])) ? date("d.m.Y", strtotime($header["sprava_od"])) : ""; ?>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Email výboru:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($header["email"] ?? ""); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Počet vchodů:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($header["vchodu"] ?? "0"); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Počet bytů:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($header["pocet_bytu"] ?? "0"); ?></div>
                        </div>  
                    </div>
                </div>
            </div>
            <!-- Služby -->
            <div class="cell-3">
                <?php if (!empty($services)): ?>
                <div class="detail-section">
                    <h4 class="fg-white p-2" style='background-color: #0072c6;'><span class="mif-list"></span> Rozsah služeb</h4>
                    <div class="row detail-container "style="height:13rem; overflow-y:auto">
                        <?php foreach ($services as $service): ?>
                        <div class="cell-6 cell-md-12 cell-sm-12 ">
                            <?php
                                $color = $service["relationship_id"] !== null ? "success" : "alert";
                                $link =  securityCheckRoleAccess(Array() && @$mode=="edit") ? "onClick=\"adminSubjectCardServiceToggle('".$service["relationship_id"]."',".$id.",".$service["service_id"].",'".$service["serviceName"]."')\"" : "";
                            ?>
                            <div class="tally <?php echo $color; ?>" style="display: inline-flex; align-items: center; width: 100%; justify-content: space-between;" <?php echo $link; ?>   >
                                <span><?php echo htmlspecialchars($service["serviceName"]); ?></span>
                                <?php 
                                echo $service["relationship_id"] !== null ? '<span class="mif-checkmark fg-white"></span>' : '<span class="mif-cross fg-white"></span>';
                                    ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="cell-6">
                <div class="detail-section">
                    <h4 class="fg-white p-2" style='background-color: #0072c6;'><span class="mif-users"></span> Kontakty </h4>
                    <div class="detail-container" style="height:13rem; overflow-y:auto">
                        <table class="table striped compact" style="width:100%">
                            <thead>
                                <tr class="bg-lightGray">
                                    <th>Role</th>
                                    <th>Jméno</th>
                                    <th>Email</th>
                                    <th>Telefon</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($contacts as $contact): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($contact["roleName"]); ?></td>
                                    <td><?php echo htmlspecialchars($contact["displayName"]); ?></td>
                                    <td><?php echo htmlspecialchars($contact["email"]); ?></td>
                                    <td><?php echo htmlspecialchars($contact["phone"]); ?></td>

                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Společné části -->
        <div class="row">
            <div class="cell">
                <?php
                $data = GetSubjectCardBasicInfo($id, 'S'); // S = společné části
                $action_type = "S";
                include ($_SERVER["DOCUMENT_ROOT"]."view/partial/admin_subjectcard_data.php"); 
                ?>
            </div>
        </div>

        <!-- Jednotka majitele -->
        <div class="row">
            <div class="cell">
                <?php
                $data = GetSubjectCardBasicInfo($id, 'U'); // U = jednotka majitele
                $action_type = "U";
                include ($_SERVER["DOCUMENT_ROOT"]."view/partial/admin_subjectcard_data.php"); 
                ?>
            </div>
        </div>

</div>
