<?php

$subject_id = $vendorId = "";
$isZalohovaFA = 0;

if(@$attachment){
    if(@$attachment["invoiceId"]!=""){
        $sqlData = PodatelnaSvjGetInvoiceBasicById($attachment["invoiceId"]);
        $dataSource = "SQL";
    }
    if(@$attachment["requestId"]!=""){
        $extractData = PodatelnaSvjGetInvoiceExractData($attachment["requestId"]);
        $dataSource = $dataSource == "NULL" ? "EXTRACT" : $dataSource;
    }
}

if (@$extractData){
    //Objekt
    $extractSubject     = PodatelnaSvjInvoiceExtractSubjectLookup($extractData["customerId"]);
    $subject_id           = @$extractSubject["subject_id"];
    $vendorId           = $extractData["vendorId"];
}

if($dataSource=="POST"){
    $subject_id             = $data["subject_id"];
    $vendorId               = $data["vendorId"];
    $isZalohovaFA           = (@$data["isZalohovaFA"]!="") ? 1 : 0;
}

if ($dataSource=="SQL"){
    $data = $sqlData;
    $subject_id          = $data["subject_id"];
    $vendorId           = $data["vendorId"];
    $isZalohovaFA       = (@$data["zalohyItems"]!="") ? 1 : 0;
    $formError = Array();
}elseif ($dataSource=="EXTRACT"){
    $data = $extractData;
    $data["id"]=""; // Vymazeme ID- hodnota je pouzita pro ID Faktury (ne pro ID extract Request)
    $formError = Array();
    $zalohyItems=unserialize($extractData["zalohyItems"]);
    $isZalohovaFA       = (is_array($zalohyItems) && count($zalohyItems)>0) ? 1 : 0;
}

// Zobrazeni pro spravce, zakazat zmenu udaju
if ($mode == "verify"){
    $allowApprove = securityCheckRoleAccessForSubject(Array("invoice_approver"),Array($subject_id));
    $disabledItem = "DISABLED";
}else{
    $allowApprove = true;
    $disabledItem = "";
}


if (!IsSet($formError)) $formError=Array();


if(@$error !=""){
    echo "<h2 class='text-center fg-crimson p-2 bg-lightGray'>".$error."</h2>";
    if (count($formError)>0){
        echo "<ul>";
        foreach($formError as $k=>$v){
            echo "<li class='fg-red'>".$k." =&gt; ".$v."</li>";
        }
    }
}

?>
<form></form>
        <form name="invoiceHeader" action="savedata.php" id="invoiceHeaderForm" method="POST">
                <input type="hidden" autocomplete='off' name="action" value="podatelnasvj_save_header"/>
                <input type="hidden" autocomplete='off' name="attId" value="<?php echo @$attId;?>"/>
                <input type="hidden" autocomplete='off' name="id" value="<?php echo @$data["id"];?>"/>
                <input type="hidden" autocomplete='off' name="mode" value="<?php echo $mode;?>"/>
                <input type="hidden" autocomplete='off' name="dataSource" value="<?php echo @$dataSource?>"/>
                <input type="hidden" autocomplete='off' name="isZalohovaFA" value="<?php echo $isZalohovaFA;?>"/>
                <div class="row border-bottom bd-gray">
                    <div class="cell-6 "><h2 class="text ml-2 m-0 mt-1">Základní informace</h2></div>
                    <div class="cell-4 "></div>
                    <div class="cell ">
                        <h2 class="text-light fg-lime  m-0 mt-1 text-center"></h2>
                    </div>
                    <hr class="bg-darkGray"/>
                </div>
     
                <div class="row bg-lightGray">
                    <!-- Objekt -->
                    <div class="cell border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $showIcon   = array_key_exists("subject_id",$formError) ? "inline":"none";
                                if (@$extractData){
                                    $score = PodatelnaSvjGetExtractScore($extractData["customerIdScore"]);
                                    $extractInfo = "<small class=\"place-right  fg-".$score["color"]."\">".($extractData["customerIdScore"]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData["customerId"]."\"></span></small>";
                                }
                                    echo "<h5 class=\"m-0 mt-1\" id=\"formSubjectLabel\">Objekt ";
                                    echo "<span class=\"icon fg-red mif-warning\" id=\"formSubjectIcon\" style=\"display:".$showIcon."\"></span>";
                                    //echo (IsSet($extractInfo)) ? $extractInfo : "";
                                    echo "</h5>";        
                                echo "<SELECT class=\"validate\" autocomplete='off' data-type=\"select2\" data-function=\"createSelect2Subject\" data-validate=\"required\" name=\"subject_id\" id=\"formSubject\" style='width:98%' ".$disabledItem.">";
                                echo "<OPTION value=\"\"></OPTION>";
                                echo PodatelnaSvjGetListSubjects($subject_id);                           
                                echo "</SELECT>";
                            ?>
                        </div>
                    </div>
                    
                </div>
                            <div class="row bg-lightGray">

                    <!-- Dodavatel -->
                    <div class="cell-8 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $showIcon = array_key_exists("vendorId",$formError) ? "inline":"none";
                                if (@$extractData){
                                    $score          = PodatelnaSvjGetExtractScore($extractData["vendorIdScore"]);
                                    $extractInfo    = "<small class=\"place-right  fg-".$score["color"]."\">".($extractData["vendorIdScore"]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData["vendorId"]."\"></span></small></h5>";
                                }
                                echo "<h5 class=\"m-0 mt-1\" id=\"formVendorLabel\">Dodavatel <a href=\"#\" class=\"text-small fg-pink\" onclick=\"Fancybox.show([{src:'#newsupplierform',type:'inline'}])\"><span class=\"icon mif-plus\"></span></a>";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formVendorIcon\" style=\"display:".$showIcon."\"></span>";
                                //echo (IsSet($extractInfo)) ? $extractInfo : "";
                                echo "</h5>";        
                                
                                echo "<SELECT class='validate' autocomplete='off'  data-type=\"select2\" data-function=\"createSelect2Vendor\" data-validate=\"required\" id='formVendor' name=\"vendorId\" class=\"\" style='width:98%' ".$disabledItem.">";
                                echo "<OPTION value=\"\"></OPTION>";    
                                echo listVendors($vendorId,0);
                                echo "</SELECT>";
                            ?>
                        </div>
                    </div>
                     <!-- Variabilni symbol -->
                    <div class="cell-4 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                            $item = "variableSymbol";
                            $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                            $value = array_key_exists($item,$data) ? $data[($item)] : "";
                                if (@$extractData){
                                    $item = ($extractData["variableSymbol"]=="") ? "invoiceId": "variableSymbol";
                                    $itemScore = ($extractData["variableSymbol"]=="")   ? "invoiceIdScore" : "variableSymbolScore";
                                    $value = ($dataSource=="EXTRACT" && $extractData[$item]!="") ? $extractData[$item] : $value; 
                                    if (array_key_exists($item,$extractData)){
                                        $score = PodatelnaSvjGetExtractScore($extractData[$itemScore]);
                                        $extractInfo = "<small class=\"place-right  fg-".$score["color"]."\">".($extractData[$itemScore]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData[$itemScore]."\"></span></small>";
                                    }
                                }  
                                echo"<h5 class=\"m-0 mt-1\" id=\"formVariableSymbolLabel\">Variabilní symbol";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formVariableSymbolIcon\" style=\"display:".$showIcon."\"></span>";
                                //echo (IsSet($extractInfo)) ? $extractInfo : "";
                                echo "</h5>";  
                            ?>
                            <input type="text" autocomplete='off'  class="metro-input validate" data-validate="number" id="formVariableSymbol" name="variableSymbol" value="<?php echo $value;?>"<?php echo $disabledItem;?>/>
                        </div>
                    </div>
                </div>
                
                <div class="row bg-lightGray">
                    <!-- Druh Faktury -->
                    <div class="cell-4 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "druh_id";
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                $value = array_key_exists($item,$data) ? $data[($item)] : "";

                                echo "<h5 class=\"m-0 mt-1\" id=\"formDruhLabel\">Druh Faktury ";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formDruhIcon\" style=\"display:".$showIcon."\"></span>";
                                echo "</h5>";       
                            ?>
                            
                            <SELECT class="validate" autocomplete='off'  data-type="select2" data-function="createSelect2Druh" data-validate="required" id="formDruh" name="druh_id" style="width:95%"  <?php echo $disabledItem;?>>
                                <OPTION value=""></OPTION>    
                                <?php echo PodatelnaSvjGetListDruh($value);?>
                            </select>
                            <?php
                            echo (@$isZalohovaFA == 1) ? "<a href='' onClick='Fancybox.show([{src:\"#zalohyItemsTablePreview\",type:\"inline\"}]); return false;'><span class='fg-cyan'> <span class='mif-clipboard'></span> Faktura obsahuje rozpis záloh</span></a>" : "";
                            ?>
                        </div>
                    </div>
                    <!-- Typ Faktury -->
                    <div class="cell-4 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "typId";
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                $value = array_key_exists($item,$data) ? $data[($item)] : "";

                                echo "<h5 class=\"m-0 mt-1\" id=\"formTypLabel\">Typ Faktury ";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formTypIcon\" style=\"display:".$showIcon."\"></span>";
                                echo "</h5>";       
                            ?>
                            <SELECT class="validate" autocomplete='off'  data-type="select2" data-function="createSelect2Typ" data-validate="required" id="formTyp" name="typId" style="width:95%" <?php echo $disabledItem;?>>
                                <OPTION value=""></OPTION>
                                <?php echo PodatelnaSvjGetListTyp($value);?>
                            </SELECT>
                        </div>
                    </div>
                    <!-- ucetni rok -->
                    <div class="cell-4 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                        <?php
                                $item = "fiscalYear";
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                $value = array_key_exists($item,$data) ? $data[($item)] : Date("Y");
                                if (@$extractData){
                                    $itemScore = "taxDateScore";
                                    if (array_key_exists("taxDate",$extractData)){
                                        $score = PodatelnaSvjGetExtractScore($extractData[$itemScore]);
                                        $extractInfo = "<small class=\"place-right  fg-".$score["color"]."\">".($extractData[$itemScore]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData[$itemScore]."\"></span></small>";
                                    }
                                    $value      = ($dataSource=="EXTRACT" && $extractData["taxDate"]!="") ? Date("Y",strtotime($extractData["taxDate"])) : $value;
                                }

                                echo "<h5 class=\"m-0 mt-1\" id=\"formFiscalYearLabel\">Účetní rok";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formFiscalYearIcon\" style=\"display:".$showIcon."\"></span>";
                                //echo (IsSet($extractInfo)) ? $extractInfo : "";
                                echo "</h5>";   

                                echo "<SELECT class='validate' autocomplete='off' data-type=\"select2\" data-function=\"createSelect2FiscalYear\" data-validate=\"required\" id='formFiscalYear' name=\"".$item."\" class=\"\" style='width:98%' ".$disabledItem.">";
                               echo "<OPTION value=\"\"></OPTION>";   
                               echo PodatelnaSvjGetListFiscalYear($value);
                               echo "</SELECT>";
                           ?>
                        </div>
                    </div>
                    
                </div>

                <div class="row bg-lightGray">
                    
                    <!-- Celkova castka -->
                    <div class="cell-4 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "totalAmount";
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                $value = array_key_exists($item,$data) ? $data[($item)] : 0;
                                if (@$extractData){
                                    $itemScore = "totalAmountScore";
                                    if (array_key_exists($item,$extractData)){
                                        $score = PodatelnaSvjGetExtractScore($extractData[$itemScore]);
                                        $extractInfo =  "<small class=\"place-right  fg-".$score["color"]."\">".($extractData[$itemScore]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData[$itemScore]."\"></span></small>";  
                                    }
                                    $value      = ($dataSource=="EXTRACT" && $extractData["taxDate"]!="") ? $extractData[$item] : $value;
                                }
                                echo "<h5 class=\"m-0\" id=\"formAmountLabel\">Celková částka";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formAmountIcon\" style=\"display:".$showIcon."\"></span>";
                                //echo (IsSet($extractInfo)) ? $extractInfo : ""; 
                                echo "</h5>"; 
                            ?>
                            <input type="text" autocomplete='off' class="metro-input text-right formatCastka validate" data-validate="decimal" id="formAmount" autocomplete="off" name="<?php echo $item?>"  value="<?php echo $value;?>"  <?php echo $disabledItem;?>/>
                        </div>
                    </div>
                    <!-- bankovni ucet -->
                    <div class="cell-4 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "bankAccountNumber";
                                $showIcon = (array_key_exists("bankAccountPrefix",$formError) || array_key_exists("bankAccountNumber",$formError) || array_key_exists("bankAccountCode",$formError))? "inline":"none";
                                $valuePrefix = array_key_exists("bankAccountPrefix",$data) ? $data["bankAccountPrefix"] : 0;
                                $valueNumber = array_key_exists("bankAccountNumber",$data) ? $data["bankAccountNumber"] : 0;
                                $valueCode   = array_key_exists("bankAccountCode",$data) ? $data["bankAccountCode"] : 0;
                                if (@$extractData){
                                    $itemScore = "bankAccountScore";
                                    if (array_key_exists($item,$extractData)){
                                        $score = PodatelnaSvjGetExtractScore($extractData[$itemScore]);
                                        $extractInfo =  "<small class=\"place-right  fg-".$score["color"]."\">".($extractData[$itemScore]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData[$itemScore]."\"></span></small>";  
                                    }
                                    $valuePrefix = ($dataSource=="EXTRACT" && $extractData["bankAccountPrefix"]!="") ?  $extractData["bankAccountPrefix"] : $valuePrefix;
                                    $valueNumber = ($dataSource=="EXTRACT" && $extractData["bankAccountNumber"]!="") ?  $extractData["bankAccountNumber"] : $valueNumber;
                                    $valueCode   = ($dataSource=="EXTRACT" && $extractData["bankAccountCode"]!="") ?  $extractData["bankAccountCode"] : $valueCode;
                                }
                                //echo "<h5 class=\"m-0 mt-1\" id=\"formBankAccountLabel\" >Bankovní spojení <a href=\"#\" class=\"text-small fg-pink\" onclick=\"Fancybox.show([{src:'#bankAccountList',type:'inline'}])\"><span class=\"icon mif-list\"></span></a>";
                                echo "<h5 class=\"m-0 mt-1\" id=\"formBankAccountLabel\" >Bankovní spojení <a href=\"#\" class=\"text-small fg-pink\" onclick=\"showBankAccounts()\"><span class=\"icon mif-list\"></span></a>";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formBankAccountIcon\" style=\"display:".$showIcon."\" alt=\"".@$formError[($item)]."\"></span>";
                                //echo (IsSet($extractInfo)) ? $extractInfo : ""; 
                                echo "</h5>";
                            ?>
                            <div class="inline-form row">
                                <input type="text" autocomplete='off' class="metro-input text-right formatNumberOnly validate" data-validate="number"  data-optional="true"  data-group="formBankAccount" data-groupCheckId="formBankAccountNumber,formBankAccountCode"  id="formBankAccountPrefix" name="bankAccountPrefix"  style="width:60px" value="<?php echo $valuePrefix;?>"  <?php echo $disabledItem;?>/>
                                -
                                <input type="text" autocomplete='off' class="metro-input text-right formatNumberOnly validate" data-validate="number"  data-group="formBankAccount" data-groupCheckId="formBankAccountCode,formBankAccountPrefix" id="formBankAccountNumber" name="bankAccountNumber"  style="width:110px" value="<?php  echo $valueNumber;?>"  <?php echo $disabledItem;?>/>
                                /
                                <input type="text" autocomplete='off' class="metro-input text-right formatNumberOnly validate" data-validate="number"  data-group="formBankAccount" data-groupCheckId="formBankAccountNumber,formBankAccountPrefix" id="formBankAccountCode" name="bankAccountCode" style="width:55px" value="<?php echo $valueCode;?>"  <?php echo $disabledItem;?>/>
                            </div>
                        </div>
                    </div>
                    <!-- Datum vystaveni -->
                    <div class="cell-2 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "invoiceDate";
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                $value = array_key_exists($item,$data) ?  Date("d.m.Y",strtotime($data[($item)])) : "";
                                if (@$extractData){
                                    if (array_key_exists($item,$extractData)){
                                        $score      = PodatelnaSvjGetExtractScore($extractData["invoiceDateScore"]);
                                        $extractInfo     = "<small class=\"place-right  fg-".$score["color"]."\">".($extractData["invoiceDateScore"]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData["invoiceDateScore"]."\"></span></small>";   
                                        $value      = ($dataSource=="EXTRACT" && $extractData[$item]!="") ? Date("d.m.Y",strtotime($extractData[($item)])) : $value;
                                    }
                                }
                                echo "<h5 class=\"m-0 mt-1\" id=\"formInvoiceDateLabel\">Datum vystavení";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formInvoiceDateIcon\" style=\"display:".$showIcon."\"></span>";
                                //echo (IsSet($extractInfo)) ? $extractInfo : "";
                                echo "</h5>";  
                            ?>
                            <input type="text" autocomplete='off'  class="metro-input validate" data-validate="required" id="formInvoiceDate" name="invoiceDate" value="<?php echo $value;?>"  <?php echo $disabledItem;?>/>
                        </div>
                    </div>
                    <!-- Datum splatnosti -->
                    <div class="cell-2 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "dueDate";
                                $itemScore = "dueDateScore";
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                $value = array_key_exists($item,$data) ?  Date("d.m.Y",strtotime($data[($item)])) : "";
                                if (@$extractData){
                                    if (array_key_exists($item,$extractData)){
                                        $score = PodatelnaSvjGetExtractScore($extractData[$itemScore]);
                                        $extractInfo = "<small class=\"place-right  fg-".$score["color"]."\">".($extractData[$itemScore]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData[$itemScore]."\"></span></small>";
                                        $value      = ($dataSource=="EXTRACT" && $extractData[$item]!="") ? Date("d.m.Y",strtotime($extractData[($item)])) : $value;
                                    }
                                }
                                echo "<h5 class=\"m-0 mt-1\" id=\"formDueDateLabel\">Datum splatnosti";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formDueDateIcon\" style=\"display:".$showIcon."\"></span>";
                                //echo (IsSet($extractInfo)) ? $extractInfo : "";
                                echo "</h5>";
                            ?>
                            <input type="text" autocomplete='off' class="metro-input validate" data-validate="required"  id="formDueDate" name="<?php echo $item;?>" value="<?php echo $value;?>"  <?php echo $disabledItem;?>/>
                        </div>
                    </div>
                </div>

                <div class="row bg-lightGray">
                    <!-- Ostatni -->
                    <div class="cell-7 border-left bd-gray border-bottom">
                        <div class="m mr-2 ml-2">
                            <h5 class="m-0">Další parametry </h5>
                            <?php
                                $InvoicePaidChecked =  @$data["invoicePaid"]==1 ? "CHECKED" : "";
                                $InvoiceTaxChecked =  @$data["invoiceTax"]==1 ? "CHECKED" : "";
                                $InvoiceInkasoChecked =  @$data["invoiceInkaso"]==1 ? "CHECKED" : "";
                                $InvoiceTPChecked =  @$data["invoiceTP"]==1 ? "CHECKED" : "";
                            ?>
                            <div class="inline-form bg-white">
                            <input type="checkbox" data-role="checkbox" class="bg-white" id="formIncludeTax" name="invoiceTax" value="1" <?php echo $InvoiceTaxChecked;?>  data-caption="Částka s DPH" class="mr-2"  <?php echo $disabledItem;?>>
                            <input type="checkbox" data-role="checkbox" id="formPaid" name="invoicePaid" value="1" <?php echo $InvoicePaidChecked;?> data-caption="Zaplaceno"  <?php echo $disabledItem;?>>
                            <input type="checkbox" data-role="checkbox" id="forminvoiceInkaso" name="invoiceInkaso" value="1" <?php echo $InvoiceInkasoChecked;?> data-caption="Inkaso"  <?php echo $disabledItem;?>>
                            <input type="checkbox" data-role="checkbox" id="formInvoiceTP" name="invoiceTP" value="1" <?php echo $InvoiceTPChecked;?> data-caption="Trvalý příkaz" <?php echo $disabledItem;?>>
                            </div>
                        </div>
                    </div>
                    <div class="cell-5 border-left bd-gray border-bottom">
                        <div class="m mr-2 ml-2">
                            <h5 class="m-0">Potvrzení faktury Správcem </h5>
                            <?php
                                $InvoiceWrittenConfirmation =  @$data["invoiceConfirmation"]==2 ? "CHECKED" : "";
                                $data["invoiceConfirmation"] = array_key_exists("invoiceConfirmation",$data) ? $data["invoiceConfirmation"] : 1;
                            ?>
                            <div class="inline-form bg-white">
                            <input type="radio" data-role="radio" class="bg-white mr-2 <?php echo @$data["invoiceConfirmation"]==0 ? "text-bold" : "";?>" id="formInvoiceNoConfirmation" name="invoiceConfirmation" value="0" <?php echo @$data["invoiceConfirmation"]==0 ? "CHECKED" : "";?>  data-caption="Nevyžaduje se"     data-cls-check="bd-orange" data-style="" data-cls-caption="fg-orange" <?php echo $disabledItem;?>>
                            <input type="radio" data-role="radio" class="bg-white mr-2 <?php echo @$data["invoiceConfirmation"]==1 ? "text-bold" : "";?>" id="formInvoiceNoConfirmation" name="invoiceConfirmation" value="1" <?php echo @$data["invoiceConfirmation"]==1 ? "CHECKED" : "";?>  data-caption="Písemný souhlas"   data-cls-check="bd-cyan"  data-cls-caption="fg-cyan" <?php echo $disabledItem;?>>
                            <input type="radio" data-role="radio" class="bg-white mr-2 <?php echo @$data["invoiceConfirmation"]==2 ? "text-bold" : "";?>" id="formInvoiceNoConfirmation" name="invoiceConfirmation" value="2" <?php echo @$data["invoiceConfirmation"]==2 ? "CHECKED" : "";?>  data-caption="PDF Příloha"       data-cls-check="bd-green"  data-cls-caption="fg-green" <?php echo $disabledItem;?>>
                            
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row bg-lightGray">
                    <div class="cell border-left bd-gray border-bottom">
                        <div class="m mr-2 ml-2">
                            <?php
                            $item = "invoiceText";
                            $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                            $value = array_key_exists($item,$data) ? $data[($item)] : "";
                                if (@$extractData){
                                    $itemScore = "invoiceTextScore";
                                    $value = ($dataSource=="EXTRACT" && $extractData[$item]!="") ? $extractData[$item] : $value; 
                                    if (array_key_exists($item,$extractData)){
                                        $score = PodatelnaSvjGetExtractScore($extractData[$itemScore]);
                                        $extractInfo = "<small class=\"place-right  fg-".$score["color"]."\">".($extractData[$itemScore]*100)."% <span class=\"mif-".$score["icon"]." icon\" title=\"".$extractData[$itemScore]."\"></span></small>";
                                    }
                                }  
                                echo"<h5 class=\"m-0 mt-1\" id=\"formInvoiceTextLabel\">Text faktury";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formInvoiceTextIcon\" style=\"display:".$showIcon."\"></span>";
                                //echo (IsSet($extractInfo)) ? $extractInfo : "";
                                echo "</h5>";  
                            ?>
                            <input type="text" autocomplete='on'  class="metro-input validate" data-validate="required" id="formInvoiceText" name="invoiceText" value="<?php echo $value;?>"/>
                        </div>
                    </div>
                </div>
                <?php if ($mode !="verify"){ ?>
                    <div class="row bg-lightGray">
                        <div class="cell border-left bd-gray border-bottom">
                            <div class="m mr-2 ml-2">
                                <h5 class="m-0 mt-1" id="formInvoiceInternalNoteLabel">Interní poznámka</h5>  
                                <input type="text" autocomplete='on'  class="metro-input" id="formInvoiceInternalNote" name="internalNote" value="<?php echo @$data["internalNote"];?>"/>
                                <input type="hidden" name="approverConfirmation" value="<?php echo @$data["approverConfirmation"];?>"/>
                            </div>
                        </div>
                    </div>
                <?php }else{ ?>
                    <div class="row bg-lightGray">
                        <div class="cell border-left bd-gray border-bottom">
                            <div class="m mr-2 ml-2">
                                <input type="hidden" name="internalNote" value="<?php echo @$data["internalNote"];?>"/>
                                <?php
                                    $item = "approverConfirmation";
                                    $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                    if ($data["invoiceConfirmation"]>0){
                                        
                                        echo "<div class='b-white m-1'>";
                                        if ($data["invoiceConfirmation"]==1){
                                            echo "<h5 class='m-1 p-0 fg-orange' id='spravceConfirmationCheckboxLabel'><input type='checkbox' class='validate' data-validate='checkbox'  ".( @$data["approverConfirmation"]==1 ? "CHECKED" : "")." style='transform : scale(1.5);' id='approverConfirmationCheckbox' name='approverConfirmation' value='1'> Potvrzuji provedení prací <span class=\"icon fg-red mif-warning\" id=\"approverConfirmationCheckboxIcon\" style='display:none'></span></h5>";
                                            echo "<small>Vlastní text:</small><input type='text' autocomplete='off'  class='metro-input ' data-validate='' id='formApproverConfirmationText' name='approverConfirmationText' value='".@$data["approverConfirmationText"]."'/>";
                                        }elseif($data["invoiceConfirmation"]==2){
                                            echo "<h5 class='m-1 mt-1 fg-orange' id='formApproverConfirmationLabel'>Potvrzení o provedení prací<span class='icon fg-red mif-warning' id='formApproverConfirmationIcon' style='display:".$showIcon."'></span></h5>";
                                            echo "<input type='text' class='validate' data-validate='required' id='formApproverConfirmation' name='approverConfirmation' value='".@$data["approverConfirmation"]."'/>";
                                            echo "<div class='m-10 text-center' id='uploadConfirmationForm'><button class='button primary large' onclick='Fancybox.show([{src:\"ajax.php?action=podatelnasvj_uploadAttachment&id=".$invoice["id"]."&source=invoice_head_confirmation\",type: \"ajax\",preloader: \"true\",cache: false,}]); return false;' title='Nahrát přílohu'><span class='mif-cloud-upload'></span>&nbsp;Nahrát PDF potvrzení</a></div>";
                                            echo "<div id='invoiceConfirmationDocuments'></div>";
                                            // Nahrajeme seznam dokumentu s priznakem potvrzeni
                                            echo "  <script> 
                                                        $(document).ready(function(){
                                                            checkConfirmationAttachement();
                                                        });
                                                    </script>";
                                        }
                                        echo "</div>";
                                    }
                                    
                                ?>

                            </div>
                        </div>
                    </div>
                   
                <?php }?>
                <div class="row">
                        <div class="cell text-center m-4">
                            <button class="button large success mr-3" onclick="return PodatelnaSvjSubmitHead();" id="saveButton">Pokračovat</button>
                        </div>
                    </div>
            </form> <!-- End of InvoiceHeader ID -->

            

<script>

function checkConfirmationAttachement(){
    var targetUrl = 'json/json.php?action=invoice_attachmentConfirmationList&id=<?php echo @$invoice["id"]?>';
    var response = AjaxLoad(targetUrl,'json');
    if (response.data.length > 0){
        $('#invoiceConfirmationDocuments').append(`<div class='m-2 ml-10'><ul class='group-list'>`);
        $('#uploadConfirmationForm').hide();
        $('#formApproverConfirmation').val('1');
        jQuery.each(response.data,function(index,item){
            $('#invoiceConfirmationDocuments').append(`<li style='list-style-type: none'><span class='label'><h5><a href='getfile.php?action=podatelnasvj_getInvoiceAttachment&id=`+ item.id +`' target='_blank' class='fg-emerald'><span class='mif-file-pdf'></span> `+ item.name +`</a></h5></li>`);
        });
        $('#invoiceConfirmationDocuments').append(`</div>`);
        $('#saveButton').show();
    }else{
        $('#saveButton').hide();
    }
}


$(document).ready(function(){

   // Povoli vstup jenom cisla, znamenka minus a carky
   $("input.formatCastka").on("input",function (e) {
     this.value = this.value.replace(/,/g, '.');
     this.value = this.value.replace(/[^-0-9.]/g, '');
     if (this.value == "") {
       this.value = "";
     }
   });

   $("input.formatCastka").on("focusout",function () {
       formatCurrency("#"+ this.id);
   });
   
   $("input.formatNumberOnly").on("input",function (e) {
       formatNumberOnly("#"+this.id);
   });


    createSelect2Druh();
    createSelect2Subject();
    createSelect2Typ();
    createSelect2Vendor();
    createSelect2FiscalYear();
    

    $("#formInvoiceDate").datepicker({
            showButtonPanel: true
        });
        $("#formDueDate").datepicker({
            showButtonPanel: true
        });
        $("#formInvoiceTaxDate").datepicker({
            showButtonPanel: true
        });

 
    formatCurrency("#formAmount");
    formatNumberOnly("#formBankAccountPrefix");
    formatNumberOnly("#formBankAccountNumber");
    formatNumberOnly("#formBankAccountCode");

    $("#formVendor").on("select2:select",function(e){       
        console.log($(this).val());
        loadSupplierBankAccounts($(this).val());
    });
    
    // Vycisteni policka Dodavael
    $("#formVendor").on("select2:unselect",function(e){       
        $("#datatableAccountList").DataTable({  'bFilter':false,'bInfo':false,'bPaginate':false,});        
    });

    $("#datatableAccountList").DataTable({  'bFilter':false,'bInfo':false,'bPaginate':false,});
    loadSupplierBankAccounts($("#formVendor").val());

    if (checkConfirmationAttachement == 1){
        console.log("checking....");
    }


});

</script>

<div class="grid" id="newsupplierform" style="width:400px; display:none">
            <div class="row">
                <div class="cell">
                    <h2> <span class="mif-plus"></span> Přidat dodavatele</h2>
                </div>
            </div>
            <div class="row">
                <div class="cell">
                    <input class="" type="text" data-role="input" data-prepend="IČ dodavatele:" id="newSupplierIC"/>
                    <div class="fg-red text-small text-right" style="display:none" id="newSupplierError">Zadejte IC dodavatele</div>
                    <small>Stát</small>
                    <select data-role="select" data-filter="false" name="c" id="supplierCountry">
                        <OPTION value='cz' SELECTED>Česká republika</OPTION>
                        <OPTION value='sk' >Slovenská republika</OPTION>
                    </select>
                    <button class="button primary place-right mt-5" onclick="addSupplier(); return false;">Přidat</button>
                </div>
            </div>
        </div>

<div class="grid" id="bankAccountList" style="width:600px; display:none">
    <div class="row">
        <div class="cell">
        <table id="datatableAccountList" class="display table row-hover compact" style="width:100%">
            <thead>
                <tr>
                    <th width="80">Předčísí</th>    
                    <th width="200">Číslo účtu</th>  
                    <th width="100">Kód banky</th>
                    <th width="60"></th>
                </tr>
            </thead>
        </table>
            
        </div>
    </div>
</div>

<div id="zalohyItemsTablePreview" style="display:none">
    <table class="table compact display row-hover">
        <thead>
            <tr>
                <th width="150">Částka</th>
                <th width="150">Splatnost</th>
            </tr>
        </thead>
        <tbody>
            
            <?php 
            if (is_array(@$zalohyItems)){
                foreach(@$zalohyItems as $k=>$v){
                    echo "<tr><td>".$v["amount"]."</td><td>".$v["date"]."</td></tr>";
                }
            }
                
            ?>
        </thead>
    </table>
</div>