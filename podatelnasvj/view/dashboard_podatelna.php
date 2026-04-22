<div class="row">
     <!-- <div class="cell-3 text-center ">
          <h3 class="fg-magenta text-bold"><span class="mif-mail"></span> Zpracování pošty</h3>
          <hr class="bg-gray m-3"/>
          <a href="processeml.php" class="nostyle fg-darkPink fg-magenta-hover">
            <div class="icon-box border bd-darkPink m-2">
              <div class="icon bg-lightMagenta fg-white"><span class="mif-mail"></span></div>
              <div class="content p-4">
                  <div class="text-upper">Nezpracovaných emailů</div>
                  <div class="text-upper text-bold h3"><?php echo PodatelnaSvjDashboardStatsCounter("processeml")?></div>
              </div>
            </div>
          </a>
          <a href="processeml.php" class="nostyle fg-darkPink fg-magenta-hover">
            <div class="icon-box border bd-darkPink m-2">
              <div class="icon bg-lightMagenta fg-white"><span class="mif-attachment"></span></div>
              <div class="content p-4">
                <div class="text-upper">Nezpracovaných příloh</div>
                <div class="text-upper text-bold h3"><?php echo PodatelnaSvjDashboardStatsCounter("processatt")?></div>
              </div>
            </div>
          </a>
      </div>-->

      <div class="cell-4 text-center">
        <h3 class="fg-magenta text-bold"><span class="mif-attachment"></span> Zpracování příloh</h1>
        <hr class="bg-gray m-3 border"/>
        <div class="border bd-gray p-2 bg-lighter border-radius-10" style="height:33rem; overflow:auto">
        <?php
           $attachments = PodatelnaSvjDashboardAttachments();
          if ($attachments){
            foreach($attachments as $k=>$v){
              echo "<a href='processatt.php?state=".$v["id"]."|".$v["name"]."' style='color:inherit' title='Zobrazit detaily'>
                  <div class=\"mt-6\">
                    <div class=\"clear\">
                        <div class=\"place-left fg-".$v["color"]."\">".$v["name"]."</div>
                        <div class=\"place-right fg-".$v["color"]."\"><strong>".$v["pocet"]."</strong></div>
                    </div>
                    <div data-role=\"progress\" data-value=\"".$v["pocet"]."\" data-cls-bar=\"bg-".$v["color"]."\"></div>
                </div></a>
              ";
            }
          }
        ?>
        </div>
      </div>

      <div class="cell-4 text-center ">
        <h3 class="fg-magenta text-bold"><span class="mif-comment"></span> Stav Faktur</h1>
        <hr class="bg-gray m-3"/>
        <div class="border bd-gray p-2 bg-lighter border-radius-10" style="height:33rem; overflow:auto">
        <?php
          $invoices = PodatelnaSvjDashboardInvoicesByState("svj");
          if ($invoices){
            foreach($invoices as $k=>$v){
              echo "<a href='invoices.php?state=".$v["id"]."|".$v["stavName"]."' style='color:inherit' title='Zobrazit detaily'>
                  <div class=\"mt-6\">
                    <div class=\"clear\">
                        <div class=\"place-left fg-".$v["stavColor"]."\">".$v["stavName"]."</div>
                        <div class=\"place-right\"><strong>".$v["pocet"]."</strong></div>
                    </div>
                    <div data-role=\"progress\" data-value=\"".$v["pocet"]."\" data-cls-bar=\"bg-".$v["stavColor"]."\"></div>
                </div></a>
              ";
            }
          }
        ?>
        </div>
      </div>
      

      <div class="cell-4 text-center">
        <h3 class="fg-magenta text-bold"><span class="mif-user"></span> Faktury čekající na správce</h1>
        <hr class="bg-gray m-3"/>
        <div class="border bd-gray p-2 bg-lighter border-radius-10" style="height:33rem; overflow:auto">
        <?php
          $invoices = PodatelnaSvjDashboardInvoiceByApprover();
          if ($invoices){
            foreach($invoices as $k=>$v){
              $color = $v["pocet"]<10 ? "lime" : ($v["pocet"]<20 ? "orange" : "red");
              echo "
                <a href='processdraft.php?approver=".$v["id"]."|".$v["displayName"]."' style='color:inherit' title='Zobrazit detaily'>
                  <div class=\"mt-6\">
                    <div class=\"clear\">
                        <div class=\"place-left\">".$v["displayName"]."</div>
                        <div class=\"place-right\"><strong>".$v["pocet"]."</strong></div>
                    </div>
                    <div data-role=\"progress\" data-value=\"".$v["pocet"]."\" data-cls-bar=\"bg-".$color."\"></div>
                </div></a>
              ";
            }
          }
        ?>
        </div>
      </div>


    </div>