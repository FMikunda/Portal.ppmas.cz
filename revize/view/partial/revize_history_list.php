<?php
$data = RevizeGetHistoryList($id);
?>
<div class="grid" style='width:800px'>
   
        <div class="row border-bottom bd-gray">
            <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Archív</h2></div>
            <hr class="bg-darkGray"/>
        </div>
        <div class="row">
        <div class="cell">
            <table class="table striped row-hover">
                <tr>
                    <th>Dodavatel</th>
                    <th>Platnost Od</th>
                    <th>Platnost Do</th>
                    <th>Závady</th>
                    <th>Dokumenty</th>
                    <th>Poznámky</th>
                </tr>
                <?php

                foreach($data as $d){
                    echo "<tr>";
                    echo "<td>".$d["supplierName"]."</td>";
                    echo "<td>".($d["validFrom"]=="" ? "" : DateTime::createFromFormat("Y-m-d", $d["validFrom"])->format("d.m.Y"))."</td>";
                    echo "<td>".($d["validTill"]=="" ? "" :DateTime::createFromFormat("Y-m-d", $d["validTill"])->format("d.m.Y"))."</td>";
                    echo "<td align='center'>".RevizeFailureParseJson($d["failureArray"])."</td>";
                    echo "<td align='center'><a href='#' onclick=' Fancybox.show([{src: \"ajax.php?action=revize_history_documents&id=".$d["id"]."\",type: \"ajax\", preloader: \"true\",width: \"600\",height : \"400\",autoSize: \"false\",cache: false}])' title='Zobrazit Dokumenty'><span class='mif-stack text-small'></span> ".$d["docCount"]."</a></td>";
                    echo "<td align='center'><a href='#' onclick=' Fancybox.show([{src: \"ajax.php?action=revize_detail_note&source=history&id=".$d["id"]."\",type: \"ajax\", preloader: \"true\",width: \"800\",height : \"400\",autoSize: \"false\",cache: false}])' title='Zobrazit Dokumenty'><span class='mif-list text-small'></span> ".$d["noteCount"]."</a></td>";
                    
                    echo "</tr>";
                }


                ?>
            </table>
        </div>

        </div>
</div>