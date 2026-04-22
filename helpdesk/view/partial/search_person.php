<?php

if ($source=="email"){
    $contact = $email["senderEmail"];
}

?>
    <script src="<?php echo  $config["urlRootPath"]?>/js/ckeditor.js"></script>

<h2 class='fg-red mb-0 pt-0'> <span class='mif-search'></span> Vyhledávání osoby <small>( <?php echo $contact; ?> )</small></h2>

<div class="grid">
    <div class="row m-0 p-1 bg-grayWhite">
        <div class="cell-6 p-4 m-0 ">
            <?php
                    echo "<h5 class=\"m-0 mt-1\" id=\"formSubjectLabel\">Objekt</h5>";        
                    echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"subject_id\" id=\"filterSubject\" style='width:98%' onChange=\" reloadSearchTable($(this).val()); \" >";
                    echo "<OPTION value=\"\"></OPTION>";
                    echo listSubjects(Array("spravce"),@$_GET["subject_id"]);                           
                    echo "</SELECT>";
                ?>
        </div>
        <div class="cell-6 pt-8 m-0 text-right">
               <button id='buttonSavePerson' style='display:none' class='button  success mr-3' onclick='HelpdeskSaveData("helpdesk_email_confirm_person")'>Uložit osobu</button>
        </div>
    </div>
    <div class="row m-0 p-1">
        <div class="cell bg-light m-0">
            <table id="datatable" class="display table compact row-hover cell-border" style="width:100%">
        <thead style='position:sticky'>
            <tr class="bg-gray">
                <th width="30"></th>    
                <th width="30"></th>    
                <th width="200">Jméno</th>    
                <th width="200"> Telefon</th>    
                <th width="">Email</th>    
            </tr>
        </thead>
       
    </table>
        </div>
    </div>
</div>

 <form name="invoiceHeader" action="savedata.php" id="helpdesk_email_confirm_person" method="POST">
    <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_email_save_ownership"/>
    <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $email["id"];?>"/>
    <input type="hidden" autocomplete='off' name="ownership_person_id" id="ownership_person_id" value=""/>
</form>

<script>
var datatable = null;

function reloadSearchTable(id){
    if (id>0){
        datatable.ajax.url('json/json.php?action=searchPersonBySubjectId&id='+id);
        datatable.ajax.reload();
        $("#buttonSavePerson").hide();
    }
    
}


function setOwnershipPersonId(id){
    $("#ownership_person_id").val(id);
    $("#buttonSavePerson").show();

}

$(document).ready(function(){
  
        $("#filterSubject").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
        });

        datatable =  $("#datatable").DataTable({
            ajax: 'json/json.php?action=searchPersonBySubjectId',
            lengthMenu: [10,20,30,50,100,{ label: 'Všechno', value: -1 }],
            createdRow: function (row, data, dataIndex) {
                if (data.ownership_group_id==1){
                    $(row.cells[1]).addClass('bg-cyan');
                }else if(data.ownership_group_id==2){
                    $(row.cells[1]).addClass('bg-emerald');
                }else if(data.ownership_group_id==3){
                    $(row.cells[1]).addClass('bg-orange');
                }
            },
            columns: [
                {
                    data:null,
                    name: 'name',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return ` <input type='radio' data-role='radio' data-style='2'  onclick='setOwnershipPersonId(`+ row.ownership_person_id +`)'  name='confirm_person_id' value='`+ row.ownership_person_id +`'/>`;
                    } 
                },{
                    data:null,
                    name: 'icon',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        if (row.ownership_group_id==1){
                            return `<span class='fg-white mif-home' title='Majitel'></span>`;
                        }else if(row.ownership_group_id==2){
                            return `<span class='fg-white mif-verified' title='Výbor'></span>`;
                        }else if(row.ownership_group_id==3){
                            return `<span class='fg-white mif-users' title='Nájemce'></span>`;
                        }else{
                            return row.ownership_group_id;
                        }
                        
                    } 
                },
                {
                    data:null,
                    name: 'name',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return row.name;
                    } 
                },{
                    data:null,
                    name: 'email',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return row.cell_phone;
                    } 
                },{
                    data:null,
                    name: 'email',
                    sortable:true,
                    className: 'text-center',
                    render:  function(data,type,row,meta){
                        return row.email;
                    } 
                }
            ]
        });


    });


</script>

