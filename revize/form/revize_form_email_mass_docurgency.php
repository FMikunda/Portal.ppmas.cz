<?php

$user = user_getUserById($_SESSION["user_id"]);
$emailHeader     = "v návaznosti na provedenou revizi/servis/kalibraci u Vás urguji zpracování a zaslání následujícího protokolu:";
$emailFooter     = "Prosím o zaslání protokolu obratem.";


?>

<div class="grid" id="">
    <div class="row">
        <div class="cell-10">
            <h2 class='fg-<?php echo $config["darkColor"]?> mb-0 pt-0'> <span class='fg-red mif-book-reference'></span> Urgence protokolu</h2>
        </div>
        <div class="cell-2">    
            <button id='buttonShowEmailPreview' style='display:none' class='button  success mr-3' onclick='showEmailForm()'>Zobrazit náhled emailu</button>
            <button id='buttonShowItesmSelector' style='display:none' class='button  primary mr-3' onclick='showItemForm()'>Zobrazit výběr položek</button>
        </div>
    </div>
</div>
 <form name="invoiceHeader" action="savedata.php" id="revize_email_mass_docurgency" method="POST">
    <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_email_mass_docurgency"/>

    

<div class="grid" id="itemSelector" >
    <div class="row m-0 p-1 bg-grayWhite">
        <div class="cell-6 p-4 m-0 ">
        </div>
        <div class="cell-6 pt-8 m-0 text-right">
               
               
        </div>
    </div>
    <div class="row m-0 p-1">
        <div class="cell bg-light m-0">
            <table id="datatable" class="display table compact row-hover cell-border" style="width:100%">
                <thead style='position:sticky'>
                    <tr class="bg-gray">
                        <th width="30">Typ</th>    
                        <th width="350">Objekt</th>    
                        <th width="">Název</th>    
                        <th width="100">Platnost do</th>    
                        <th width="100">Objednáno dne</th>    
                        <th width="100">Termín realizace</th>    
                        <th>PlatnostDoSort</th>  
                        <th>RealizaceSort</th>  
                        <th width="30">Akce</th>    
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<div class="grid" id="emailSelector" style="display:none">
    <div class="row">
        <div class="cell bg-lightGray">
            <div id="emailReplyCompose">
                <div class="row">
                    
                    <div class="cell-1 text-right mt-1">Komu : </div>
                    <div class="cell-5 mt-1">
                       <small>Email bude seskupen podle Dodavatele / Kontaktu</small>
                    </div>
                    <div class="cell-1 text-right mt-2">Kopie:</div>
                    <div class="cell-5"><input type="text" autocomplete='off' class="metro-input" style="width:99%" name="cc"  value="<?php echo $user["email"];?>" id="form_cc"/></div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;">
                    <div class="cell-1 text-right mt-2">Předmět:</div>
                    <div class="cell-11"><input type="text" autocomplete='off' class="metro-input" style="width:99%" name="subject"  value="Urgence protokolu z provedeného revize/servisu/kalibrace pro objekt ve správě PPM a.s." id="form_subject"/></div>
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
                                    <th>Objekt</th>
                                    <th>Typ</th>
                                    <th>Název</th>
                                    <th>Platnost Do</th>
                                    <th>Objednáno</th>
                                    <th>Termín realizace</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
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
                            <button class="command-button success  rounded m-1" onclick="return revizeSubmitMultipleOrderUrgency('revize_email_mass_docurgency');">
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


function updateMultipleOrder (cb){
    const id = cb.value;


    if (cb.checked){
        if (!/\S+@\S+\.\S+/.test($(cb).data('name'))) {
            parent.Metro.notify.create("U Kontaktu chybí email, nelze odeslat urgenci", "Chyba ", {cls:'alert'});
            cb.checked = false;
            return false;
        }
        const row = '<tr id="result_' + id + '">'
            + '<td>' + $(cb).data('subject') + '</td>'
            + '<td>' + $(cb).data('type')    + '</td>'
            + '<td>' + $(cb).data('name')    + '</td>'
            + '<td>' + $(cb).data('validtill') + '</td>'
            + '<td>' + $(cb).data('orderdate') + '</td>'
            + '<td>' + $(cb).data('realizedate') + '</td>'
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
            ajax: 'json/json.php?action=multipleDocUrgencyItems',
            lengthMenu: [10],
            pageLength:10,
            createdRow: function (row, data, dataIndex) {
                $(row.cells[0]).addClass("fg-white").addClass("bg-" + data.typeColor);
                
                if (data.parent_daysRemain < 0){
                    d = new Date(data.parent_validTill);
                    if (d.getMonth() == currentDate.getMonth() && d.getYear()==currentDate.getYear()){
                        $(row.cells[3]).addClass('warning');
                    }else{
                        $(row.cells[3]).addClass('alert');
                    }
                }else{
                    $(row.cells[3]).addClass('success');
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
                    className: 'text-left',
                    render:  function(data,type,row,meta){
                        return `<strong class=' pace-right fg-darkGrayBlue'>`+ row.name + ` (`+ row.repeat_interval +` `+ revizeGetUserFriendlyInterval(row.repeat_interval, row.repeat_unit)+`) </strong><br/><small>`+ row.supplierName +` | `+ row.contactName +` | `+ row.contactEmail+`</small>`;
                    } 
                },{//3
                    data:null,
                    name: 'validTill',
                    orderData: [6],
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                         return  moment(row.parent_validTill).format('DD.MM.YYYY');
                    } 
                },{//4
                    data:null,
                    name: 'orderDate',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return  moment(row.order_date).format('DD.MM.YYYY'); 
                    } 
                },{//5
                    data:null,
                    name: 'realizeDate',
                    sortable:true,
                    orderData: [7],
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return  moment(row.realize_date).format('DD.MM.YYYY'); 
                    } 
                },{//6
                    data:null,
                    name: 'validTillSort',
                    sortable:true,
                    visible:false,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return row.parent_validTill;
                    } 
                },{//7
                    data:null,
                    name: 'realizeSort',
                    sortable:true,
                    visible:false,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return row.realize_date;
                    } 
                },{
                    data:null,
                    name: 'name',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return '<input type="checkbox" data-role="checkbox" data-style="2"'
                            + ' onclick="updateMultipleOrder (this)"'
                            + ' name="multipleOrder[]"'
                            + ' value="'        + row.id          + '"'
                            + ' data-subject="' + row.subjectName + '"'
                            + ' data-type="'    + row.typeName        + '"'
                            + ' data-name="'    + row.name +' ('+  row.repeat_interval + ' '+ revizeGetUserFriendlyInterval(row.repeat_interval, row.repeat_unit) +')<br/><small>'+ row.supplierName +' | '+ row.contactName +' | '+ row.contactEmail+'</small>"'
                            + ' data-validtill="' + moment(row.parent_validTill).format('DD.MM.YYYY') + '"'
                            + ' data-orderdate="' + moment(row.order_date).format('DD.MM.YYYY') + '"'
                            + ' data-realizedate="' + moment(row.realize_date).format('DD.MM.YYYY') + '"/>'
                    }
                }
            ]
        });


    });


</script>

