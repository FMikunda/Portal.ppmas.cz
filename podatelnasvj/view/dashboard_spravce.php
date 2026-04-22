<div class="row text-center">
    <div class="cell ">
        <h3 class="fg-magenta text-"><span class="mif-comment"></span> Stav Faktur</h1>
        <hr class="bg-gray m-3"/>
    </div>
</div>

<div class="row text-center">
  <div class="cell  text-center">
    <div class="row">
        <?php
          $invoices = PodatelnaSvjDashboardInvoicesByState("svj",$_SESSION["user_id"]);
          if ($invoices){
            foreach($invoices as $k=>$v){
              echo "
              <div class='cell-4 '>
              <a href='invoices.php?state=".$v["id"]."|".$v["stavName"]."&approver=".$_SESSION["user_id"]."|".$_SESSION["displayName"]."' style='color:inherit' title='Zobrazit detaily'>
              <div class=' text-center border bd-gray p-2 border-radius-10 bg-lightGray'>
                  <div >
                  
                    <div class=\"mt-6\">
                      <div class=\"clear\">
                          <div class=\"place-left h6 fg-".$v["stavColor"]."\">".$v["stavName"]."</div>
                          <div class=\"place-right h4 m-0 p-0\"><strong>".$v["pocet"]."</strong></div>
                      </div>
                      <div data-role=\"progress\" data-value=\"".$v["pocet"]."\" data-cls-bar=\"bg-white".$v["stavColor"]."\" data-cls-back=\"bg-white\"></div>
                    </div>
                  </div>
                  </div></a>
                  </div>
              ";
            }
          }
        ?>
    </div>
  </div>
</div>