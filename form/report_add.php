<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

    $source = IsSet($_GET["source"]) ? $_GET["source"] : ""; 
    
    switch($source){
        // Nahrani potvrzeni o provedeni praci
        case "dokument":
            
        break;
        case "revizeDetail":
            
        break;
        default:
            
    }



?>

    <script src="<?php echo  $portal["urlPath"]?>/js/upload.js"></script>
<div class="grid p-1" style="min-width:400px !important;">
    <div class="row">
        <h2>Přidat Report </h2>
        <hr class="bg-dark"/>
    </div>

<div class="grid">
    <div class="row ">
        <div id="documentHeaderForm" class="cell-10 offset-1 bg-grey text-center p-3 border bd-darkGray border-radius-10">
            <h4 class='text-left m-0 p-0'>Základní informace</h4>
            <div id="" style="height:4rem" class="text-center p-3">
                    <select name='subject_id'  id="document_upload_subject_id" style="width:100%" onChange="ReportCheckData()">
                        <option></option>
                            <?php echo listSubjects(Array("spravce"),null); ?>
                    </select>
            </div>

            <div id="" style="height:4rem" class="text-center p-3">
                    <select name='report_type' id="document_upload_report_type" style="width:100%" onChange="ReportCheckData()">
                        <option></option>
                            <?php 
                                   $types = SQL_GetTableEnumValues("doc_report","report_type");
                                   foreach($types as $type){
                                        echo "<OPTION value='".$type."'>".$type."</OPTION>";
                                   }
                                
                                ?>
                    </select>
            </div>

            <div class="row">
                <div class="cell-6 ">
                    <h6 class='mt-2 text-light text-right fg-drakGrey'><span class='mif-calendar'></span> Datum reportu:</h6>
                </div>
                <div class='cell-6'>
                    <input type="text" autocomplete='off'  class="metro-input text-center bd-red" id="report_date" name="report_date" value="" style="width:300" onChange="ReportCheckData()"/>
                    
                </div>
            </div>

            <div class="row" style="display:none" id="row_report_kvartalni">
                <div class="cell-6 ">
                    <h6 class='mt-2 text-light text-right fg-drakGrey'><span class='mif-calendar'></span> Kvartál:</h6>
                </div>
                <div class='cell-3'>
                    <SELECT id="report_kvartal_q" name="report_kvartal_q" style="width:100%" onChange="ReportCheckData()">
                        <OPTION value=""></OPTION>
                        <OPTION value="1">1. Kvartál</OPTION>
                        <OPTION value="2">2. Kvartál</OPTION>
                        <OPTION value="3">3. Kvartál</OPTION>
                        <OPTION value="4">4. Kvartál</OPTION>
                    </SELECT>
                </div>
                <div class='cell-1'>
                    /
                </div>
                <div class='cell-2'>
                    <SELECT id="report_kvartal_y" name="report_kvartal_y" style="width:100%" onChange="ReportCheckData()">
                        <OPTION value=""></OPTION>
                       <?php
                       $current = (int)Date("Y");
                       $years = Array($current-1,$current,$current+1);
                            foreach($years as $year){
                                echo "<OPTION value='".$year."'>".$year."</OPTION>";
                            }
                       
                       ?>
                    </SELECT>
                </div>

            </div>

           
        </div>
    </div>
       
    <div class="row mt-2 " id="uploadAreaRow" style='display:none'>
        <div class="cell-10 offset-1 p-3 op-yellow-hi text-center p-3 border bd-darkGray border-radius-10">
            <div id="uploadArea" style="height:6rem" class=""  data-source="<?php echo $source;?>" data-action="report_add">
                    <div id="uploadAreaIcon" class="mif-folder-open mif-4x fg-cyan "></div>
                    <div id="uploadAreaText"><a href="#" id="uploadLink">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení</div>
                    <input type="file" name="file" id="uploadFile" style="display:none"/>
            </div>
        </div>
    </div>

</div>
    <script>
        
    $(document).ready(function(){
        $("#report_date").datepicker({
            showButtonPanel: true,
        });

       $("#document_upload_subject_id").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1
        });
        $("#report_kvartal_q").select2({
            placeholder:"Kvartál",
            allowClear:1
        });
        $("#report_kvartal_y").select2({
            placeholder:"Rok",
            allowClear:1
        });
        
        $("#document_upload_report_type").select2({
            placeholder:"Zvolte Typ reportu",
            allowClear:1
        });


    $("#document_upload_report_type").on("select2:select",function(e){     
        $("#row_report_kvartalni").hide();
        if ($(this).val()=="Report kvartální"){
            $("#row_report_kvartalni").show();
        }
    });

    $("#document_upload_report_type").on("select2:unselect",function(e){     
         $("#row_report_kvartalni").hide();
    });

  });
        function ReportCheckData(){
            $("#uploadAreaRow").hide();
            $("#documentHeaderForm").removeClass("op-lime-low").addClass("bg-light");
            if ($("#document_upload_subject_id").val()>0 && $("#document_upload_report_type").val()!="" && $("#report_date").val()!=""){
                // Kontrola Kvartalniho reportu
               if (($("#document_upload_report_type").val()=="Report kvartální" && $("#report_kvartal_q").val()!="" && $("#report_kvartal_y").val()!="") || $("#document_upload_report_type").val()!="Report kvartální"){
                    $("#uploadAreaRow").show();
                    $("#documentHeaderForm").removeClass("bg-light").addClass("op-lime-low");
                }
            }
        }
  


    </script>