<?php
    

    $document_types = Array(
        "D"=>Array(
            "header"=>"Dokument",
            "subhead"=>"",
            "mid"=>"document_name"
            ),
        "R"=>Array(
            "header"=>"Report",
            "subhead"=>"",
            "mid"=>"report_type",
            "date"=>"report_date"
            ),
        "Z"=>Array(
            "header"=>"Zápis",
            "subhead"=>"",
            "mid"=>"zapis_type",
            "date"=>"zapis_date"
            ),
        "S"=>Array(
            "header"=>"Smlouva",
            "subhead"=>"type_name",
            "mid"=>"zapis_type",
            "date"=>"zapis_date"
        )
        
    );

    if (!array_key_exists($type,$document_types)) die("uknmown document type");

    switch ($type){
        case "D";
            $data = getDocument($id);
        break;
        case "R":
            $data = getReport($id);
        break;
        case "Z":
            $data = getZapis($id);
        break;
        case "S":
            $data = getSmlouva($id);
        break;
    }
ob_clean();
?>

<div class="container-fluid">


    <!-- header -->
    <div class="row  bg-grayWhite  border-radius-10 bd-darkRed border">
        <div class="cell-4 m-0">
            <h2 class="text- mb-0 ml-10 mt-4 text-normal fg-darkRed"> <span class="mif-file-pdf"></span> <?php echo $document_types[$type]["header"]?></h2>
        </div>
        <div class="cell-5 text  mt-1 border-radius-10  yBlue">
            <h6 class="text- m-2 mt-0 text-bold"><?php echo $data["subject_name"]?></h6>
            <?php
                switch ($type){
                    case "D":
                        echo "<h6 class='text- m-2 mt-0 text-bold'>".$data[($document_types[$type]["mid"])]."</h6>";
                    break;
                    case "R":
                    case "Z":
                        echo "<h6 class='text- m-2 mt-0 text-bold'>".$data[($document_types[$type]["mid"])]." ze dne ".DateTime::createFromFormat("Y-m-d", $data[($document_types[$type]["date"])])->format("d.m.Y")  ."</h6>";
                    break;
                    case "S":
                        echo "<h6 class='text- m-2 mt-0 text-bold'>".$data[($document_types[$type]["subhead"])]."</h6>";
                    break;
                }
            ?>
            
        </div>
        <div class="cell-3 text  mt-1 border-radius-10  yBlue">
            <h6 class="text-right m-2 mt-0 text-light"><?php echo $data["displayName"]?></h6>
            <h6 class="text-right m-2 mt-0 text-light"><?php echo DateTime::createFromFormat("Y-m-d H:i:s", $data["created"])->format("d.m.Y")?></h6>
        </div>
    </div>
   
    <div class="row">
        <div class="cell-4  border-right bd-darkRed border-size-2 bg-light">
            <h6 class="text-light mb-0 ml-10 m-2 fg-darkRed"> Seznam dokumentů</h6>
            <hr/>
            <ul data-role="listview" data-view="content" class='bg-light' >
            <?php
                // get Attachments
                $atts = docGetAttachments($type,$id);
                $currentNode = "";
                foreach ($atts as $att){
                    $node = $currentNode=="" ? "node current current-select" : "";
                    $currentNode = $currentNode=="" ? $att["attachment_id"] : $currentNode;
                    if ($att["document_type"]=="S"){
                        if ($att["document_category"]=="S"){
                            $color = "red";
                            $textCls = "fg-red text-bold";
                            $title = "Smlouva";
                        }else{
                            if ($att["document_category"]=="D"){
                                $color = "cyan";
                                $textCls = "fg-dark";
                                $title = "Dodatek ke smlouvě";
                            }else if ($att["document_category"]=="P"){
                                $color = "orange";
                                $textCls = "fg-dark";
                                $title = "Příloha";
                            }else{
                                $color = "orange";
                                $textCls = "fg-dark";
                                $title = "Ostatní";
                            }
                        }
                    }else{
                        $color = "orange";
                        $title = "Hlavní dokument";
                    }
                    echo "  <li class=\"".$node."\" data-icon=\"<span class='mif-file-pdf fg-".$color."'>\" onclick='console.log($(this).data()); documentLoadPreview($(this)); return false'  id='attachment_item_".$att["attachment_id"]."' data-attachmentid=\"".$att["attachment_id"]."\" data-isremoved='0' data-type=\"".$type."\" data-parentid=\"".$id."\" data-name=\"".$att["displayName"]."\"
                                data-caption=\"<div style='white-space: nowrap; overflow: hidden; text-overflow:ellipsis; width:280px; !important' class='".$textCls."'>".$att["displayName"]."</div>\"
                                data-content='<div class=\"darkGrey\">".$title." | ". DateTime::createFromFormat("Y-m-d H:i:s", $att["created"])->format("d.m.Y")."</div>'>";
                    echo (securityCheckRoleAccess(Array()) && $att["document_type"]=="S" &&  $att["document_category"]!="S" )? "<a href='#' onclick=\"Fancybox.show([{src: 'form.php?action=smlouva_att_edit&id=".$att["attachment_id"]."',type: 'iframe',width:'800',height:'500', preloader: 'true',autoSize: 'true',cache: false}]);\" class='place-right fg-orange'><span class='mif-pencil mif-2x mt-1 mr-2'></span></a>" : "";
                    echo securityCheckRoleAccess(Array()) && $node=="" ? "<a href='#' onclick=\"$(this).parent().data('isremoved',1); documentRemoveAttachment(".$att["attachment_id"].");  return false;\" class='place-right fg-red'><span class='mif-cancel mif-2x mt-1'></span></a>" : "";
                    
                    echo "</li>";
                }

             echo  $type=="S" ? "  <li class=\"mt-10 op-lime-hi\" data-icon=\"<span class='mif-plus fg-green'>\" onClick=\"Fancybox.show([{src: 'form.php?action=smlouva_att_add&source=smlouva_attachment&id=".$id."',type: 'iframe',width:'800',height:'500',preloader: 'true',cache: false,}]); return false\" data-caption=\"<div class='mt-2 text-bold'>Přidat přílohu</div>\"></li>" : "";
                                       

            ?>
            </ul>
            
        </div>
        <div class="cell-8 " style="min-width:800px;height:800px !important"  id="attachmentPreview">
            <embed src="getfile.php?action=document&id=<?php echo $currentNode;?>"  width="100%" height="100%"/>
        </div>
    </div>
</div>


