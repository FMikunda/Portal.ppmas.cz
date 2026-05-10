<?php



$itemsLeft = Array(

// NAME, ICON, PERM, ITEMS, LINK

    "revize"=>Array(
        "name"          =>"Revize, Servis a Kalibrace",
        "icon"          =>"tools",
        "perm"          => Array("spravce","helpdesk"),
        "link"          =>"revize/list.php",
        ),
        "doc"=>Array(
            "name"          =>"Dokumenty",
            "icon"          =>"books",
            //"perm"          => Array("platby","spravce","podatelna","ucetni","helpdesk"),
            "perm"          => Array(),
            "items"         => Array(
                                0=>Array( 
                                            "name"  =>"Dokumenty",
                                            "icon"  =>"",
                                            "perm"  =>Array("spravce","helpdesk"),
                                            "link"  =>"dokumenty.php"
                                    ), 
                                1=>Array(   "name"  =>"Smlouvy",
                                            "icon"  =>"",
                                            "perm"  =>Array("spravce","helpdesk"),
                                            "link"  =>"smlouvy.php"),
                                
                                2=>Array(   "name"  =>"Reporty",
                                            "icon"  =>"",
                                            "perm"  =>Array("spravce","helpdesk"),
                                            "link"  =>"reporty.php"),

                                3=>Array(   "name"  =>"Zápisy",
                                            "icon"  =>"",
                                            "perm"  =>Array("spravce","helpdesk"),
                                            "link"  =>"zapisy.php")
                            )
            ),
    "finance"=>Array(
            "name"          =>"Finance",
            "icon"          =>"money",
            "perm"          => Array("platby","spravce","podatelna","ucetni"),
            "items"         => Array(
                                0=>Array( 
                                        "name"  =>"Podatelna SVJ",
                                        "icon"  =>"",
                                        "perm"  =>Array("platby","spravce","ucetni","podatelna"),
                                        "link"  =>"podatelnasvj/index.php"
                                    ), 
                                1=>Array(   "name"  =>"Podatelna PPM",
                                            "icon"  =>"",
                                           // "perm"  =>Array("platby","spravce","ucetni","podatelna"),
                                           "perm" => Array("podatelna"),
                                            "link"  =>"podatelnappm/index.php")
                            )
            ),
    "helpdesk"=>Array(
            "name"          =>"EDA",
            "icon"          =>"",
            //"perm"          => Array("platby","spravce","podatelna","ucetni"),
            "perm"          => Array(),
            "items"         => Array(
                                0=>Array( 
                                        "name"  =>"Požadavky",
                                        "icon"  =>"",
                                        "perm"  =>Array("platby","spravce","ucetni","podatelna"),
                                        "link"  =>"helpdesk/index.php"
                                    )
                                
                            )
    )
    
);

$itemsRight = Array(

    // NAME, ICON, PERM, ITEMS, LINK
    
        "admin"=>Array(
            "name"          =>"Administrace",
            "icon"          =>"cogs",
            "perm"          => Array("podatelna"),
            "items"         => Array(
                                0=>Array( 
                                        "name"  =>"Administrace objektů",
                                        "icon"  =>"",
                                        "perm"  =>Array(),
                                        "link"  =>"admsubject.php"
                                    ),
                                1=>Array( 
                                        "name"  =>"Administrace uživatelů",
                                        "icon"  =>"",
                                        "perm"  =>Array(),
                                        "link"  =>"admuser.php"
                                ),
                                2=>Array( 
                                    "name"  =>"Administrace dodavatelů",
                                    "icon"  =>"",
                                    "perm"  =>Array("podatelna"),
                                    "link"  =>"admsupplier.php"
                                ),
                                3=>Array( 
                                    "name"  =>"Administrace Faktur PPM",
                                    "icon"  =>"",
                                    "perm"  =>Array("podatelna"),
                                    "link"  =>"adminvppm.php"
                                ),
                                4=>Array( 
                                    "name"  =>"Administrace karty objektů",
                                    "icon"  =>"",
                                    "perm"  =>Array("podatelna"),
                                    "link"  =>"admsubjectcard.php"
                                )
                            )
            )
    );




?>


<div data-role="appbar" class="bg-lightCrimson fg-white app-bar" data-role-appbar="true">
    <a href="<?php echo "index.php"; ?>" class="brand bg-crimson text-bold pl-5 pr-5 pt-4"><h5>Portál PPM</h5></a>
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
                            }else if (array_key_exists("link",$data)){
                                  echo "<a href='".$data["link"]."' class='app-bar-item active-toggle'><span class='ml-2 app-bar-name'>".$data["name"]."</span></a>";
                            }
                        }
                    ?>
			</div>

            <div class="app-bar-container ml-auto">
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
              
                
              	<!--<a href="#" onclick="Fancybox.show([{src:'#userinfo',type:'inline'}])" class="app-bar-item active-toggle">-->
                    <a href="#" onClick="Fancybox.show([{ src: 'ajax.php?action=user_settings&id=<?php echo @$_SESSION["user_id"]?>', type: 'ajax'}])" class="app-bar-item active-toggle">
				<span class="ml-2 app-bar-name"><?php echo @$_SESSION["displayName"]?></span>
			</a>
            </div>
            <a href="../oauth.php?action=logout" class="app-bar-item fg-white bg-dark">
                <span class="mif-exit mif-2x"></span>
            </a>
        </div>
    </div>
    <div class="grid" id="userinfo" style="width:900px; display:none">
	<pre class="text-small">
			<?php var_dump($_SESSION);?>
	</pre>
</div>

    <?php



    ?>