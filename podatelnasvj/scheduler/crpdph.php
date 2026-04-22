<?php


  ini_set ( "display_errors", 1);

  ini_set ( "display_startup_errors", 1);

  ini_set ( "html_errors", "1");

  error_reporting(E_ALL & ~E_NOTICE);

  

$client = new SoapClient('https://adisrws.mfcr.cz/adistc/axis2/services/rozhraniCRPDPH.rozhraniCRPDPHSOAP?wsdl',array("trace"=>1));

//echo "<pre>";

//print_r($soap->__getFunctions()); // array('SearchResponse Search(Search $parameters)')



$result = $client->getStatusNespolehlivyPlatce(array('dic'=>$_GET["dic"]));



$json = array();

if ($result){

  if ($result->status->statusCode==0){

    foreach ($result->statusPlatceDPH->zverejneneUcty as $ucet){

      foreach ($ucet as $u){

        $u = $u->standardniUcet;

        if ($u->cislo+0 == 0) continue;

        $predcisli = $u->predcisli+0 == 0 ? "" : $u->predcisli;

        array_push($json,array("ucet"=>$u->cislo,"kod"=>$u->kodBanky,"predcisli"=>$predcisli));

      }

    }
echo "<pre>";
    echo json_encode($json,JSON_UNESCAPED_UNICODE);  

  }

}







?>


?>