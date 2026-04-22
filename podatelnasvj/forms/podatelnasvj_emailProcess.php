<?php
$attachments    = PodatelnaSvjGetEmailAttachments($id);
$email          = PodatelnaSvjGetEmail($id);

// Zobrazeni prilohy
if (!IsSet($attId) || !$attId){
    $attId = count($attachments)>0 ? $attachments[0]["id"] : 0;
}
$attachment = PodatelnaSvjGetEmailAttachmentById($attId);
$options = PodatelnaSvjGetAttachmentOptions($attachment);

if ($email["waitingResponse"]==1){
    $showWaiting        = $email["state"]==20 ? "inherit" : "none";
    $showWrongInvoice   = $email["state"]==30 ? "inherit" : "none";
    $showAttachmentOptions = $showAttProcessed = $showAttAttached = "none";
}else{
    $showAttachmentOptions = "inherit";
    $showWaiting = $showWrongInvoice = $showAttProcessed ="none";
}

// Pokud je jiz priloha pouzita
if ($attachment["attInUse"]>0){
    $showWaiting = $showWrongInvoice ="none";
    $showAttProcessed       = $showAttachmentOptions = "inherit";
}


?>


<div class="grid" style="min-width:1200px !important;">
    <div class="row">
        <h2>Zpracování příloh</h2>
        <hr class="bg-dark"/>
    </div>
    <div class="row bg-lightGray mt-3 mb-3">
        <?php
        $first = false;
        $file = "";
            foreach($attachments as $att){
                $outlined = (is_array($attachment) && $attachment["id"]==$att["id"]) ? "" : "outline";
                echo "  <button class=\"attachmentButton image-button ".$outlined." ".$att["typeColor"]." m-3 ml-5\" id=\"attachment-".$att["id"]."\"  data-invoice=\"".$att["invoiceId"]."\" data-status=\"".$att["type"]."\" onClick='loadAttachment(this)' data-id='".$att["id"]."' data-hash='".$att["file"]."' data-type='".$att["type"]."'>
                            <span class=\"mif-".$att["typeIcon"]." icon\"></span>
                            <span class=\"caption\">".$att["name"]."</span>
                        </button>";
            }

        ?>
    </div>
    <div class="row">
    <div class="cell-6 border-right bd-darkGray border-size-2" id="emailPreview">
        <h4 class="text-light m-0 p-0"><?php echo $email["subject"];?></h4>
        <div class="row" style="border-bottom:1px #808080 solid; p-1">
            <div class="cell-md-6">
                Od : <span class="text-bold"><?php echo $email["senderEmail"];?></span>
            </div>
            <div class="cell-md-6 text-right-md debg" >
                <?php echo $email["receivedDateTime"];?>
            </div>
        </div>
    <?php
            // Pokud email obsahuje PRE element, doplnt White space
            $text = file_get_contents($podatelnaSvj["emlPath"]."/".$email["emailHash"]."plain");
            $text = str_replace("<pre>","<pre style=\"white-space:pre-wrap\">",$text);
            echo "<pre class='font-small text-small'>";
            echo $text;
            echo "</pre>";
        ?>
        </div>
        <div class="cell-6">
            <div id="waitingConfirmationMessage" style="display:<?php echo $showWaiting;?>" class="text-center fg-teal"><h2> <span class="mif-notification"></span> Faktura Čeká na potvrzení <small><br/> Nelze pokračovat ve zpracování</small></h2></div>
            <div id="wrongInvoiceMessage" style="display:<?php echo $showWrongInvoice;?>" class="text-center fg-indigo"><h2> <span class="mif-uninstall"></span> Chybná faktura, čeká na opravu od dodavatele <small><br/> Nelze pokračovat ve zpracování</small></h2></div>
            <div id="attProcessed" style="display:<?php echo $showAttProcessed;?>" class="text-center fg-emerald"><h2> <span class="mif-checkmark"></span> Příloha již byla zpracována </small></h2></div>
            <div id="attachmentOptions"   style="display:<?php echo $showAttachmentOptions;?>" class="text-center border-bottom bd-darkGray mt-1 pb-1">
                <div id="attachmentOptionShowStatus" class="text-center">
                    <?php 
                        echo array_key_exists("showStatus",$options) ? $options["showStatus"]: "";
                    ?>
                </div>
            <strong>Zvolte akci: </strong>
                <button class="button cycle yellow  mr-2" title="Rozdělit dokument" style="<?php echo array_key_exists("auto",$options) ? "":"display:none"?>" id="attachmentOptionAutoSplit" onClick="$('#attachmentAutomaticMultiple').toggle(); $('#attachmentOptionKeep').toggle(); $('#attachmentOptionIgnore').toggle(); updateSpitDocumentFlag()">
                    <span class="mif-cut"></span>
                </button>
                
                <button class="cycle  button success mr-2" title="Zpracovat automaticky" style="<?php echo array_key_exists("auto",$options) ? "":"display:none"?>" id="attachmentOptionAuto" onClick="updateAttachmentType('auto')">
                    <span class="mif-cogs icon"></span>
                </button>
               
                <button class="cycle button warning mr-2" title="Zpracovat ručně" style="<?php echo array_key_exists("manual",$options) ? "":"display:none"?>" id="attachmentOptionManual" onClick="updateAttachmentType('manual')">
                    <span class="mif-user icon"></span>
                </button>
                <button class="cycle button info mr-2" title="Ponechat jako Přílohu:" style="<?php echo array_key_exists("keep",$options) ? "":"display:none"?>" id="attachmentOptionKeep" onClick="updateAttachmentType('keep')">
                    <span class="mif-attachment icon"></span>
                </button>
                <button class="cycle button alert mr-2" title="Ignorovat" style="<?php echo array_key_exists("ignore",$options) ? "":"display:none"?>" id="attachmentOptionIgnore" onClick="updateAttachmentType('ignore')">
                    <span class="mif-cross icon"></span>
                </button>

            </div>
                
            <form style="" id="form_invoicepages">
                <div id="attachmentAutomaticMultiple" class="grid p-2" style="display:none">
                    <div class="row  border-bottom bd-darkGray bg-lightYellow">
                    
                        <div class="cell-2 ">
                            <small>Faktura 1</small>
                            <input type="text" tabindex="1" name="invoicePages[]" value="" class="input input-small invoicePages validate" data-validate="range" placeholder="Příklad: 1-2"/>
                        </div>
                        <div class="cell-2 ">
                            <small>Faktura 2<span class="fg-gray"></span></small>
                            <input type="text" tabindex="2" name="invoicePages[]" value="" class="input input-small invoicePages validate" data-validate="range" placeholder="Příklad: 1-2"/>
                        </div>
                        <div class="cell-2 ">
                            <small>Faktura 3<span class="fg-gray"></span></small>
                            <input type="text" tabindex="3" name="invoicePages[]" value="" class="input input-small invoicePages validate" data-validate="range"  placeholder="Příklad: 1-2"/>
                        </div>
                        <div class="cell-2 ">
                        <small>Faktura 4<span class="fg-gray"></span></small>
                            <input type="text" tabindex="4" name="invoicePages[]" value="" class="input input-small invoicePages"  placeholder="Příklad: 1-2"/>
                        </div>
                        <div class="cell-2 ">
                        <small>Faktura 5<span class="fg-gray"></span></small>
                            <input type="text" tabindex="5" name="invoicePages[]" value="" class="input input-small invoicePages" placeholder="Příklad: 1-2"/>
                        </div>
                        <div class="cell-2 ">
                        <small>Faktura 6<span class="fg-gray"></span></small>
                            <input type="text" tabindex="6" name="invoicePages[]" value="" class="input input-small invoicePages"  placeholder="Příklad: 1-2"/>
                        </div>
                    
                    </div>
                </div>
                </form>
            
            <div  id="attachmentPreview">
                <?php
                if ($attachment){
                    if ($attachment["contentType"] =="application/octet-stream" || $attachment["contentType"] =="application/pdf"){
                       echo "<embed id='attPreview' src='getfile.php?action=podatelnasvj_getEmailAttachment&id=".$attachment["id"]."'  width='100%' height='600px'/>";
                    }else if($attachment["contentType"]=="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" || $attachment["contentType"]=="application/vnd.ms-excel"){
                        echo "<div class='h2 text-light mt-3 pt-1 text-center fg-gray'>Náhled neni k dispozici</div>";
                        echo "<div class='h3 text-light mt-3 pt-1 text-center fg-gray'><a href=\"getfile.php?action=podatelnasvj_getEmailAttachment&id=".$attachment["id"]."\" target=\"_blank\"><span class=\"mif-cloud-download icon\"></span> Stáhnout přílohu</a></div>";
                        echo "<div class='text-center mt-10'>
                        <button class=\"image-button bg-green fg-white\" onClick=\"updateAttachmentType('excel2pdf')\">
                            <span class=\"mif-file-excel icon\"></span>
                            <span class=\"caption\">Převést do PDF a vytěžit</span>
                        </button><br/>
                        <input type=\"checkbox\" data-role=\"checkbox\"onclick=\"$('#form_keepExcelAtt').val($(this).is(':checked') ? 1 :0)\"  data-style=\"2\" data-caption=\"Ponechat Excel jako přílohu faktury\" data-cls-caption=\"fg-green text-bold\" data-cls-check=\"bd-cyan myCheck\">
                    </div>";
                    }else if($attachment["contentType"]=="application/x-zip-compressed"){
                        echo "<div class='h2 text-light mt-3 pt-1 text-center fg-gray'>ZIP Archiv</div>";
                        echo "<div class='h3 text-light mt-3 pt-1 text-center fg-gray'><a href=\"getfile.php?action=podatelnasvj_getEmailAttachment&id=".$attachment["id"]."\" target=\"_blank\"><span class=\"mif-cloud-download icon\"></span> Stáhnout přílohu</a></div>";

                        echo $attachment["state"]==10 ? "<div class='text-center mt-10' id=\"attachmentZipButton\">
                                    <button class=\"image-button bg-green fg-white\"  onClick=\"attachementZipLoadContent('".$attachment["id"]."'); return false;\">
                                       <span class=\"mif-file-zip icon\"></span>
                                       <span class=\"caption\">Zobrazit obsah archivu</span>
                                    </button><br/>
                                </div>" : "";
                        echo  "<div id='attachementZipContent'></div>";
                        
        
                   }else{
                       echo "<div class='h2 text-light mt-3 pt-1 text-center fg-gray'>Náhled neni k dispozici</div>";
                       echo "<div class='h3 text-light mt-3 pt-1 text-center fg-gray'><a href=\"getfile.php?action=podatelnasvj_getEmailAttachment&id=".$attachment["id"]."\" target=\"_blank\"><span class=\"mif-cloud-download icon\"></span> Stáhnout přílohu</a></div>";
                    }
                }else{
                    echo "  <div class=\"h1 text-light mt-10 pt-5 text-center fg-gray\"> Zvolte přílohu</div>
                            <div class=\"h3 text-light mt-5 text-center fg-gray\"> Zvolte přílohu v horní části</div>";
                }
                ?>
                
            </div>
        </div>
</div>



<form style="display:none" id="form_fancyform">
    <input type="hidden" name="id" value="<?php echo @$attachment["id"];?>" id="form_activeButtonId"/>
    <input type="hidden" name="action" value="podatelnasvj_updateAttachmentType"/>
    <input type="hidden" name="type" value="<?php echo @$activeStav?>" id="form_activeButtonType"/>
    <input type="hidden" name="pages" value="" id="form_splitToPages"/>
    <input type="hidden" name="pagesFlag" value="0" id="form_pagesFlag"/>
    <input type="hidden" name="keepExcelAtt" value="0" id="form_keepExcelAtt"/>

</form>
