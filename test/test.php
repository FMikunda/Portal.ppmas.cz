<?php
$mime = <<<EOT
DATA:------=_Part_419302_377569603.1768788535842
Content-Type: application/pdf; name=004112602740.pdf
Content-Transfer-Encoding: base64
EOT;


$mime = str_replace(["\r\n", "\r"], "\n", $mime);   // normalize line breaks
$mime = preg_replace("/\n[ \t]+/", " ", $mime);     // unfold headers (RFC 822)


if (preg_match('/name="?([^";\s]+)"?/i', $mime, $matches)){
    echo $matches[1];
}





?>