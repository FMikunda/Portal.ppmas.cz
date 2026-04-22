<?php

if (!securityCheckRoleAccess(Array("podatelna"))){
    die("access denied");
  }

  $invoice        = PodatelnaSvjGetInvoiceBasicById($id);
  $polozky        = PodatelnaSvjGetInvoiceRozpocet($invoice);
if (!IsSet($formError)) $formError=Array();

?>

<style>
    .showSplatnost{
        display:<?php echo $invoice["druh_id"]==1 ? "block" : "none";?>;
    }
</style>
<div class="grid">
        <form name="invoiceHeader" action="savedata.php" id="invoiceFinanceForm" method="POST">
                <input type="hidden" autocomplete='off' name="action" value="podatelnasvj_edit_invoice_finance"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$invoice["id"];?>"/>
                <div class="row border-bottom bd-gray">
                    <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Editovat rozúčtování faktury</h2>
                </div>
                    <hr class="bg-darkGray"/>
                </div>
     
               
                <div class="row bg-lightGray">
                    <div class="cell-3 ">
                            <h4 class="text-light text-right m-1">Celková částka:</h4>
                    </div>
                    <div class="cell-3 ">
                        <input type="text" id="totalAmount" name="totalAmount" value="<?php echo $invoice["totalAmount"]?>" />                            
                    </div>
                    <div class="cell-6 ">
                        <h4 class="text-light text-right m-1">Chybí rozúčtovat: <span id="rozuctovanoAmountDisplay"></span></h4>
                    </div>
                    
                </div>
                   
                <div class="row">
                    <div class="cell mr-10 ml-10">
                        <table class="table compact" id="polozkyTable" style=" overflow:auto;">
                            <thead>
                                <tr>
                                    <th width="60%">Položka rozpočtu</th>
                                    <th width="20%">Částka</th>
                                    <th width="20%" class='showSplatnost'>Splatnost</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>


                            <?php
                                $row=0;
                                $rozuctovano = 0;
                                foreach($polozky as $polozka){
                                    $row++;
                                    $castka     = array_key_exists("castka",$polozka) ? $polozka["castka"]+0 : $polozka["amountValue"]+0;
                                    $showIcon   = array_key_exists("polozka1",$formError) ? "inline":"none";
                                    $polozkaValue = @$polozka["prescript_id"]>0 ? $polozka["prescript_id"] : "";
                                    $dueDate      = (@$polozka["dueDate"]!="") ? Date("d.m.Y",strtotime(@$polozka["dueDate"])) : "";
                                    $rozuctovano += $castka;
                                   
                                    echo "
                                    <tr id=\"row".$row."\">
                                    <td>".$row.".
                                        <select name=\"polozka[]\" class=\"validate select2\" data-type=\"select2\"  data-validate=\"required\" id=\"polozka".$row."\" style=\"width:90%; z-index:99999\" data-default-value='".$polozkaValue."'></select>";
                                    echo "<span class=\"icon fg-red mif-warning mt-1 mif-2x\" id=\"polozka".$row."Icon\" style=\"display:".$showIcon."\"></span>
                                        <input type='hidden' name='row[]' value='".$row."'/>
                                        <input type='hidden' id='rowIndex".$row."' name='rowIndex[]' value='".@$polozka["id"]."'/>
                                    </td>
                                    <td>
                                        <input type='text' autocomplete='off' class='metro-input text-right formatCastka validate' data-validate='decimal' id='castka".$row."' name='castka[]' value='".@$castka."'/>
                                    </td>
                                    <td class='showSplatnost'>
                                        <input type='text' autocomplete='off'  class='metro-input text-small small' id='dueDate".$row."' name='dueDate[]' value='".$dueDate."'/>
                                        <script>
                                            $(\"#dueDate".$row."\").datepicker({});
                                        </script>
                                    </td>
                                    <td>";
                                    echo $row>1 ? "<a href='#' tabindex='-1' onClick='RemoveRow(".$row.")'><span class='mif-cancel fg-red'></span></a>" : "";
                                    echo "</td></tr>";
                                }
                            ?>
                                
                            </tbody>
                        </table>
                    </div>
                   
                </div>
                <div class="row">
                    <div class="cell">
                        <button id='addRowButton' class='button primary ml-10' onClick='AddRow(0); return false;'>Přidat položku</button>
                    </div>
                </div>





                <div class="row" id="submitButtons">
                        <div class="cell text-center m-4">
                            <button class="button large warning mr-3" onclick="$('#form_type').val('saveonly'); return PodatelnaSvjSubmitFinanceEdit('saveonly');" id="saveButton">Uložit</button>
                        </div>
                        <div class="cell text-center m-4">
                            <button class="button large success mr-3" onclick="$('#form_type').val('save&return'); return PodatelnaSvjSubmitFinanceEdit('save&return');" id="saveButton">Uložit a vrátit správci</button>
                        </div>
                    </div>

                    <input autocomplete='off' type="hidden"  id="lastRow" value="<?php echo $row;?>"/>
                    <input autocomplete='off' type="hidden" id="rozuctovanoAmount" value="<?php echo $rozuctovano;?>"/>
                    <input type="hidden" name="type" value="" id="form_type"/>
            </form> <!-- End of InvoiceHeader ID -->

            

<script>
    var polozky = AjaxLoad('json/invoice.php?action=getRozpocetPolozky&id=<?php echo $id?>','json');

    $(document).ready(function(){
        $("select[id^='polozka']").on("select2:select",function(e){    
            updateCastkaCelkem();
        });
        $("select[id^='polozka']").on("select2:clear",function(e){    
            updateCastkaCelkem();
        });

        $("select[id^='polozka']").each(function(i,obj){
            $(this).select2({ data:polozky,placeholder:'Vyberte položku rozpočtu',allowClear:true});
            if ($(this).attr("data-default-value") > 0){
                $(this).val($(this).attr("data-default-value")).trigger('change');
            }else{
                $(this).val(null).trigger('change');
            }

        }); 
        $("#formDueDate").datepicker({
            showButtonPanel: true
        });

        $("input[id^='castka']").each(function(i,obj){
            formatCurrency("#"+ obj.id);
        });                

        $("#totalAmountDisplay").formatCurrency({
            symbol: 'Kč',
            digitGroupSymbol : ' ',
            positiveFormat: '%n %s',
            negativeFormat: '-%n %s',
        });

        // Povoli vstup jenom cisla, znamenka minus a carky
        $("form").on("input",".formatCastka",function (e) {
                formatCastka(this);
        });

        $("form").on("focusout",".formatCastka",function () {
            formatCurrency("#"+ this.id);
            updateCastkaCelkem();
        });
        $("#totalAmount").on("focusout",function () {
            formatCurrency("#"+ this.id);
            updateCastkaCelkem();
        });
        
        $("input.formatNumberOnly").on("input",function (e) {
            formatNumberOnly("#"+this.id);
        });

        $("select").on("change",function(e){
            var rows = parseInt($("#lastRow").val());
            if (rows == 1 && currentZalohyItems.length>0){
                $("#addExtractRowsButton").toggle();
            }
        });

        updateCastkaCelkem();
    });


    function addRemaining(){
        var last = parseInt($("#lastRow").val());
        console.log(last);
        console.log($("#castka"+last).val());
        var total =  parseFloat($("#totalAmount").val().replace(/\s+/g, ''));
        if (last == 0){
            $("#castka"+last).val(total);
        }else{
            $("#castka"+last).val(total - $("#rozuctovanoAmount").val());
        }
        formatCurrency("#castka"+last);
        updateCastkaCelkem();
    
}

function RemoveRow(id){
    
    if($("#rowIndex"+ id).val() > 0){
        var url = 'savedata.php?action=podatelnasvj_remove_finance&invoice_id='+ $("#invoice_id").val() +'&rowIndex='+ $("#rowIndex"+ id).val();
        console.log(url);
        var data = AjaxLoad(url,'json');
        console.log(data);
        if (data.result == true){
            var notify = Metro.notify;
            notify.setup({
                width: 300,
                duration: 1000,
                animation: 'easeOutBounce'
            });
            notify.create("O.K. - Záznam odstraněn","Notifikace",{cls:"success"});
            notify.reset();
        }
        
    }
    
    $("#row"+ id).remove();
    updateCastkaCelkem();
}

function AddRow(multi = 0){
    var old = parseInt($("#lastRow").val());
    var row = old+1;
    // Row Template
    var data = `<tr id=\"row`+ row +`\">
                    <td>`+ row +`.<select name="polozka[]" class="validate" data-validate="required" id="polozka`+ row +`" style="width:90%"></select> <span class="icon fg-red mif-warning mt-1 mif-2x" id="polozka`+ row +`Icon" style="display:none"></span><input type="hidden" name="row[]" value="`+ row +`"/><input type="hidden" id="rowIndex`+ row +`" name="rowIndex[]" value=""/></td>
                    <td><input type="text" autocomplete="off" class="metro-input text-right formatCastka validate" data-validate="decimal" id="castka`+ row +`" name="castka[]" value=""/></td>
                    <td  class="showSplatnost"><input type="text" autocomplete="off"  class="metro-input "id="dueDate`+ row +`" name="dueDate[]" value=""/></td>
                    <td><a href="#" tabindex="-1" onClick="RemoveRow(`+ row +`)"><span class="mif-cancel mif-2x fg-red"></span></a></td>
                </tr>`;
    
    // add row and update data
    $("#polozkyTable").append(data)
    $("#polozka" + row).select2({data:polozky,placeholder:"Vyberte položku rozpočtu"});
    $("#polozka" + row).val("").trigger("change");
    $("#lastRow").val(row); // Update LastRow
    $("#dueDate"+row).datepicker();
    updateCastkaCelkem();
    return false;
}

function updateCastkaCelkem(){
    var rozuctovano = 0;
    console.log($("#totalAmount").val());
    var total =  parseFloat($("#totalAmount").val().replace(/\s+/g, ''));
    //var total = parseFloat($("#totalAmount").val());
    var polozkaNoValue = 0;
    $("input[id^='castka']").each(function(i,obj){
        var val =  this.value.replace(/\s+/g, '');
        rozuctovano += val!="" ? parseFloat(val) : 0;
        });
    $("select[id^='polozka']").each(function(i,obj){
        console.log("Select:"+$(this).val());
        if ($(this).val() == null){
            polozkaNoValue++;
        };
    });
        rozuctovano = Math.round(rozuctovano *100)/100; //dostraneni problemu se zaokrouhlenim u float
        var rozdil = total - rozuctovano;
        console.log(total, rozuctovano, rozdil, polozkaNoValue);
    if (rozuctovano == total && polozkaNoValue==0){
        console.log("OK");
        $("#rozuctovanoAmountDisplay").addClass("fg-green");
        $("#rozuctovanoAmountDisplay").html('<span class="mif-checkmark"></span> Rozúčtováno');
        $("#addRowButton").hide();
        $("#submitButtons").show();
    }else{
        $("#rozuctovanoAmountDisplay").removeClass("fg-green");
        $("#rozuctovanoAmount").val(rozuctovano);
        $("#rozuctovanoAmountDisplay").html(rozdil);
        $("#rozuctovanoAmountDisplay").formatCurrency({
                symbol: 'Kč',
                digitGroupSymbol : ' ',
                positiveFormat: '%n %s',
                negativeFormat: '-%n %s',
        });
        $("#rozuctovanoAmountDisplay").html('<a href="#" class="fg-orange" onClick="addRemaining()">'+ $("#rozuctovanoAmountDisplay").html() +'</a>');    
        $("#addRowButton").show();
        $("#submitButtons").hide();
    }
    
}


</script>
