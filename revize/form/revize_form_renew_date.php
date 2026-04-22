<?php 
$color = $revize["supplier_confirm_date"]=="" ? "gray" : "cyan";
$allowEdit = $revize["supplier_confirm_date"]=="" ? false: true;

?>


<div class="border bd-green m-1 bg-white border-radius-10">
    <div class="bg-green pt-1 pb-1 border-radius-10">
        <h2 class="text-light m-2 fg-white">Datum platnosti protokolu </h2>
    </div>
    <div class="grid" style="height:10rem">
        <div class="row mr-3 ml-3 mt-5">
            <div class="cell-7 ">
                <h5 class='fg-green'><span class='mif-calendar'></span> Datum Od: <br/></h5>
            </div>
            <div class='cell-5'>
                <input type="text" autocomplete='off'  class="metro-input text-center bd-amber" id="form_validFrom" name="validFrom" value="" style="width:300"/>
                <input type="hidden" autocomplete='off'  class="metro-input text-center bd-amber" id="form_validTill" name="validTill" value=""/>
                
            </div>
        </div>
        <div class="row mr-3 ml-3">
            <div class='cell'>
                
            </div>
        </div>
        <div class="row mr-3 ml-3">
            <div class="cell-7">
                <h5 class='fg-red'><span class='mif-calendar'></span> Datum Do:</h5>
            </div>
            <div class='cell-5'>
                <h5 class='text-center text-bold' id='validTillText'></h5>
            </div>
        </div>
    </div>
</div>

<script>
       $("#form_validFrom").datepicker({
            showButtonPanel: true,
            onSelect: function(dateText) {
                var date = moment(dateText,"DD.MM.YYYY");
                if (date.isValid()){
                    console.log(date);
                    unit = $("#form_unit").val()=="R" ? "Y" : $("#form_unit").val();
                    var newDate = moment(date).add($("#form_interval").val(),unit);
                    $("#validTillText").text(moment(newDate).format("DD.MM.YYYY"));
                    $("#form_validTill").val(moment(newDate).format("DD.MM.YYYY"));
                }else{
                    console.log("Unable to get a date from "+ dateText);
                }
                
    }

        });
</script>