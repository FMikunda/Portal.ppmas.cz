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



//INSERT INTO faktury Select * from faktury2 WHERE oid=1228 and (rok=24 OR rok=25);
//INSERT INTO faktury_schvaleno Select * from faktury_schvaleno2 WHERE fid IN (Select id from faktury WHERE oid=1228 and (rok=24 OR rok=25)); 
//INSERT INTO faktury_rozpocet Select * from faktury_rozpocet2 WHERE faid IN (Select id from faktury WHERE oid=1228 and (rok=24 OR rok=25));
//INSERT INTO faktury_poznamky Select * from faktury_poznamky2 WHERE fid IN (Select id from faktury WHERE oid=1228 and (rok=24 OR rok=25));
//INSERT INTO faktury_dokumenty Select * from faktury_dokumenty2 WHERE fid IN (Select id from faktury WHERE oid=1228 and (rok=24 OR rok=25));
//
//INSERT INTO ppmas.faktury_rozpocet (faid,cnr,castka,splatnost) SELECT i.import_id,r.prescript_id,r.castka,r.dueDate  FROM ppmas2.podatelna_svj_invoice_rozpocet r JOIN ppmas2.podatelna_svj_invoice i ON i.id=r.invoice_id WHERE invoice_id = 11544;
//INSERT INTO ppmas.faktury_poznamky (fid,created,createdby,createdByName,poznamka,flag,vybor_allow) SELECT i.import_id,n.created,n.createdBy,n.createdByName,n.note,1 as `flag`,1 as `vybor_allow` FROM ppmas2.podatelna_svj_invoice_notes n JOIN ppmas2.podatelna_svj_invoice i ON i.id=n.invoice_id WHERE invoice_id = 11518; 
//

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

$query = "Select a.file,a.name,a.contentType,d.filename, i.faktura_id
                FROM ppmas2.podatelna_svj_invoice i 
                JOIN ppmas2.podatelna_svj_invoice_attachment a ON a.invoice_id=i.id
                JOIN ppmas.faktury_dokumenty fd ON fd.fid=i.import_id
                JOIN ppmas.dokument d ON d.iid=fd.id AND d.typ='faktura'
            WHERE i.import_id IN (Select f.id from ppmas.faktury f WHERE f.oid=".$objekt["internal_id"]." AND (f.rok=24 OR f.rok=25))  
            ORDER BY `i`.`faktura_id` DESC
    ";
echo $query;
$sql = DBConnection->prepare($query);
$faktury = SQL_SelectRows($sql);


foreach($faktury as $f){
    $out = "";

    $old = $podatelnaSvj["attPathOld"]."/".$f["filename"];
    $new = $podatelnaSvj["attPath"]."/".$f["file"];

    echo "<h6>". implode("\t",$f)."</h6>";

    if (file_exists($new)){
        $r = copy($new,$old);    
        if (file_exists($old)){
            echo  "<div style='color:green'><b>OK</b></div>";
            unlink($new);
        }else{
            echo  "<div style='color:red'><b>EEROR - NEW file doesnt exist - IGNORING</b></div>";
       }
    }else{
        echo  "<div style='color:red'><b>ERROR - NEW file doesnt exist - Ignore</b></div>";
    }

}
 


die();






?>
