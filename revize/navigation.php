<?php
$itemsLeft = Array(

// NAME, ICON, PERM, ITEMS, LINK
 	"email2process"=>Array(
        "name"          =>"Pošta ke zpracování",
        "icon"          =>"mail-read",
        "perm"  		=>Array("helpdesk"),
		"link"			=>"processeml.php",
		"badge"			=>RevizeGetCountEmailsToProcess(),
		"bgColor"		=>""
        ),
    "list"=>Array(
        "name"          =>"Přehled",
        "icon"          =>"books",
        "perm"  		=>Array("spravce","helpdesk"),
		"link"			=>"list.php",
		"bgColor"		=>""
        ),
	"revizeServis"=>Array(
			"name"          =>"Nový záznam",
			"icon"          =>"plus",
			"perm"          => Array("spravce"),
			"link"			=>"javascript:Fancybox.show([{src: 'form.php?action=revize_new_entry',type: 'iframe',width:'800', height:'600'}])",
			"bgColor"		=>""
	),
	"revizeMultiOrder"=>Array(
			"name"          =>"Korespondence",
			"icon"          =>"",
			"perm"          => Array(),
			"items"         => Array(
									0=>Array( 
										"name"  =>"Objednávka",
										"icon"  =>"cart",
										"perm"  =>Array("spravce"),
										"link"			=>"javascript:Fancybox.show([{src: 'form.php?action=revize_email_mass&type=O',type: 'iframe',width:'1400', height:'700'}])",
									),
									1=>Array( 
										"name"  =>"Urgence objednávky",
										"icon"  =>"warning",
										"perm"  =>Array("spravce"),
										"link"			=>"javascript:Fancybox.show([{src: 'form.php?action=revize_email_mass&type=U',type: 'iframe',width:'1400', height:'700'}])",
									),
									2=>Array( 
										"name"  =>"Urgence Protokolu",
										"icon"  =>"book-reference",
										"perm"  =>Array("spravce"),
										"link"			=>"javascript:Fancybox.show([{src: 'form.php?action=revize_email_mass&type=P',type: 'iframe',width:'1400', height:'700'}])",
									)
 							)
	)
);

$itemsRight = Array(	
	
			"admin"=>Array(
				"name"          =>"Administrace",
				"icon"          =>"tools",
				"perm"          => Array(),
				"items"         => Array(
									0=>Array( 
										"name"  =>"Šablony",
										"icon"  =>"",
										"perm"  =>Array(),
										"link"  =>"admin_template.php"
									),
 							)
				),
			);


?>


<div data-role="appbar" class="pos-absolute bg-<?php echo $config["color"]?> fg-white app-bar" data-role-appbar="true">
	<a href="#" class="app-bar-item d-block d-none-lg" id="paneToggle"><span class="mif-menu"></span></a>
		<a href="<?php echo $config["urlRootPath"]."/index.php"; ?>" class="brand bg-crimson text-bold pl-5 pr-5 pt-4"><h5>Portál PPM</h5></a>
		<a href="list.php" class="brand bg-<?php echo $config["darkColor"]?> text-bold pl-10 pr-10 pt-4"><h5>Revize, Servis a Kalibrace</h5></a>
	<div class="app-bar-container ">
			

	<?php 
		foreach($itemsLeft as $module=>$data){
			if (array_key_exists("items",$data)){
                                if (!securityCheckRoleAccess($data["perm"])) continue;
                                $icon = (array_key_exists("icon",$data) && $data["icon"]!="") ? "<span class=\"mif-".$data["icon"]."\"></span>" : "";
                                echo " <div class='app-bar-container'>";
                                echo " <a href=\"#\" class=\"app-bar-item dropdown-toggle ml-10\">".$icon." ".$data["name"]."</a>";
                                echo " <ul class=\"d-menu\" data-role=\"dropdown\">";
                                foreach ($data["items"] as $k =>$item){
                                    $icon = (array_key_exists("icon",$item) && $item["icon"]!="") ? "<span class=\"mif-".$item["icon"]."\"></span>" : "";
                                    if($item["name"]==""){
                                        echo "<li class=\"divider\"></li>";
                                        continue;
                                    }
                                    //Permissions check
                                    if (!securityCheckRoleAccess($item["perm"])) continue;
                                    echo "<li><a href=\"".$item["link"]."\">".$icon." ".$item["name"]."</a></li>";
                                }
                                echo "</ul></div>";
			}else{
				if (!securityCheckRoleAccess($data["perm"])) continue;
				$icon = (array_key_exists("icon",$data) && $data["icon"]!="") ? "<span class=\"mif-".$data["icon"]."\"></span>" : "";
				$bgColor = (array_key_exists("bgColor",$data) && $data["bgColor"]!="") ? $data["bgColor"] : $config["color"];
				$bgColor = str_contains($_SERVER["SCRIPT_NAME"],$data["link"]) ? "bg-".ucfirst($bgColor) : "bg-".$bgColor;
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

 <?php 
                        foreach($itemsRight as $module=>$data){
                            if (array_key_exists("items",$data)){
                                if (!securityCheckRoleAccess($data["perm"])) continue;
                                $icon = (array_key_exists("icon",$data) && $data["icon"]!="") ? "<span class=\"mif-".$data["icon"]."\"></span>" : "";
                                echo " <div class='app-bar-container'>";
                                echo " <a href=\"#\" class=\"app-bar-item dropdown-toggle ml-10\">".$icon." ".$data["name"]."</a>";
                                echo " <ul class=\"d-menu\" data-role=\"dropdown\">";
                                foreach ($data["items"] as $k =>$item){
                                    $icon = (array_key_exists("icon",$item) && $item["icon"]!="") ? "<span class=\"mif-".$item["icon"]."\"></span>" : "";
                                    if($item["name"]==""){
                                        echo "<li class=\"divider\"></li>";
                                        continue;
                                    }
                                    //Permissions check
                                    if (!securityCheckRoleAccess($item["perm"])) continue;
                                    echo "<li><a href=\"".$item["link"]."\">".$icon." ".$item["name"]."</a></li>";
                                }
                                echo "</ul></div>";
                            }
                        }
                    ?>



		<div class="app-bar-container ml-auto m-0 p-0">
			<div class="text-right bg-<?php echo $config["lightColor"]?> pl-5 pr-5"><a href="#" onclick="Fancybox.show([{src:'#filterform',type:'inline'}])" title="Vyhledávaní"><span class="mif-search mif-3x"></span> </a></div>
		</div>
		<div class="app-bar-container ml-auto ">
			<!--<a  href="#" onclick="Fancybox.show([{src:'#userinfo',type:'inline'}])" class="app-bar-item active-toggle">	-->
			<a href="#" onClick="Fancybox.show([{ src: 'ajax.php?action=user_settings&id=<?php echo @$_SESSION["user_id"]?>', type: 'ajax'}])" class="app-bar-item active-toggle">
				<span class="ml-2 app-bar-name fg-yellow"><?php echo @$_SESSION["displayName"]?></span>
			</a>
		</div>
		<div class="app-bar-container ml-auto bg-<?php echo $config["darkColor"]?>">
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
				<h2> <span class="mif-search"></span>Vyhledávání</h2>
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
						echo listSubjects(Array("spravce"),@$_GET["subject_id"]);                           
						echo "</SELECT>";
					?>
				</div>
			</div>
			<!-- Dodavatel -->
			<div class="cell border-left bd-gray border-bottom" style="width:49%">
				<div class="m-3 mr-2 ml-2">
					<?php
						echo "<h5 class=\"m-0 mt-1\" id=\"formVendorLabel\">Dodavatel </h5>";        
						echo "<SELECT class='' autocomplete='off'  data-type=\"select2\" id='filterVendor' name=\"supplier_id\" class=\"\" style='width:98%'>";
						echo "<OPTION value=\"\"></OPTION>";    
						echo listVendors(@$_GET["supplier_id"],1);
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
						echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"spravce_id\" id=\"filterApprover\" style='width:98%'>";
						echo "<OPTION value=\"\"></OPTION>";
						echo listRole("spravce",@$_GET["spravce_id"],1);                           
						echo "</SELECT>";
					?>
				</div>
			</div>
			
			<div class="cell border-left bd-gray border-bottom" style="width:49%">
				<h5 class="m-0 mt-1">Šablona</h5>
				<select class='mb-1 pr-2' id='filterRevizeTemplate' name="template_id"></select>
			</div>
		</div>
		<div class="row bg-lightGray">
			<div class="cell border-left bd-gray border-bottom" style="width:49%" >
				<div class="m-3 mr-2 ml-2">
					<?php
						echo "<h5 class=\"m-0 mt-1\" id=\"\">Stav</h5>";        
						echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"state\" id=\"filterState\" style='width:98%'>";
					    	echo "<OPTION value=\"\"></OPTION>";
							echo "<OPTION value=\"inactive\" ".((IsSet($_GET["state"]) && $_GET["state"]=="inactive") 	? "SELECTED" : "")."> Neaktivní záznamy</OPTION>";
							echo "<OPTION value=\"all\" ".((IsSet($_GET["state"]) && $_GET["state"]=="all") 		? "SELECTED" : "")."> Všechny záznamy</OPTION>";
						echo "</SELECT>";
					?>
				</div>
			</div>
			<div class="cell border-left bd-gray border-bottom" style="width:49%" >
				<div class="m-3 mr-2 ml-2">
					<?php
						echo "<h5 class=\"m-0 mt-1\" id=\"\">Závady</h5>";
						echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"failure\" id=\"filterFailure\" style='width:98%'>";
							echo "<OPTION value=\"\"></OPTION>";
							echo "<OPTION value=\"1\"  ".((IsSet($_GET["failure"]) && $_GET["failure"]=="1") 	? "SELECTED" : "").">Závady nebránící užívání</OPTION>";
							echo "<OPTION value=\"2\"  ".((IsSet($_GET["failure"]) && $_GET["failure"]=="2") 	? "SELECTED" : "").">Závady bránící užívání</OPTION>";
						echo "</SELECT>";
					?>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="cell border-left border-right text-center bd-gray border-bottom" style="width:49%">
				<button class="button primary mt-7" onClick="doGeneralSearch(); return false;"><span class="mif-search" ></span> Hledat</button>
			</div>
		</div>
					
	
		<div class="row">
			<div class="cell text-right">
				
			</div>
		</div>
	</form>
</div>

<script>
    $(document).ready(function(){
  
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

		$("#filterState").select2({
            placeholder:"Aktivní záznamy",
            allowClear:1,
			minimumResultsForSearch :-1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
		$("#filterFailure").select2({
            placeholder:"Všechny záznamy",
            allowClear:1,
			minimumResultsForSearch :-1,
            dropdownCssClass: 'select2-result-300',
            dropdownParent: $('#filterform')
        });
		

		 var url = "json/json.php?action=s2d_revize_templates";
		$("#filterRevizeTemplate").select2({
				data:AjaxLoadData(url,"json"),
				width:'95%',
				placeholder:'Zvolte šablonu', 
				dropdownParent: $('#filterform'),
				allowClear:true}).val(<?php echo @$_GET["template_id"]!="" ? $_GET["template_id"] : "null"?>).trigger("change");
    });


function doGeneralSearch(){
	console.log($("#generalSearchForm").serialize());
	location.replace("list.php?"+$("#generalSearchForm").serialize());
}

	
</script>

