<?php

$user = user_getUserById($_SESSION["user_id"]);

$obnova = RevizeGetRecord($id);
if (!$obnova){
    die();
}
$revize     = RevizeGetParentRevizeByRenewId($id);
$revizeData = RevizeGetRecord($revize["id"]);

switch($type){
    case "O":
        $header         = "Objednávka";
        $subject        = "Objednávka revize/servisu/kalibrace pro objekt ve správě PPM a.s.";
        $emailHeader    = "z důvodu končící platnosti protokolu u vás objednáváme následují:";
        $emailFooter    = "Pro domluvu termínu a zpřístupnění objektu kontaktujte ________., následně mi prosím sdělte termín realizace a zašlete protokol.";
        $tableCols      = Array("subjectName"=>"Objekt","typeName"=>"Typ","name"=>"Název Položky","fvalidTill"=>"Platnost do");
        $revize     = RevizeGetParentRevizeByRenewId($id);
        $revizeData = RevizeGetRecord($revize["id"]);
    break;
    case "U":
        $header         = "Urgence Objednávky";
        $subject        = "Urgence objednávky revize/servisu/kalibrace pro objekt ve správě PPM a.s.";
        $emailHeader    = "urguji u Vás následující objednávku:";
        $emailFooter    = "Pro domluvu termínu a zpřístupnění objektu kontaktujte ________., následně mi prosím sdělte termín realizace a zašlete protokol.";
        $tableCols      = Array("subjectName"=>"Objekt","typeName"=>"Typ","name"=>"Název Položky","parent_fvalidTill"=>"Platnost do","forderDate"=>"Objednáno dne");
        $revizeData     = GetObnovaRecordById($id);
    break;
    case "P":
        $header          = "Urgence Protokolu";
        $subject        = "Urgence protokolu z provedeného revize/servisu/kalibrace pro objekt ve správě PPM a.s.";
        $emailHeader     = "v návaznosti na provedenou revizi/servis/kalibraci u Vás urguji zpracování a zaslání následujícího protokolu:";
        $emailFooter     = "Prosím o zaslání protokolu obratem.";
        $tableCols      = Array("subjectName"=>"Objekt","typeName"=>"Typ","name"=>"Název Položky","parent_fvalidTill"=>"Platnost do","forderDate"=>"Objednáno dne","frealizeDate"=>"Termín realizace");
        $revizeData     = GetObnovaRecordById($id);
    break;
}


?>

<div class="grid" id="">
    <div class="row">
        <div class="cell-10">
            <h2 class='fg-<?php echo $config["darkColor"]?> mb-0 pt-0'> <span class='mif-cart'></span>  <?php echo $header; ?></h2>
        </div>
    </div>
</div>
 <form name="invoiceHeader" action="savedata.php" id="revize_email_single" method="POST">
    <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_email_single"/>
    <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$id;?>"/>
    <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>
    <input type="hidden" autocomplete='off' name="type" id="form_type" value="<?php echo @$type ?>"/>

    

<div class="grid" id="emailSelector" style="">
    <div class="row">
        <div class="cell bg-lightGray">
            <div id="emailReplyCompose">
                <div class="row">
                    
                    <div class="cell-1 text-right mt-1">Komu : </div>
                    <div class="cell-5">
                        <input type="text" autocomplete='off' class="metro-input" style="width:250px" name="recipients"  value="<?php echo $obnova["contactEmail"];?>" id="form_recipients"/>
                    </div>
                    <div class="cell-1 text-right mt-2">Kopie:</div>
                    <div class="cell-5"><input type="text" autocomplete='off' class="metro-input" style="width:99%" name="cc"  value="<?php echo $user["email"];?>" id="form_cc"/></div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;">
                    <div class="cell-1 text-right mt-2">Předmět:</div>
                    <div class="cell-11"><input type="text" autocomplete='off' class="metro-input" style="width:99%" name="subject"  value="<?php echo $subject ?>" id="form_subject"/></div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;" id="emailReplyFormRow">
                        <textarea class="m-5" rows="3" name="emailHeader" style="width:100%;box-sizing:border-box;">
Dobrý den,
          
<?php echo $emailHeader ?>

</textarea>
                    
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;" id="emailReplyFormRow">
                       <div class="cell">
                        <table class="table compact" id="resultTable">
                            <thead>
                                <tr>
                                    <?php 
                                        foreach($tableCols as $k=>$v){
                                            echo "<th>".$v."</th>";
                                        }
                                    ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    echo "<tr>";
                                    foreach($tableCols as $k=>$v){
                                        echo "<td>".$revizeData[$k]."</td>";
                                    }
                                    echo "</tr>";
                                ?>
                            </tbody>
                        </table>
                       </div>
                    
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;" id="emailReplyFormRow">
                        <textarea class="m-5" rows="5" name="emailFooter" style="width:100%;box-sizing:border-box;">
<?php echo $emailFooter; ?>


Děkuji za spolupráci, s pozdravem

<?php echo $_SESSION["displayName"]?>

správa objektu

</textarea>
                    
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;" id="emailReplyButtonRow">
                        <div class="cell text-center align-center">
                            <button class="command-button success  rounded m-1" onclick="return revizeSubmitSingleEmail('revize_email_single');">
                                <span class="mif-mail icon"></span>
                                <span class="caption">Odeslat Email</span>
                            </button>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>

</form>

<script>
var datatable = null;

function reloadSearchTable(id){
    if (id>0){
        datatable.ajax.url('json/json.php?action=multipleOrderUrgencyItems');
        datatable.ajax.reload();
        $("#buttonSavePerson").hide();
    }
}

function showEmailForm(){
    $("#buttonShowEmailPreview").hide();    
    $("#buttonShowItesmSelector").show();    
    $("#emailSelector").show();
    $("#itemSelector").hide();

}

function showItemForm(){
    $("#buttonShowEmailPreview").show();    
    $("#buttonShowItesmSelector").hide();    
      $("#emailSelector").hide();
    $("#itemSelector").show();
}


function updateMultipleOrder(cb){
    const id = cb.value;
    if (cb.checked){
        const row = '<tr id="result_' + id + '">'
            + '<td>' + $(cb).data('subject') + '</td>'
            + '<td>' + $(cb).data('type')    + '</td>'
            + '<td>' + $(cb).data('name')    + '</td>'
            + '<td>' + $(cb).data('validtill') + '</td>'
            + '</tr>';
        $('#resultTable tbody').append(row);
    } else {
        $('#result_' + id).remove();
    }
    const checkedCount = $('input[name="multipleOrder[]"]:checked').length;
    if (checkedCount > 0){
        $("#buttonShowEmailPreview").show();
    } else {
        $("#buttonShowEmailPreview").hide();
    }
}

function populateSupplierContacts(supplier_id){
    $("#supplier_contact_id").empty().trigger("change");
    $("#supplier_contact_id").select2("val",null);
    var url = "json/json.php?action=s2d_supplier_contacts&emailOnly=1&id="+ supplier_id;
    $("#supplier_contact_id").select2({data:AjaxLoadData(url,"json")}).trigger("change");
}

$(document).ready(function(){
      const currentDate = new Date();
  
        $("#supplier_id").select2({
            placeholder:"Zvolte dodavatele",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
        });
        $("#supplier_contact_id").select2({    
            dropdownCssClass: '',    
            placeholder: 'Vyberte kontakt', 
            allowClear:true 
        });

        $("#supplier_id").on("select2:select",function(e){
            if (this.value > 0){
                populateSupplierContacts(this.value);
                $("#supplier_contact_id").val(null).trigger("change");
            }else{
                $("#supplier_contact_id").empty().trigger("change");        
            }
        });
        
        $("#supplier_id").on("select2:unselect",function(e){
            $("#supplier_contact_id").empty().trigger("change");        
        });

        datatable =  $("#datatable").DataTable({
            ajax: 'json/json.php?action=multipleOrderUrgencyItems',
            lengthMenu: [10],
            pageLength:10,
            createdRow: function (row, data, dataIndex) {
                $(row.cells[0]).addClass("fg-white").addClass("bg-" + data.typeColor);
                
                if (data.daysRemain < 0){
                    d = new Date(data.validTill);
                    if (d.getMonth() == currentDate.getMonth() && d.getYear()==currentDate.getYear()){
                        $(row.cells[4]).addClass('warning');
                    }else{
                        $(row.cells[4]).addClass('alert');
                    }
                }else{
                    $(row.cells[4]).addClass('success');
                }
                
            },
            columns: [
                {
                    // 0
                    data:null,
                    name: 'Typ',
                    searchable:false,
                    sortable:false,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                    return row.type;
                    } 
                },{
                    data:null,
                    name: 'name',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return row.subjectName;
                    } 
                },{
                    data:null,
                    name: 'email',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return row.name;
                    } 
                },{
                    data:null,
                    name: 'order_date',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return row.order_date;
                    } 
                },{
                    data:null,
                    name: 'name',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return '<input type="checkbox" data-role="checkbox" data-style="2"'
                            + ' onclick="updateMultipleOrder(this)"'
                            + ' name="multipleOrder[]"'
                            + ' value="'        + row.id          + '"'
                            + ' data-subject="' + row.subjectName + '"'
                            + ' data-type="'    + row.typeName        + '"'
                            + ' data-name="'    + row.name +' ('+  row.id     + ')"'
                            + ' data-validtill="' + row.order_date + '"/>';
                    }
                }
            ]
        });


    });


</script>

