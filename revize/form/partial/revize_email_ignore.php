<form name="" action="savedata.php" id="revize_ignore_email" method="POST">
                <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_ignore_email"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $id;?>"/>
                <div class="row pt-10" >
                    <div class="cell border p-0 m-0 bd-darkRed m-1 border-radius-10">
                        <div class="bg-darkRed pt-1 pb-1 border-radius-10">
                            <h2 class="text-light m-1 fg-white">Ignorovat Email
                        </div>
                        <div class="grid" style="height:10rem; overflow-y:auto">
                            <div class='text-center m-3 pt-5'><input type='checkbox' name='ignoreEmailConfirmation' id='ignoreEmailConfirmation' data-role='checkbox' value='1'   data-cls-caption='fg-red text-bold' data-caption='Potvrzuji, že email neobsahuje relevantní informace a lze ho ignorovat'/></div>
                             <div class="cell text-center"><button id="button_spravce" class='button alert' onClick='return revizeConfirmIgnoreEmail("revize_ignore_email")'>Ignorovat email</button></div>
                        </div>
                    </div>
                </div>
            </form>