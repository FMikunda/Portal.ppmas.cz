<?php
if ($id == 0) {
    die("Chyba: nebyla specifikována osoba");
}

// Načtení dat
$person = person_GetPersonByOwnershipPersonId($id);
if (!$person) {
    die("Osoba nebyla nalezena");
}

$ownership_units = person_GetOwnershipUnitsByPersonId($id);
$person_types = person_GetPersonTypes();

?>

<div class='container-fluid p-0 m-0'>
    <style>
        .detail-section {
            background-color: #f5f5f5;
            border-left: 4px solid #0072c6;
            margin-bottom: 5px;
        }
        .detail-row {
            display: block;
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
            display: inline-block;
            width: 120px;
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
            <h2 class="fg-dark"><span class="mif-user"></span> <span class='fg-gray'>Detail Osoby</span> <?php echo htmlspecialchars($person["name"] ?? ""); ?></h2>
            <hr class="bg-crimson"/>
        </div>
    </div>

    <div class="row">
        <!-- Základní informace -->
        <div class="cell-4">
            <div class="detail-section">
                <h5 class="fg-white p-2" style='background-color: #0072c6;'><span class="mif-info"></span> Základní informace (<?php echo $person["person_id"]?>)</h5>
                <div class="detail-container">
                    <div class="detail-row">
                        <div class="detail-label">Jméno:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($person["name"] ?? ""); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Typ:</div>
                        <div class="detail-value">
                            <?php
                            $type_name = "";
                            foreach ($person_types as $type) {
                                if ($type["person_type_id"] == $person["type"]) {
                                    $type_name = $type["person_type_name"];
                                    break;
                                }
                            }
                            echo htmlspecialchars($type_name);
                            ?>
                        </div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Popis:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($person["description"] ?? ""); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Skupina:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($person["ownership_group_name"] ?? ""); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Hromadné odesílání:</div>
                        <div class="detail-value">
                            <?php if ($person["mass_send"] == "YES"): ?>
                                <span class="mif-checkmark fg-green"></span> Ano
                            <?php else: ?>
                                <span class="mif-cross fg-red"></span> Ne
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kontaktní informace -->
        <div class="cell-4">
            <div class="detail-section">
                <h5 class="fg-white p-2" style='background-color: #0072c6;'><span class="mif-phone"></span> Kontaktní informace</h5>
                <div class="detail-container">
                    <div class="detail-row">
                        <div class="detail-label">Email:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($person["email"] ?? ""); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Mobil:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($person["cell_phone"] ?? ""); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Telefon:</div>
                        <div class="detail-value"><?php echo htmlspecialchars($person["phone"] ?? ""); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Adresa:</div>
                        <div class="detail-value">
                            <?php
                            $address = [];
                            if (!empty($person["address_street"])) $address[] = $person["address_street"];
                            if (!empty($person["address_city"])) $address[] = $person["address_city"];
                            if (!empty($person["address_zip"])) $address[] = $person["address_zip"];
                            if (!empty($person["address_country"])) $address[] = $person["address_country"];
                            echo htmlspecialchars(implode(", ", $address));
                            ?>
                        </div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Poštovní adresa:</div>
                        <div class="detail-value">
                            <?php
                            $postal_address = [];
                            if (!empty($person["postal_address_street"])) $postal_address[] = $person["postal_address_street"];
                            if (!empty($person["postal_address_city"])) $postal_address[] = $person["postal_address_city"];
                            if (!empty($person["postal_address_zip"])) $postal_address[] = $person["postal_address_zip"];
                            echo htmlspecialchars(implode(", ", $postal_address));
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vlastnické jednotky -->
        <div class="cell-4">
            <div class="detail-section">
                <h5 class="fg-white p-2" style='background-color: #0072c6;'><span class="mif-home"></span> Vlastnické jednotky</h5>
                <div class="detail-container" style="height: 200px; overflow-y: auto;">
                    <?php if (!empty($ownership_units)): ?>
                        <?php foreach ($ownership_units as $unit): ?>
                        <div class="detail-row">
                            <div class="detail-label"><?php echo htmlspecialchars($unit["ownership_name"] ?? ""); ?>:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($unit["unit_name"] ?? ""); ?> (<?php echo htmlspecialchars($unit["usage_type"] ?? ""); ?>)</div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="detail-row">
                            <div class="detail-value">Žádné vlastnické jednotky</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>