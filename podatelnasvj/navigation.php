<?php

$stats = PodatelnaSvjgetStats();

require_once($podatelnaSvj["rootPath"]."func/func_shared.php");

$itemsLeft = Array(

// NAME, ICON, PERM, ITEMS, LINK

    "emailsToProcess"=>Array(
        "name"          =>"Pošta ke zpracování",
        "icon"          =>"envelop",
        "perm"          => Array("podatelna"),
        "badge"			=>$stats["emails"],
		"link"			=>"processeml.php",
		"bgColor"		=>""
        ),
	"attachmentToProcess"=>Array(
			"name"          =>"Faktury ke zpracování",
			"icon"          =>"attachment",
			"perm"          => Array("podatelna"),
			"badge"			=>$stats["attachments"],
			"link"			=>"processatt.php",
			"bgColor"		=>""
			),
	"invoiceToProcess"=>Array(
			"name"          =>"Faktury ke schválení",
			"icon"          =>"bubble",
			"perm"          => Array("podatelna","spravce"),
			"link"			=>"processdraft.php",
			"bgColor"		=>""
			),
	"invoice"=>Array(
			"name"          =>"Kniha Faktur",
			"icon"          =>"books",
			"perm"          => Array("podatelna","spravce","platby","ucetni"),
			"link"			=>"invoices.php",
			"bgColor"		=>""
			),
)


?>


<div data-role="appbar" class="pos-absolute bg-magenta fg-white app-bar" data-role-appbar="true">
	<a href="#" class="app-bar-item d-block d-none-lg" id="paneToggle"><span class="mif-menu"></span></a>
	<a href="<?php echo $podatelnaSvj["urlRootPath"]."/index.php"; ?>" class="brand bg-crimson text-bold pl-5 pr-5 pt-4"><h5>Portál PPM</h5></a>
	<a href="index.php" class="brand bg-magenta text-bold pl-10 pr-10 pt-4"><h5>Podatelna SVJ</h5></a>
	<div class="app-bar-container ">
			

	<?php 
		foreach($itemsLeft as $module=>$data){
			if (array_key_exists("items",$data)){
				if (!securityCheckRoleAccess($data["perm"])) continue;
				$icon = (array_key_exists("icon",$data) && $data["icon"]!="") ? "<span class=\"mif-".$data["icon"]."\"></span>" : "";
				echo " <div class='app-bar-container'>";
				echo " <a href=\"#\" class=\"app-bar-item dropdown-toggle ml-10 text-bold\">".$icon." <strong>".$data["name"]."</strong></a>";
				echo "  <ul class=\"d-menu\" data-role=\"dropdown\">";
				foreach ($data["items"] as $k =>$item){
					$icon = (array_key_exists("icon",$item) && $item["icon"]!="") ? "<span class=\"mif-".$item["icon"]."\"></span>" : "";
					if($item["name"]==""){
						echo "<li class=\"divider\"></li>";
						continue;
					}
					//Permissions check
					if (!securityCheckRoleAccess($item["perm"])) continue;
					echo "<li><a href=\"".$item["link"]."\" class=\"text-bold\">".$icon." <Strong>".$item["name"]."</strong></a></li>";
				}
				echo "</ul></div>";
			}else{
				if (!securityCheckRoleAccess($data["perm"])) continue;
				$icon = (array_key_exists("icon",$data) && $data["icon"]!="") ? "<span class=\"mif-".$data["icon"]."\"></span>" : "";
				$bgColor = (array_key_exists("bgColor",$data) && $data["bgColor"]!="") ? $data["bgColor"] : "magenta";
				$bgColor = str_contains($_SERVER["SCRIPT_NAME"],$data["link"]) ? "bg-dark".ucfirst($bgColor) : "bg-".$bgColor;
				$badge = (array_key_exists("badge",$data) && $data["badge"]!="") ? "<span class='badge inline bg-orange fg-white'>".$data["badge"]."</span>" : "";
				echo " <div class='app-bar-container active'>";
				echo " <ul class='app-bar-menu mr-10'>";
				echo " <li class='".$bgColor."'><a href=\"".$data["link"]."\" class=\"app-bar-item \">".$icon." ".$data["name"]." ".$badge."</a></li>";
				echo " </ul></div>";

			}
		}

		?>
	</div>
	
	<div class="app-bar-container ml-auto ">
		<div class="app-bar-container ml-auto m-0 p-0">
			<div class="text-right bg-lightPink pl-5 pr-5"><a href="#" onclick="Fancybox.show([{src:'#filterform',type:'inline'}])" title="Vyhledávaní"><span class="mif-search mif-3x"></span> </a></div>
		</div>
		<div class="app-bar-container ml-auto ">
			<!--<a  href="#" onclick="Fancybox.show([{src:'#userinfo',type:'inline'}])" class="app-bar-item active-toggle">-->
			<a href="#" onClick="Fancybox.show([{ src: 'ajax.php?action=user_settings&id=<?php echo @$_SESSION["user_id"]?>', type: 'ajax'}])" class="app-bar-item active-toggle">
				<span class="ml-2 app-bar-name fg-yellow"><?php echo @$_SESSION["displayName"]?></span>
			</a>
		</div>
		<div class="app-bar-container ml-auto bg-darkPink">
			<a href="../index.php" class="app-bar-item active-toggle pt-3">
				<span class="ml-2 app-bar-name fg-white"><span class="mif-exit mif-3x "></span></span>
			</a>
		</div>
	</div>

</div>
<div class="grid" id="userinfo" style="width:900px; display:none">
	<pre class="text-small">
			<?php var_dump($_SESSION);?>
	</pre>
</div>

<!-- Vyhledavaci formular -->
<div class="grid" id="filterform" style="width:900px; display:none">
	<form id="generalSearchForm">
		<div class="row">
			<div class="cell">
				<h2> <span class="mif-search"></span>Vyhledávání Faktur</h2>
			</div>
		</div>

		<div class="row bg-lightGray">
			<!-- Objekt -->
			<div class="cell border-left bd-gray border-bottom" style="width:49%" >
				<div class="m-3 mr-2 ml-2">
					<?php
						echo "<h5 class=\"m-0 mt-1\" id=\"formSubjectLabel\">Objekt</h5>";        
						echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"subject_id\" id=\"filterSubject\" style='width:98%'>";
						echo "<OPTION value=\"\"></OPTION>";
						echo PodatelnaSvjGetListSubjects(@$_GET["subject_id"]);                           
						echo "</SELECT>";
					?>
				</div>
			</div>
			<!-- Dodavatel -->
			<div class="cell border-left bd-gray border-bottom" style="width:49%">
				<div class="m-3 mr-2 ml-2">
					<?php
						echo "<h5 class=\"m-0 mt-1\" id=\"formVendorLabel\">Dodavatel </h5>";        
						echo "<SELECT class='' autocomplete='off'  data-type=\"select2\" id='filterVendor' name=\"vendorId\" class=\"\" style='width:98%'>";
						echo "<OPTION value=\"\"></OPTION>";    
						echo listVendors(@$_GET["vendorId"],1);
						echo "</SELECT>";
					?>
				</div>
			</div>
		</div>
		<div class="row bg-lightGray">
			<!-- Spravce -->
			<div class="cell border-left bd-gray border-bottom" style="width:49%" >
				<div class="m-3 mr-2 ml-2">
					<?php
						echo "<h5 class=\"m-0 mt-1\" id=\"\">Správce</h5>";        
						echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"approver_id\" id=\"filterApprover\" style='width:98%'>";
						echo "<OPTION value=\"\"></OPTION>";
						echo PodatelnaSvjGetListApprovers(@$_GET["approver_id"]);                           
						echo "</SELECT>";
					?>
				</div>
			</div>
			
			<div class="cell border-left bd-gray border-bottom" style="width:49%">
				
			</div>
		</div>
					
		<div class="row bg-lightGray">
			<!-- Stav Faktury -->
			<div class="cell border-left bd-gray border-bottom">
				<div class="m-3 mr-2 ml-2">
					<?php
						echo "<h5 class=\"m-0 mt-1\" id=\"formTypLabel\">Stav Faktury</h5>";       
					?>
					<SELECT class="" autocomplete='off'  data-type="select2" id="filterState" name="state" style="width:95%">
						<OPTION value=""></OPTION>
						<?php echo PodatelnaSvjGetListState(@$_GET["state"]);?>
					</SELECT>
				</div>
			</div>
			<!-- Druh Faktury -->
			<div class="cell border-left bd-gray border-bottom">
				<div class="m-3 mr-2 ml-2">
					<?php
						echo "<h5 class=\"m-0 mt-1\" id=\"formDruhLabel\">Druh Faktury</h5>";       
					?>
					<SELECT class="" autocomplete='off'  data-type="select2"  id="filterDruh" name="druh_id" style="width:95%">
						<OPTION value=""></OPTION>
						<?php echo PodatelnaSvjGetListDruh(@$_GET["druh_id"],0);?>
					</select>
				</div>
			</div>
			
			<!-- Variabilni symbol -->
			<div class="cell border-left bd-gray border-bottom">
				<div class="m-3 mr-2 ml-2">
					<?php
						echo"<h5 class=\"m-0 mt-1\" id=\"filterVariableSymbolLabel\">Variabilní symbol</h5>";  
					?>
					<input type="text" autocomplete='off' class="metro-input " id="filterVariableSymbol" name="vs" value="<?php echo @$_GET["vs"]?>"/>
				</div>
			</div>
		</div>

		<div class="row bg-lightGray">
			<!-- Datum vystaveni -->
			<div class="cell border-left bd-gray border-bottom">
				<div class="m-3 mr-2 ml-2">
					<?php
						$value = "";
						echo "<h5 class=\"m-0 mt-1\" id=\"formInvoiceDateLabel\">Datum vystavení</h5>";  
					?>
					<input type="text" autocomplete='off' data-role="input" data-prepend="Od:" class="metro-input"  id="filterFinvoiceDateFrom" name="finvoiceDateFrom" value="<?php echo @$_GET["finvoiceDateFrom"]?>"/>
					<input type="text" autocomplete='off' data-role="input" data-prepend="Do:" class="metro-input"  id="filterFinvoiceDateTill" name="finvoiceDateTill" value="<?php echo @$_GET["finvoiceDateTill"]?>"/>
				</div>
			</div>
			<!-- Datum splatnosti -->
			<div class="cell border-left bd-gray border-bottom">
				<div class="m-3 mr-2 ml-2">
					<?php
						$value = "";
						echo "<h5 class=\"m-0 mt-1\" id=\"formDueDateLabel\">Datum splatnosti</h5>";
					?>
					<input type="text" autocomplete='off' data-role="input" data-prepend="Od:" class="metro-input"  id="filterFinvoiceDueDateFrom" name="finvoiceDueDateFrom" value="<?php echo @$_GET["finvoiceDueDateFrom"]?>"/>
					<input type="text" autocomplete='off' data-role="input" data-prepend="Do:" class="metro-input"  id="filterFinvoiceDueDateTill" name="finvoiceDueDateTill" value="<?php echo @$_GET["finvoiceDueDateTill"]?>"/>
				</div>
			</div>
			<!-- ucetni rok -->
			<div class="cell border-left bd-gray border-bottom">
				<div class="m-3 mr-2 ml-2">
				<?php
						$value =  "";
						echo "<h5 class=\"m-0 mt-1\" id=\"formFiscalYearLabel\">Účetní rok</h5>";   
						echo "<SELECT class='' autocomplete='off' data-type=\"select2\"  id='filterFiscalYear' name=\"fiscalYear\" class=\"\" style='width:98%'>";
						echo "<OPTION value=\"\"></OPTION>";   
						echo PodatelnaSvjGetListFiscalYear(@$_GET["fiscalYear"]);
						echo "</SELECT>";
					?>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="cell text-right">
				<button class="button primary" onClick="doGeneralSearch(); return false;"><span class="mif-search" ></span> Hledat</button>
			</div>
		</div>
	</form>
</div>

<script>
    $(document).ready(function(){
        $("#filterFinvoiceDateFrom").datepicker({
            showButtonPanel: true
        });
		$("#filterFinvoiceDateTill").datepicker({
            showButtonPanel: true
        });
        $("#filterFinvoiceDueDateFrom").datepicker({
            showButtonPanel: true
        });
		$("#filterFinvoiceDueDateTill").datepicker({
            showButtonPanel: true
        });

        $("#filterSubject").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });

        $("#filterVendor").select2({
            placeholder:"Zvolte Dodavatele",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
		$("#filterApprover").select2({
            placeholder:"Zvolte Sprvce",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });


        $("#filterDruh").select2({
            placeholder:"Zvolte Druh Faktury",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
        $("#filterState").select2({
            placeholder:"Zvolte Stav Faktury",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
        $("#filterFiscalYear").select2({
            placeholder:"Zvolte rok",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
    });


function doGeneralSearch(){
	console.log($("#generalSearchForm").serialize());
	location.replace("search.php?"+$("#generalSearchForm").serialize());
}

	function invoiceSearch(){
		AjaxReloadContent('search.php','mainContent');
	
    var table = $("#datatableSearch").DataTable();
    var items = ["filterSubject","filterVendor","filterState","filterDruh","filterVariableSymbol","filterFinvoiceDate","filterFinvoiceDueDate","filterFiscalYear"];
    var names = ["Objekt","Dodavatel","Stav","Druh","VS","Vystaveno","Splatnost","Rok"];
    var types = ["select2","select2","select2","select2","text","text","text","select2"];
    var columns = [1,5,3,8,7,11,12]
    $("#filterbar").html("");
    $.each(items,function(key,val){
        var value = $("#"+val).val();
        var name = $("#"+val).attr('name');
        console.log(val,name,value);
        
        if (value !=""){
            if (types[key]=="select2"){
				console.log("aaa");
                $("#filterbar").append(`<code class=' place-left ml-1 bg-lightPink fg-white'><strong>`+ names[key] +`</strong> = `+  $("#"+ items[key]).select2('data')[0]['text'] +`<a href='#' onClick='removeSearchItem("`+ items[key] +`")'><span class='ml-1 mif-cancel fg-red'></span><a/></code>`);
            }else{
				console.log("bbb");
                $("#filterbar").append(`<code class=' place-left ml-1 bg-lightPink fg-white'><strong>`+ names[key] +`</strong> = `+ value +`<a href='#' onClick='removeSearchItem("`+ items[key] +`")'><span class='ml-1 mif-cancel fg-red'></span><a/></code>`);
            }
            
        }
        
    })
    console.log("aaaa"+ $("#filterSubject").select2('data')[0]['text']);

    table.search();
    table
        .column(1).search($("#filterSubject").val())
        .column(5).search($("#filterVendor").val())
        .column(3).search($("#filterState").val())
        .column(8).search($("#filterDruh").val())
        .column(7).search($("#filterVariableSymbol").val())
        .column(11).search($("#filterFinvoiceDate").val())
        .column(12).search($("#filterFinvoiceDueDate").val())
        .column(10).search($("#filterFiscalYear").val())
        .draw();

    Fancybox.close();

}
</script>

