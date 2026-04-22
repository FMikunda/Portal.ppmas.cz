<?php

// Musi Existovat InvoiceId

if (!isSet($invoice_id)){
    die("no invoice_id");
}

$invoice        = PodatelnaSvjGetInvoiceBasicById($invoice_id);
$polozky        = PodatelnaSvjGetInvoiceRozpocet($invoice);
$zalohyItems = Array();
$populateZalohyItems = false;
$populateInvoiceItems = false;

// Zobrazi se pokud jsme ve stavu zpracovani Prilohy (ne kontrola navrhu)
if ($attId){
    $attachment     = PodatelnaSvjGetEmailAttachmentById($attId);
    $extractData    = PodatelnaSvjGetInvoiceExractData($attachment["requestId"]);
    if (@$extractData["zalohyItems"]!=""){
        $zalohyItems=unserialize($extractData["zalohyItems"]);
        $populateZalohyItems = $polozky ? false : true;
    }
    if (@$extractData["invoiceItems"]!=""){
        $invoiceItems=unserialize($extractData["invoiceItems"]);
        $invoiceMatchItems = PodatelnaSvjGetInvoiceRozpocetMatchItems($invoice["subject_id"]);
        $populateInvoiceItems = $polozky ? false : true;
    }
    // Pokud nejsou polozky v SQL, pokus se nacist z extractu
    
    
}



if($invoice["druh_id"]==1){
    $zaloha=true;
    $nadpis = "Přidat položku";
    $script = "AddRow()";
  }else{
    $zaloha=false;
    $script = "AddRow()";
    $nadpis = "Přidat položku";
  }

if (IsSet($_POST["invoice_id"])){

}else{
    $formError = Array();
}

?>



<style>
    .showSplatnost{
        display:<?php echo $zaloha? "block" : "none";?>;
    }
</style>

<style>
   .table.row-hover tbody tr:hover,
    .table.row-hover .tbody tr:hover,
    .table.row-hover tbody .tr:hover,
    .table.row-hover .tbody .tr:hover {
    background-color: rgba(255, 100, 100, .3);
    cursor:pointer
}
    
 </style>

<form id="invoiceFinance" >
                <input type="hidden" name="action" value="podatelnasvj_save_finance"/>
                <input type="hidden" id="invoice_id" name="invoice_id" value="<?php echo $invoice_id?>" automcomplete="off"/>
                <input type="hidden" name="mode" value="<?php echo $mode;?>"/>
                <input type="hidden" name="skip" value="0" id="rozuctovani_skip"/>
                <div class="row border-bottom bd-gray">
                    <div class="cell-3">
                        <a href="#" onClick="AjaxReloadContent('ajax.php?action=form_invoice_header&invoice_id=<?php echo $invoice_id?>&mode=<?php echo $mode;?>','dataToDisplay')" class="button small alert"><span class="mif-arrow-left"></span>&nbsp; Základní informace</a>
                    </div>
                    <div class="cell-9">
                        <?php
                            if ($populateInvoiceItems){
                                echo "<div class='fg-cyan'><span class='mif-info'></span> Podařilo se vytěžit položky faktur, systém se pokusí je spárovat s položkami rozpočtu</div>";
                            }
                        ?>
                    </div>
                </div>
                <div class="row border-bottom bd-gray bg-lightGray">
                    <div class="cell-6"><h2 class="text m-2"> Rozúčtování faktury</h2></div>
                    <div class="cell-2 ">
                            <h5 class="text-light text-right m-1">Celková částka:</h4>
                            <h5 class="text-light text-right m-1">Chybí rozúčtovat:</h4>
                    </div>
                    <div class="cell-2">
                        <h5 class="text-light text-right m-1" id="totalAmountDisplay"><?php echo $invoice["totalAmount"]?> Kč</h5>
                        <h5 class="text-light text-right m-1" id="rozuctovanoAmountDisplay"> </h5></a>
                    </div>
                    <hr class="bg-darkGray"/>
                </div>
                <div class="row">
                    <div class="cell mr-10 ml-10">
                        <table class="table compact" id="polozkyTable">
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
                                $polozky = $polozky ? $polozky : Array(Array("prescript_id"=>"","castka"=>"0","dueDate"=>""));
                                $rozuctovano = 0;
                                if ($populateInvoiceItems){
                                    $items = $invoiceItems;
                                }else{
                                    $items = $polozky;
                                }
                                foreach($items as $polozka){
                                    $row++;
                                    $castka     = array_key_exists("castka",$polozka) ? $polozka["castka"]+0 : $polozka["amountValue"]+0;
                                    $showIcon   = array_key_exists("polozka1",$formError) ? "inline":"none";
                                    $polozkaValue = @$polozka["prescript_id"]>0 ? $polozka["prescript_id"] : "";
                                    $dueDate      = (@$polozka["dueDate"]!="") ? Date("d.m.Y",strtotime(@$polozka["dueDate"])) : "";
                                    $rozuctovano += $castka;
                                    if (@is_array($invoiceMatchItems) && $populateInvoiceItems){
                                        $polozkaValue = "";
                                        $resultColor = "fg-red";
                                        foreach($invoiceMatchItems as $k=>$v){
                                            if(strtolower(trim($v["invoiceText"])) == strtolower(trim($polozka["description"]))){
                                                $polozkaValue =  $v["prescript_id"];
                                                $resultColor = "fg-green";
                                            }
                                        }
                                    }
                                    echo "
                                    <tr id=\"row".$row."\">
                                    <td>".$row.".
                                        <select name=\"polozka[]\" class=\"validate\" data-validate=\"required\" id=\"polozka".$row."\" style=\"width:90%\" data-default-value='".$polozkaValue."'></select>";
                                    echo $populateInvoiceItems ? "<div  class=' text-small ".$resultColor." ml-10'>".$polozka["description"]."</div>" :"";
                                    echo "<span class=\"icon fg-red mif-warning mt-1 mif-2x\" id=\"polozka".$row."Icon\" style=\"display:".$showIcon."\"></span>
                                        <input type='hidden' name='row[]' value='".$row."'/>
                                        <input type='hidden' id='rowIndex".$row."' name='rowIndex[]' value='".@$polozka["id"]."'/>
                                        <input type='hidden' id='invoiceText".$row."' name='invoiceText[]' value='".@$polozka["description"]."'/>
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



                
                

    <input autocomplete='off' type="hidden"  id="form_zalohaInterval" value=""/>
    <input autocomplete='off' type="hidden"  id="lastRow" value="<?php echo $row;?>"/>
    <input autocomplete='off' type="hidden" id="rozuctovanoAmount" value="<?php echo $rozuctovano;?>"/>
    <input autocomplete='off' type="hidden" id="totalAmount" value="<?php echo $invoice["totalAmount"]?>" automcomplete="off"/>
</form>

<?php
    if ($nadpis!=""){
        echo "<button id='addRowButton' class='button primary ml-10' onClick='".$script."'>".$nadpis."</button>";
        echo "<button id='addExtractRowsButton' class='button yellow ml-10' style='display:none' onClick='AddExtractRows(); return false;'>Nahrát zálohy</button>";
    }
?>
<div class="text-center"><button id="submitButton" class="button large success" onClick='PodatelnaSvjSubmitFinance()'> Uložit rozúčtování</button></div>

<?php 
    echo $mode=="podatelna" ? "<div class='text-center'><button id='skipButton' class='button alert m-10' onClick='skipRozuctovani()'> <span class='mif-forward'></span>  Přeskočit rozúčtování</button></div>":"";
?>
<?php


if (@$extractData["zalohyItems"]!=""){

    echo "<div class='row border-bottom bd-gray'>
            <div class='cell-6'><h3 class='text-light m-2'>Seznam vytěžených záloh</h3></div>
            <hr class='bg-darkGray'/>
          </div>
          <div class='row'>
            <div class='cell-5 text-center '>
                <table id='zalohyTable' class='table compact striped row-hover' width='100%'>
                    <thead>
                        <tr>
                            <th>Datum</th>
                            <th>Částka</th>
                    </thead>
                </table>
            
            </div>
            <div class='cell-3 deug'>
                <a href='javascript:reloadZalohyTable()' id='reloadZalohyTableLink' style='display:none'><span class='mif-refresh mif-2x'></span> Obnovit data</a>
            </div>
        </div>";
}
?>


<script>
    
    var polozky     = AjaxLoad('json/invoice.php?action=getRozpocetPolozky&id=<?php echo $invoice_id?>','json');
    var zalohyItems = <?php echo (count(@$zalohyItems)>0 && $populateZalohyItems) ? json_encode($zalohyItems) : "[]"?>;
    var currentZalohyItems = zalohyItems;

function skipRozuctovani(){
    $("#rozuctovani_skip").val(1);
    submitForm("invoiceFinance","dataToDisplay");
}

function AddRows(rows){
    // k row pridana jednicka - zaciname od nuly
    for (var row = parseInt($("#lastRow").val()); row < rows; row++){
      AddRow(1);
    }
    console.log(updateCastkaCelkem());
  }

function AddExtractRows(){
    if(currentZalohyItems.length>0){
        var rows = parseInt($("#lastRow").val());
        if (rows == 1){
            AddRows(currentZalohyItems.length);
            var row=1;
            $.each(currentZalohyItems,function(){
                $("#castka"+ row).val(this.amount);
                console.log(this.date+` - `+convertDatetoCz(this.date));
                $("#dueDate"+ row).val(convertDatetoCz(this.date));
                formatCurrency("#castka"+ row);
                row++;
            });
        }
        // Automaticky uprav Celkovou castku tak, aby sedelo s chybi vyuctovat
        updateCelkovaCastkaZalohy();
        // nasledne uprav castku celkenm (chybi rozuctovat) => vrati nulu
        updateCastkaCelkem();
        
        
        
    }
    $("#addExtractRowsButton").toggle();
    
    
}

// Upravi celkovou castku na sumu zaloh
function updateCelkovaCastkaZalohy(){
    var rozuctovano = 0;
    $("input[id^='castka']").each(function(i,obj){
        var val =  this.value.replace(/\s+/g, '');
        rozuctovano += val!="" ? parseFloat(val) : 0;
        console.log(val);
        });
     $("#totalAmount").val(rozuctovano);
     $("#totalAmountDisplay").html(rozuctovano);
     $("#totalAmountDisplay").formatCurrency({
            symbol: 'Kč',
            digitGroupSymbol : ' ',
            positiveFormat: '%n %s',
            negativeFormat: '-%n %s',
        });
    //console.log(rozuctovano +" -"+ total);
}

function AddRow(multi = 0){
    var old = parseInt($("#lastRow").val());
    var row = old+1;
    var splatnost = <?php echo $zaloha ? 1 : 0;?>;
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
    $("#polozka" + row).val($("#polozka1").val()).trigger("change");
    $("#lastRow").val(row); // Update LastRow
    $("#dueDate"+row).datepicker();
    
    if (multi == 1){
        $("#castka"+row).val($("#castka1").val());
       
        if ($("#dueDate1").val() != ""){
            var dateParts = $("#dueDate1").val().split(".");
            var dateObj = new Date(+dateParts[2], dateParts[1] - 1, +dateParts[0]);
            var months = $('#form_zalohaInterval').val()=='Q' ? (old * 3) : old; // dalsi obdobi podle toho jestli je Kvartal/Mesic
            $("#dueDate"+row).val(addMonths(dateObj,months));
        }else{
            $("#dueDate"+row).val("");
        }
        
    }else{
        updateCastkaCelkem();
    }
}

function addRemaining(){
    var old = parseInt($("#lastRow").val());
    console.log(old);
    console.log($("#castka"+old).val());
    console.log(  $("#rozuctovanoAmount").val());
    if (old == 0){
        $("#castka"+old).val(parseFloat($("#totalAmount").val()));
    }else{
        $("#castka"+old).val(parseFloat($("#totalAmount").val() - $("#rozuctovanoAmount").val()));
        formatCurrency("#castka"+old);
    }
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


function addMonths(date, months) {
    var d = date.getDate();
    date.setMonth(date.getMonth() + months);
    if (date.getDate() != d) {
      date.setDate(0);
    }
    var dateString = date.getDate().toString().padStart(2,'0') +"."+(date.getMonth()+1).toString().padStart(2,'0') +"."+ date.getFullYear();
    return dateString;
}



function updateCastkaCelkem(){
    var rozuctovano = 0;
    var total = parseFloat($("#totalAmount").val());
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
        $("#submitButton").show();
    }else{
        $("#rozuctovanoAmountDisplay").removeClass("fg-green");
        $("#rozuctovanoAmount").val(rozuctovano);
        $("#rozuctovanoAmountDisplay").html(parseFloat($("#totalAmount").val() - rozuctovano));
        $("#rozuctovanoAmountDisplay").formatCurrency({
                symbol: 'Kč',
                digitGroupSymbol : ' ',
                positiveFormat: '%n %s',
                negativeFormat: '-%n %s',
        });
        $("#rozuctovanoAmountDisplay").html('<a href="#" class="fg-orange" onClick="addRemaining()">'+ $("#rozuctovanoAmountDisplay").html() +'</a>');    
        $("#addRowButton").show();
        $("#submitButton").hide();
    }
    
}


function reloadZalohyTable(){
    currentZalohyItems = zalohyItems;
    $("#zalohyTable").DataTable().clear();
    $("#zalohyTable").DataTable().destroy();
    var zalohyTable = $("#zalohyTable");
    zalohyTable.DataTable ({
        "data" : currentZalohyItems ,
        'bFilter':false,
        'bInfo':false,
        'bPaginate':false,
        "columns" : [
            { "data" : "date" },
            { "data" : "amount" }
        ],
        rowCallback: function(row, data) {
            $(row).attr('title', 'Kliknutím odstraníte řádek');
        }
    });
    $("#reloadZalohyTableLink").hide();
 }





$(document).ready(function(){
    $("select[id^='polozka']").on("select2:select",function(e){    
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
   
   $("input.formatNumberOnly").on("input",function (e) {
       formatNumberOnly("#"+this.id);
   });

   $("select").on("change",function(e){
        var rows = parseInt($("#lastRow").val());
        if (rows == 1 && currentZalohyItems.length>0){
            $("#addExtractRowsButton").toggle();
        }
   });

     //Load  datatable
    var zalohyTable = $("#zalohyTable");
    reloadZalohyTable();

    $('#zalohyTable').on('click', "tr", function () {
        var table = $("#zalohyTable").DataTable();
        var newArray = [];

        table.row($(this)).remove().draw();
        table.rows().data().each(function (val,index) {
            newArray.push({'date':val.date,'amount':val.amount});
        });
        currentZalohyItems = newArray;
        $("#reloadZalohyTableLink").show();
    });
   
    updateCastkaCelkem();
});



</script>

