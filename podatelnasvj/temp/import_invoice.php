<?php
$appFolder = "podatelnasvj";
$protocol = $_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";

$podatelnaSvj["rootPath"]   = $_SERVER["DOCUMENT_ROOT"]."/";
$podatelnaSvj["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"] : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$podatelnaSvj["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/eml";
$podatelnaSvj["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/att";
$podatelnaSvj["tmpPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/tmp";
$podatelnaSvj["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files/".$appFolder."/att";
$podatelnaSvj["urlPath"]    = $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;


include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/email.php");

If (!IsSet($_GET["oid"])){
    die("no objekt_id");
}



$podatelnaSvj["attPathOld"] = $_SERVER["SERVER_NAME"]=="portal.localhost" ? "c:/web/www_Apache/ppmas/upload": "/var/www/upload";

$objekt_id = $_GET["oid"];
$rok    = 24;


$query = "Select * from subject where internal_id=?";
$sql = DBConnection->prepare($query);
$sql->bind_param("i",$objekt_id);
$objekt = SQL_SelectRow($sql);

$query = "Select * FROM rozpocet_polozky WHERE subject_id=?";
$sql = DBConnection->prepare($query);
$sql->bind_param("i",$objekt["subject_id"]);
$polozkyObjektu = SQL_SelectRows($sql);

$stavArray = Array(
    1=>15,
    2=>15,
    3=>30,
    4=>40,
    5=>40,
    90=>30,
    91=>15,
    96=>15,
    97=>15,
    98=>99,
    99=>90,
    100=>90,
    10=>40,
    102=>90
);


//INSERT INTO podatelna_svj_invoice_lastindex (subject_id,fiscalYear,druh_id,lastIndex) SELECT subject_id, fiscalYear,druh_id,(MAX(RIGHT(faktura_id,3)) *1) as 'lastIndex' from podatelna_svj_invoice where subject_id=138 group by fiscalYear, druh_id ON DUPLICATE KEY UPDATE lastIndex=values(lastIndex);


$query = "SELECT f.*, su.ic, s.subject_id, s.invoice_approver, u.displayName, du.prefix, du.ucet, du.kod, fs.resultdate as 'invoiceApprovedDateTime',
(SELECT fs1.resultdate from ppmas.faktury_schvaleno fs1 WHERE fs1.approveID=f.approveID and fs1.typ='v' ORDER BY fs1.resultdate DESC LIMIT 0,1) as 'vyborApprovedDateTime'
            FROM ppmas.faktury f 
                LEFT JOIN ppmas2.supplier su ON su.ic LIKE CONCAT('%', f.dodavatelICO) AND su.active=1
                LEFT JOIN ppmas2.subject s ON s.internal_id=f.oid
                LEFT JOIN ppmas.faktury_schvaleno fs ON fs.approveID=f.approveID and fs.typ='s'
                JOIN ppmas2.users u ON u.id=s.invoice_approver
                JOIN ppmas.faktury_dodavatel_ucet du ON du.id=f.ucetID
            WHERE f.oid=".$objekt["internal_id"]." AND (f.rok=".$rok." OR f.rok=25) AND  f.id NOT IN (SELECT distinct import_id as 'id' from ppmas2.podatelna_svj_invoice WHERE import_id IS NOT NULL) LIMIT 0,100";
echo $query;
$sql = DBConnection->prepare($query);
$faktury = SQL_SelectRows($sql);

echo "<table style='border:1px solid'>";
echo "<tr>
            <th>faktura_id</th>
            <th>subject_id</th>
            <th>vendorId</th>
            <th>state</th>
            <th>druh</th>
            <th>typ</th>
            <th>approver</th>
            <th>approverName</th>
            <th>approve_id</th>
            <th>limit</th>
            <th>VS</th>
            <th>ficalYear</th>
            <th>invoiceDate</th>
            <th>dueDate</th>
            <th>Amount</th>
            <th>BankPrefix</th>
            <th>BankAcc</th>
            <th>BankCode</th>
            <th>InvText</th>
            <th>invoiceApprovedDateTime</th>
            <th>accountingProcessedDateTime</th>
            <th>InvText</th>
            <th>DOC</th>
</tr>";


foreach($faktury as $f){
    $out = "";

    $query = "SELECT fdoc.id as 'id',d.subor,d.filename from ppmas.faktury_dokumenty fdoc
                JOIN ppmas.dokument d ON d.iid=fdoc.id AND typ=\"faktura\"
                WHERE fdoc.fid=".$f["id"]." ORDER BY created";
    $sql = DBConnection->prepare($query);
    $dokumenty = SQL_SelectRows($sql);

    $query = "SELECT p.*
                FROM ppmas.faktury_poznamky p
                WHERE p.fid=".$f["id"]." ORDER BY p.id , p.created ";
    $sql = DBConnection->prepare($query);
    $poznamky = SQL_SelectRows($sql);

    $query = "SELECT * from ppmas.faktury_rozpocet WHERE faid=".$f["id"]." AND cnr>0";
    $sql = DBConnection->prepare($query);
    $polozky = SQL_SelectRows($sql);


    $query = "SELECT s.*,p.* FROM ppmas.faktury_schvaleno s
                JOIN ppmas.domsys_owners o ON o.ownership_id=s.uid
                JOIN ppmas2.persons p ON p.ownership_person_id=o.primary_ownership_person_id
                WHERE s.typ='v' and fid=".$f["id"];
    $sql = DBConnection->prepare($query);
    $schvaleni = SQL_SelectRows($sql);


    $printId = $f["oid"]."-".$f["rok"]."-".$f["druhID"]."-".$f["poradi"];
    $faktura = Array(
        Array("s","faktura_id",   $printId),
        Array("i","subject_id",   $f["subject_id"]),
        Array("s","vendorId",   $f["ic"]),
        Array("i","state",   $stavArray[$f["stav"]]),
        Array("i","druh_id",   $f["druhID"]),
        Array("i","typId",   $f["typID"]),
        Array("i","approver",   $f["invoice_approver"]),
        Array("s","approverName",   $f["displayName"]),
        Array("s","approve_id",   $f["approveID"]),
        Array("i","approve_limit",   $f["VotesCount"]),
        Array("s","variableSymbol",   $f["vs"]),
        Array("i","fiscalYear",   "20".$f["rok"]),
        Array("s","invoiceDate",   $f["doruceno"]),
        Array("s","dueDate",   $f["splatnost"]),
        Array("s","totalAmount",   $f["castka"]),
        Array("s","bankAccountPrefix",   $f["prefix"]),
        Array("s","bankAccountNumber",   $f["ucet"]),
        Array("s","bankAccountCode",   $f["kod"]),
        Array("s","invoiceText",   $f["poznamka"]),
        Array("s","draftProcessedDateTime",  $f["invoiceApprovedDateTime"]),
        Array("s","draftProcessedBy",   $f["displayName"]),
        Array("s","invoiceApprovedDateTime",   $f["invoiceApprovedDateTime"]),
        Array("s","accountingProcessedDateTime",   $f["approved"]),
        Array("s","vyborApprovedDateTime",$f["vyborApprovedDateTime"]),
        Array("i","import_id",   $f["id"])
    );
    if ($f["ic"]==""){
        $out .= "ERROR - Nenalezen dodavatel ".$f["dodavatelICO"]."<br/>";
    }


    SQL_Transaction_Start();
    $fakturaResult = SQL_Insert("podatelna_svj_invoice",$faktura); 
    $error = "";

    $out .= $f["id"]." ; ".$f["printID"]." <br/>";
    if ($fakturaResult->errno == 0){
        // vlozime dokumenty
        if ($dokumenty){
            $dokumentToMove = Array();
            foreach($dokumenty as $k=>$d){
                $newname = GenerateAttachmentID("podatelna_svj_invoice_attachment");
                $contentType = strpos(strtolower($d["subor"]),".pdf") ? "application/pdf" : "plain/text";
                $dokument = Array(
                    Array("i","invoice_id",$fakturaResult->insert_id),
                    Array("i","isPrimary",($k==0)? 1:0),
                    Array("s","file",$newname),
                    Array("s","name",$d["subor"]),
                    Array("s","poznamka",$d["filename"]),
                    Array("s","contentType",$contentType)
                );
                $dokumentResult = SQL_Insert("podatelna_svj_invoice_attachment",$dokument); 
                if ($dokumentResult->errno == 0){
                    $dokumentToMove[$d["filename"]] = $newname;
                    $out .=$f["id"]." ; ".$f["printID"]." ; OK dokument - ".$d["id"]." - ".$d["subor"]."<br/>";   
                }else{
                    $error = 1;
                    $out .= $dokumentResult->error."<br/>";
                    $out .= $f["id"]." ; ".$f["printID"]." ; Chyba importu dokumentu - ".$d["id"]." - ".$d["subor"]."<br/>";            
                    break;
                }
            }
        }

        // vlozime poznamky
        if ($poznamky){
            foreach($poznamky as $p){
                $color = Array(0=>"dark","orange","green","red","orange",98=>"crimson",100=>"dark");
                $poznamka = Array(
                    Array("i","invoice_id",$fakturaResult->insert_id),
                    Array("s","note",$p["poznamka"]),
                    Array("s","color",$color[$p["flag"]]),
                    Array("i","show_vybor",$p["vybor_allow"]),
                    Array("s","created",$p["created"]),
                    Array("s","createdBy",$p["createdby"]),
                    Array("s","createdByName",$p["createdByName"])
                );
                $poznamkaResult = SQL_Insert("podatelna_svj_invoice_notes",$poznamka); 
                if ($poznamkaResult->errno == 0){
                    $out .= $f["id"]." ; ".$f["printID"]." ; OK poznamka - ".$p["id"]." - ".$p["poznamka"]."<br/>";   
                }else{
                    $error = 1;
                    $out .= $f["id"]." ; ".$f["printID"]." ; Chyba importu poznamky - ".$p["id"]." - ".$p["poznamka"]."<br/>";            
                    break;
                }
            }
        }


        // vlozime poznamky
        if ($polozky){
            foreach($polozky as $p){
                $polozka = Array(
                    Array("i","invoice_id",$fakturaResult->insert_id),
                    Array("i","prescript_id",$p["cnr"]),
                    Array("s","castka",$p["castka"]),
                    Array("s","dueDate",$p["splatnost"])
                );
                $polozkaResult = SQL_Insert("podatelna_svj_invoice_rozpocet",$polozka); 
                if ($polozkaResult->errno == 0){
                    $out .= $f["id"]." ; ".$f["printID"]." ; OK polozkaRozpoctu - ".$p["id"]." - ".$p["cnr"]."<br/>";   
                }else{
                    $error = 1;
                    $out .= $f["id"]." ; ".$f["printID"]." ; Chyba importu polozky rozpoctu - ".$p["id"]." - ".$p["cnr"]."<br/>";            
                    break;
                }
            }
        }


        if ($schvaleni){
            
            foreach($schvaleni as $s){
                $clen = Array(
                    Array("i","invoice_id",$fakturaResult->insert_id),
                    Array("s","approve_id",$f["approveID"]),
                    Array("i","person_id",$s["person_id"]),
                    Array("i","subject_id",$s["subject_id"]),
                    Array("s","name",$s["name"]),
                    Array("i","result",($s["result"]==""? 2:$s["result"])),
                    Array("s","reason",$s["reason"]),
                    Array("s","resultDateTime",$s["resultdate"]),
                    Array("s","sentEmail",$s["created"])

                );
                $schvaleniResult = SQL_Insert("podatelna_svj_invoice_approval",$clen); 
                if ($schvaleniResult->errno == 0){
                    $out .= $f["id"]." ; ".$f["printID"]." ; OK Schvalovaci clen - ".$s["id"]." - ".$s["name"]."<br/>";   
                }else{
                    $error = 1;
                    $out .= $f["id"]." ; ".$f["printID"]." ; Chyba importu shchvalovatele - ".$s["id"]." - ".$s["name"]."<br/>";        
                    var_dump($schvaleniResult)  ;
                    echo "<hr/>";
                    var_dump($schvaleni);
                    break;
                }
            }
        }



    }else{
        $error = 1;
        $out .= $f["id"]." ; ".$f["printID"]." ; Chyba importu faktury - hlavni zaznam<br/>";
        var_dump($fakturaResult);
        SQL_Transaction_Rollback();
    }

    $out .= $error;
    if ($error ==""){
        // mame vsechno na urovni DB - presuneme dokumenty
      foreach($dokumentToMove as $old=>$new){
        $p1 = $podatelnaSvj["attPathOld"]."/".$old;
        $p2 = $podatelnaSvj["attPath"]."/".$new;
        $out .= "<br/>".$p1;
        $out .= "<br/>".$p2."<br/>";
        
        if (file_exists($p1)){
            $r = copy($p1,$p2);    
            if (file_exists($p2)){
                $out .= "OK<br/>";
                unlink($p1);
            }else{
                if (IsSet($_GET["ignore"])){
                    $out .=  "<div style='color:red'><b>EEROR - NEW file doesnt exist - IGNORING</b></div>";
                }else{
                    $out .=  "<div style='color:red'><b>EEROR - NEW file doesnt exist - IGNORING</b></div>";
                    $error ="1";
                }
            }
        }else{
            $out.= "<div style='color:red'><b>EEROR - ORIGINAL file doesnt exist - Ignore</b></div>";
        }
        
      }

        if ($error==""){
            echo "<div style='color:green'><b>SQL COMMIT</b></div><hr/>";
            SQL_Transaction_Commit();
            SQL_Delete("ppmas.faktury",$f["id"]);
        }else{
            echo $out;
            echo "<div style='color:red'><b>SQL ROLLBACK</b></div><hr/>";
            SQL_Transaction_Rollback();
        }
        
    }else{
        echo $out;
        echo "<div style='color:red'><b>SQL ROLLBACK</b></div><hr/>";
        SQL_Transaction_Rollback();
    }

   // var_dump($fakturaResult);
    SQL_Transaction_Rollback();
    
}


die();






?>
