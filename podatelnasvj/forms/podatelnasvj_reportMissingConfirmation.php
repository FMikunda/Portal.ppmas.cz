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
    $showAttachmentOptions = "none";
}else{
    $showAttachmentOptions = "inherit";
    $showWaiting = $showWrongInvoice = "none";
}
?>


<div class="grid" style="min-width:1200px !important;">
    <div class="row">

        <div class="cell">
            
                   <div class="cell">
                        <h2 class="fg-lightIndigo"> <span class="class mif-uninstall"></span> Žádost o zaslání potvrzení</h2>
                        <hr class="bg-green"/>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <div class="row">
        <div class="cell-6 border-right bd-darkGray border-size-2" id="emailsWaitingConfirmation">
            <div class="grid">
                <div class="row">
                    <div class="cell">
                        <div class="row" style="width:800px !important">
                            <h2 class="text-light fg-indigo m-0 p-0"><?php echo $email["subject"];?></h2>
                        </div>
                        <div class="row" style="border-bottom:1px #808080 solid; p-1porta">
                            <div class="cell-md-6">
                                Od : <span class="text-bold"><?php echo $email["senderEmail"];?></span>
                            </div>
                            <div class="cell-md-6 text-right-md debg" >
                                <?php echo $email["receivedDateTime"];?>
                            </div>
                        </div>
                        <div class="row" style="border-bottom:1px #808080 solid; p-1porta" id="previewAttachmentList">
                            <?php
                                if ($attachments){
                                    foreach($attachments as $att){
                                        echo '<button class="image-button m-1" id="originalAttachment'.$att["id"].'" onClick="replyAttachmentToggle('.$att["id"].')"><span class="mif-attachment icon"></span><span class="caption">'.$att["name"].'</span</button>';
                                    }
                                }else{
                                    echo "Email neobsahuje Přílohy";
                                }
                            ?>

                        </div>
                        <div >
                            <?php
                                // Pokud email obsahuje PRE element, doplnt White space
                                $text = file_get_contents($podatelnaSvj["emlPath"]."/".$email["emailHash"]);
                                $text = str_replace("<pre>","<pre style=\"white-space:pre-wrap\">",$text);
                                echo $text;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="cell-6 bg-lightGray">
            <div id="emailReplyCompose">
                <div class="row" style="width:800px !important">
                    <h2 class="text-light fg-emerald m-0 p-0">RE: Žádost o doplnění údajů | <?php echo $email["subject"];?></h2>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid; p-1porta">
                    <div class="cell-md-6 inline-form">
                        Komu :   <input type="text" autocomplete='off' class="metro-input" style="width:250px" name="recipients"  value="<?php echo $email["senderEmail"];?>" id="form_recipients_visible"/>
                    </div>
                    <div class="cell-md-6 text-right-md debg" >
                        Od: podatelna@ppmas.cz
                    </div>
                </div>
                <div class="row bg-light" style="border-bottom:1px #808080 solid; p-1porta" id="previewAttachmentList">
                    <?php
                        if ($attachments){
                            $hasAtt = 1;
                            foreach($attachments as $att){
                                echo '  <button class="image-button m-1 replyAttachmentButton" id="replyAttachment'.$att["id"].'" data-id="'.$att["id"].'" style="display:none" onClick="replyAttachmentToggle(\''.$att["id"].'\')"><span class="mif-attachment icon"></span><span class="caption">'.$att["name"].'</span></button>';
                            }
                        }else{
                            $hasAtt = 0;
                            echo "Email neobsahuje Přílohy";
                        }
                        if($hasAtt==1){
                            echo "<div id='replyAttachmentHelp' class='cell text-center'><h3 class='text-light fg-darkgray'> &lt &lt; Klikněte na přílohu v původním emailu pro přidání k odpovědi</h3></div>";
                        }

                    ?>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid; p-1porta" id="emailReplyFormRow">
                <form id="form_fancyform">
                <input type="hidden" name="id" value="<?php echo $id?>" id="form_id"/>
                <input type="hidden" name="action" value="podatelnasvj_reportMissingConfirmation"/>
                <input type="hidden" name="attachments" value="" id="form_attachments"/>
                <input type="hidden" name="recipients" value="<?php echo $email["senderEmail"];?>" id="form_recipients"/>


<h4 class="mt-3 mb-0 p-0">Text Odpovědi:</h4>
<textarea class="m-5" rows="15" cols="90" name="responseText">


S Pozdravem

<?php echo $_SESSION["displayName"]?>

SVJ Podatelna

PRAGUE PROPERTY MANAGEMENT,A.S.
Čs.exilu 2288/38,143 00 Praha 4 Modřany
e-mail:podatelna@ppmas.cz
</textarea>
</form>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid; p-1porta" id="emailReplyButtonRow">
                        <div class="cell text-center align-center">
                            <button class="command-button success  rounded m-1" onclick="submitEmailReplyForm();">
                                <span class="mif-mail icon"></span>
                                <span class="caption">
                                    Odeslat odpověd
                                    <small>Email bude označen - Čeká na potvrzení</small>
                                </span>
                            </button>
                        </div>
                </div>
            </div>
        </div>


</div>





