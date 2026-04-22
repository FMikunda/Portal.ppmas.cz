<?php
if (!securityCheckRoleAccess(Array())){
    die("access denied");
}


if (!IsSet($formError)) $formError=Array();

$subject = GetSubject($id);

$data = GetSubjectCardHeader($id);

$sprava_od      = @$data["sprava_od"]!="" ? DateTime::createFromFormat("Y-m-d", $data["sprava_od"])->format("d.m.Y") : "";
$pasportizace   = @$data["pasportizace"]==1 ? "CHECKED" : "";
?>


<div class="grid">
   
    <div class="row border-bottom bd-gray">
        <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Základní informace</h2></div>
        <hr class="bg-darkGray"/>
    </div>

    <div class="row">
        <form name="revizeHeader" action="savedata.php" id="subjectcard_head" method="POST">
        <input type="hidden" autocomplete='off' name="action"       id="form_action" value="subjectcard_head"/>
        <input type="hidden" autocomplete='off' name="id"           id="form_item_id" value="<?php echo $id?>"/>
        <input type="hidden" autocomplete='off' name="source"       id="form_source" value="<?php echo @$source ?>"/>

         <div class="grid">
            <div class="row" style="width:600px !important">
                <div class="cell-5 text-right">
                    <h5 class="">Název objektu</h5>
                    
                </div>
                <div class="cell-7 text-center">
                        <h6><?php echo $subject["address_street"];?></h6>
                </div>
            </div>
            <div class="row" style="width:600px !important">
                <div class="cell-5 text-right">
                    <h5 class="">Typ vlastnictví</h5>
                </div>
                <div class="cell-7 text-center">
                    <select name="vlastnictvi" class="validate"  data-validate='required' data-type='select2' id="form_vlastnictvi"  style='width:98%'>
                        <option value=""></option>
                        <option value="osobní" <?php echo  @$data["vlastnictvi"]=="osobní" ? "SELECTED" : "";?>>Osobní</option>
                        <option value="Družstevní" <?php echo  @$data["vlastnictvi"]=="Družstevní" ? "SELECTED" : "";?>>Družstevní</option>
                    </select>
                </div>
            </div>
             <div class="row" style="width:600px !important">
                <div class="cell-5 text-right">
                    <h5 class="">Pasportizace</h5>
                </div>
               <div class="cell-7 text-center">
				    <input type='checkbox' <?php echo $pasportizace;?> name='pasportizace' id='pasportizace' data-role='checkbox' value='1'   data-cls-caption='text-bold' data-caption=''/></div>
			    </div>
            </div>
            <div class="row" style="width:600px !important">
                <div class="cell-5 text-right">
                    <h5 class="">Ve správě od:</h5>
                </div>
                <div class="cell-7 text-center">
                    <input type="text" autocomplete='off' class="validate"  data-validate='required'  class="metro-input text-center" id="form_sprava_od" name="sprava_od" value="<?php echo $sprava_od;?>" style="width:300"/>
                </div>
            </div>

          
            <div class="row" style="width:600px !important">
                <div class="cell-5 text-right">
                    <h5 class="">Email výboru</h5>
                </div>
               <div class="cell-7 text-center">
				    <input type="text" autocomplete='off' class="validate"  data-validate='required' class="metro-input text-center" id="email" name="email" value="<?php echo  @$data["email"];?>" style="width:"/>
			    </div>
            </div>

            <div class="row" style="width:600px !important">
                <div class="cell-5 text-right">
                    <h5 class="">Počet vchodů / bytů</h5>
                </div>
               <div class="cell-3 text-center">
				    <input type="text" autocomplete='off' class="validate"  data-validate='number' placeholder='Počet vchodů' class="metro-input text-center" id="vchodu" name="vchodu" value="<?php echo  @$data["vchodu"];?>" style="width:"/>
			    </div>
                <div class="cell text-center">
				    /
			    </div>
                <div class="cell-3 text-center">
				    <input type="text" autocomplete='off' class="validate"  data-validate='number' placeholder='Počet bytů'  class="metro-input text-center" id="bytu" name="bytu" value="<?php echo  @$data["pocet_bytu"];?>" style="width:"/>
			    </div>
            </div>

            <div class="row">
                <div class="cell text-center m-4">
                    <button class="button large success mr-3" onclick="adminSubjectCardDataSubmit('subjectcard_head'); return false;" id="saveButton">Uložit</button>
                </div>
            </div>

        </div>



    </div>
</div>


<script>

    $(document).ready(function(){
  
        $("#form_vlastnictvi").select2({
            placeholder:"Zvolte Vlastnictví",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
        });
          $("#form_sprava_od").datepicker({
            showButtonPanel: true
        });

});
</script>