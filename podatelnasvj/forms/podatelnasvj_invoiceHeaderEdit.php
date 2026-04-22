<?php

if (!securityCheckRoleAccess(Array("podatelna"))){
    die("access denied");
  }

$invoice = PodatelnaSvjGetInvoiceBasicById($id);
if (!IsSet($formError)) $formError=Array();

?>
<div class="grid">
        <form name="invoiceHeader" action="savedata.php" id="invoiceHeaderForm" method="POST">
                <input type="hidden" autocomplete='off' name="action" value="podatelnasvj_edit_invoice_header"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$invoice["id"];?>"/>
                <input type="hidden" name="type" value="" id="form_type"/>
                <div class="row border-bottom bd-gray">
                    <div class="cell "><h2 class="text ml-2 m-0 mt-1">Editovat hlavičku faktury</h2></div>
                    <hr class="bg-darkGray"/>
                </div>
     
               
                <div class="row bg-lightGray">

                    <!-- Dodavatel -->
                    <div class="cell-6 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "vendorId";
                                $value = IsSet($_POST[$item]) ? $_POST[$item] : $invoice[$item] ;
                                $showIcon = array_key_exists("vendorId",$formError) ? "inline":"none";
                                echo "<h5 class=\"m-0 mt-1\" id=\"formVendorLabel\">Dodavatel ";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formVendorIcon\" style=\"display:".$showIcon."\"></span>";
                                echo "</h5>";        
                                
                                echo "<SELECT class='validate' autocomplete='off'  data-type=\"select2\" data-function=\"createSelect2Vendor\" data-validate=\"required\" id='formVendor' name=\"vendorId\" class=\"\" style='width:98%'>";
                                echo "<OPTION value=\"\"></OPTION>";    
                                echo listVendors($value);
                                echo "</SELECT>";
                            ?>
                        </div>
                    </div>
                        <!-- Typ Faktury -->
                        <div class="cell-3 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                              $item = "typId";
                              $value = IsSet($_POST[$item]) ? $_POST[$item] : $invoice[$item] ;
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                echo "<h5 class=\"m-0 mt-1\" id=\"formTypLabel\">Typ Faktury ";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formTypIcon\" style=\"display:".$showIcon."\"></span>";
                                echo "</h5>";       
                            ?>
                            <SELECT class="validate" autocomplete='off'  data-type="select2" data-function="createSelect2Typ" data-validate="required" id="formTyp" name="typId" style="width:95%">>
                                <OPTION value=""></OPTION>
                                <?php echo PodatelnaSvjGetListTyp($value);?>
                            </SELECT>
                        </div>
                    </div>
                     <!-- Variabilni symbol -->
                    <div class="cell-3 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                            $item = "variableSymbol";
                            $value = IsSet($_POST[$item]) ? $_POST[$item] : $invoice[$item] ;
                            $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                echo"<h5 class=\"m-0 mt-1\" id=\"formVariableSymbolLabel\">Variabilní symbol";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formVariableSymbolIcon\" style=\"display:".$showIcon."\"></span>";
                                echo "</h5>";  
                            ?>
                            <input type="text" autocomplete='off'  class="metro-input validate" data-validate="number" id="formVariableSymbol" name="variableSymbol" value="<?php echo $value;?>"/>
                        </div>
                    </div>
                </div>
                
                <div class="row bg-lightGray">
                 
                    <!-- bankovni ucet -->
                    <div class="cell-6 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "bankAccountNumber";
                                $value = IsSet($_POST[$item]) ? $_POST[$item] : $invoice[$item] ;
                                $showIcon = (array_key_exists("bankAccountPrefix",$formError) || array_key_exists("bankAccountNumber",$formError) || array_key_exists("bankAccountCode",$formError))? "inline":"none";
                                echo "<h5 class=\"m-0 mt-1\" id=\"formBankAccountLabel\" >Bankovní spojení";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formBankAccountIcon\" style=\"display:".$showIcon."\" alt=\"".@$formError[($item)]."\"></span>";
                                echo "</h5>";
                            ?>
                            <div class="inline-form row">
                                <?php 
                                    $item = "bankAccountPrefix";
                                    $value = IsSet($_POST[$item]) ? $_POST[$item] : $invoice[$item] ;
                                ?>
                                <input type="text" autocomplete='off' class="metro-input text-right formatNumberOnly validate" data-validate="number"  data-optional="true"  data-group="formBankAccount" data-groupCheckId="formBankAccountNumber,formBankAccountCode"  id="formBankAccountPrefix" name="bankAccountPrefix"  style="width:60px" value="<?php echo $value;?>" />
                                <?php
                                    $item = "bankAccountNumber";
                                    $value = IsSet($_POST[$item]) ? $_POST[$item] : $invoice[$item] ;
                                ?>
                                -
                                <input type="text" autocomplete='off' class="metro-input text-right formatNumberOnly validate" data-validate="number"  data-group="formBankAccount" data-groupCheckId="formBankAccountCode,formBankAccountPrefix" id="formBankAccountNumber" name="bankAccountNumber"  style="width:110px" value="<?php  echo $value;?>"/>
                                <?php 
                                    $item = "bankAccountCode";
                                    $value = IsSet($_POST[$item]) ? $_POST[$item] : $invoice[$item] ;
                                ?>
                                /
                                <input type="text" autocomplete='off' class="metro-input text-right formatNumberOnly validate" data-validate="number"  data-group="formBankAccount" data-groupCheckId="formBankAccountNumber,formBankAccountPrefix" id="formBankAccountCode" name="bankAccountCode" style="width:55px" value="<?php echo $value;?>" />
                            </div>
                        </div>
                    </div>
                    <!-- Datum vystaveni -->
                    <div class="cell-3 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "invoiceDate";
                                $value = IsSet($_POST[$item]) ? $_POST[$item] : DateTime::createFromFormat('Y-m-d', $invoice[$item])->format("d.m.Y") ;
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";

                               
                                echo "<h5 class=\"m-0 mt-1\" id=\"formInvoiceDateLabel\">Datum vystavení";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formInvoiceDateIcon\" style=\"display:".$showIcon."\"></span>";
                                echo "</h5>";  
                            ?>
                            <input type="text" autocomplete='off'  class="metro-input validate" data-validate="required" id="formInvoiceDate" name="invoiceDate" value="<?php echo $value?>"/>
                        </div>
                    </div>
                    <!-- Datum splatnosti -->
                    <div class="cell-3 border-left bd-gray border-bottom p-0">
                        <div class="cell bd-gray mr-2 ml-2">
                            <?php
                                $item = "dueDate";
                                $value = IsSet($_POST[$item]) ? $_POST[$item] : DateTime::createFromFormat('Y-m-d', $invoice[$item])->format("d.m.Y") ;
                                $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                                echo "<h5 class=\"m-0 mt-1\" id=\"formDueDateLabel\">Datum splatnosti";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formDueDateIcon\" style=\"display:".$showIcon."\"></span>";
                                echo "</h5>";
                            ?>
                            <input type="text" autocomplete='off' class="metro-input validate" data-validate="required"  id="formDueDate" name="<?php echo $item;?>" value="<?php echo $value;?>"/>
                        </div>
                    </div>
                </div>

              
                <div class="row bg-lightGray">
                    <!-- Text faktury -->
                 <div class="cell border-left bd-gray border-bottom">
                        <div class="m mr-2 ml-2">
                            <?php
                            $item = "invoiceText";
                            $value = IsSet($_POST[$item]) ? $_POST[$item] : $invoice[$item] ;
                            $showIcon = array_key_exists($item,$formError) ? "inline":"none";
                            
                                echo"<h5 class=\"m-0 mt-1\" id=\"formInvoiceTextLabel\">Text faktury";
                                echo "<span class=\"icon fg-red mif-warning\" id=\"formInvoiceTextIcon\" style=\"display:".$showIcon."\"></span>";
                                echo "</h5>";  
                            ?>
                            <input type="text" autocomplete='on'  class="metro-input validate" data-validate="required" id="formInvoiceText" name="invoiceText" value="<?php echo $value;?>"/>
                        </div>
                    </div>
                </div>

                <div class="row">
                        <div class="cell text-center m-4">
                            <button class="button large warning mr-3" onclick="$('#form_type').val('saveonly');  return PodatelnaSvjSubmitHeadEdit('saveonly');" id="saveButton">Uložit</button>
                        </div>
                        <div class="cell text-center m-4">
                            <button class="button large success mr-3" onclick="$('#form_type').val('save&return'); return PodatelnaSvjSubmitHeadEdit('save&return');" id="saveButton">Uložit a vrátit správci</button>
                        </div>
                    </div>
            </form> <!-- End of InvoiceHeader ID -->

            

<script>
 $(document).ready(function(){

    
    createSelect2Druh();
    createSelect2Typ();
    createSelect2Vendor();
   

    $("#formInvoiceDate").datepicker({
            showButtonPanel: true
        });
        $("#formDueDate").datepicker({
            showButtonPanel: true
        });
    
   


});

</script>
