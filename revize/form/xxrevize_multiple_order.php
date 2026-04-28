<?php




?>
<div class="grid">
    <div class="row border-bottom bd-gray">
        <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Hromadná objednávka</h2></div>
        <hr class="bg-darkGray"/>
    </div>
</div>


<div class="grid" id="supplier_selector">
    <div class="row mt-10"  >
        <div class="cell-5 text-right mt-1">
            <h6>Vyberte Dodavatele:</h6>
        </div>
        <div class="cell-7 text-left">
            <select id="supplier_id" name="supplier_id" style='width:70%'>
                <option></option>
                <?php 
                    listVendors(null,0);
                    ?>
            </select>
        </div>        
    </div>
    <div class="row" id="supplier_contact_selector" style="display:none">
       <div class="cell-5 text-right mt-1">
            <h6>Vyberte Kontakt:</h6>
        </div>
        <div class="cell-7 text-left">
            <SELECT class='validate' autocomplete='off'  id='supplier_contact_id' name='supplier_contact_id' class='' style='width:70%'>";</SELECT>
        </div>
    </div>
</div>
<div class="grid" id="items_selector" style="display:none">
   <div class="row mt-2  bg-lightGray"  >
        <div class="cell-6 text-center">
            <h6 class="m-0 p-0">Dodavatel:</h6>
        </div>
        <div class="cell-6 text-center">
            <h6 class="m-0 p-0">Kontakt:</h6>
        </div>
        
    </div>
    <div class="row  bg-lightGray">
      <div class="cell-6 text-center">
            <h4 id="supplier_name_text" class="m-0 p-0"></h4>
        </div>
        <div class="cell-6 text-center">
            <h4 id="supplier_contact_name_text" class="m-0 p-0"></h4>
        </div>
    </div>
     <div class="row border-bottom bd-gray mt-2">
        <div class="cell "><h4 class="text ml-2 m-0 mt-1 mb-2">Zvolte záznamy:</h4></div>
        <hr class="bg-darkGray"/>
    </div>
     <div class="row">
        <div class="cell"></div>
        <table id="datatable" class="display table compact row-hover cell-border" style="width:100%">
            <thead style='position:sticky'>
                <tr class="bg-gray">
                    <th width="30">Typ</th>    
                    <th width="150">Objekt</th>    
                    <th width="200">Název</th>    
                    <th width="100">Platnost Od</th>    
                    <th width="100">Platnost Do</th>    
                    <th width="">Akce</th>    
                </tr>
            </thead>
    </table>
    </div>
</div>

<script>

    var datatable = null;

    function reloadMultipleSearchTable(id){
        if (id>0){
            datatable.ajax.url('json/json.php?action=multipleOrderItems&supplier%id='+id);
            datatable.ajax.reload();
            $("#buttonSavePerson").hide();
        }
        
    }
    function populateSupplierContacts(supplier_id){
        $("#supplier_contact_id").empty().trigger("change");
        $("#supplier_contact_id").select2("val",null);
        var url = "json/json.php?action=s2d_supplier_contacts&id="+ supplier_id;
        $("#supplier_contact_id").select2({data:AjaxLoadData(url,"json")}).trigger("change");
    }



    $(document).ready(function(){
        $("#supplier_id").select2({
            placeholder:"Zvolte Dodavatele",
            allowClear:1,
            dropdownCssClass: 'select2-result-300'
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
                $("#supplier_contact_selector").show();
                $("#supplier_name_text").html($("#supplier_id option:selected").text());
            }else{
                $("#supplier_contact_id").empty().trigger("change");        
                $("#supplier_contact_selector").hide();
            }
            
        });
        $("#supplier_id").on("select2:unselect",function(e){
            $("#supplier_contact_id").empty().trigger("change");        
            $("#supplier_contact_selector").hide();
        });

        $("#supplier_contact_id").on("select2:select",function(e){
            $("#items_selector").show();
            $("#supplier_selector").hide();
            $("#supplier_contact_name_text").html($("#supplier_contact_id option:selected").text());

        });


    });



</script>
