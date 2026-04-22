<?php



?>
<!DOCTYPE html>
<html lang="cs">
  <head>
    <meta charset="utf-8">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Revize - Seznam s propadlou platností</title>
    
      <style>
           #data th { padding:8px 5px; font-size:13px; line-height:18px; color:#000;}
           #data th:first-child{border-left:none}
           #data  td {padding:2px; font-size:12px; line-height:18px; color:#111; }
           #data td:first-child{border-left:none}
           #data td:last-child {font-size:10px !important}
            
      </style>
    
  </head>
  <body style="margin:0; padding:0; background:#ffffff; font-family: Arial, Helvetica, sans-serif; color:#111;">
    <center style="width:100%; background:#ffffff;">
      <!-- Container -->
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:980px; margin:0 auto;">
        <!-- Header -->
        <tr>
          <td style="padding:24px 20px; text-align:left;">
            <h1 style="margin:0; font-size:20px; line-height:26px; font-weight:bold; color:#111;">
              Dobrý den,
            </h1>
            <p style="margin:8px 0 0 0; font-size:14px; line-height:20px; color:#555;">
              Níže naleznete tabulku se seznamem revizí, servisů a kalibrací <span style='color:red'> s propadlou platností. </span>
            </p>
          </td>
        </tr>

        <!-- Table -->
        <tr>
          <td style="padding:0 0px 24px 00px;">
            <table id="data" role="table" cellpadding="0" cellspacing="0" border="1"  width="100%" style="border:1px solid #07458daf; border-radius:10px; overflow:hidden;">
              <!-- Table Head -->
              <thead>
                <tr>
                  <th scope="col" align="left" style=" width: 140px;" >Objekt</th>
                  <th scope="col" align="left" style="" >Firma</th>
                  <th scope="col" align="left" style=" width: 200px;">Typ | Název</th>
                  <th scope="col" align="left" style=" width: 80px;">Platnost do</th>
                  <th scope="col" align="left" style=" width: 80px;">Aktualizace</th>
                  <th scope="col" align="left" style=" width: 90px;">Objednávka</th>
                  <th scope="col" align="left" style=" width: 90px;">Realizace</th>
                  <th scope="col" align="left" style=" width: 90px;">Protokol</th>
                </tr>
              </thead>

              <!-- Table Body -->
              <tbody>
                {{rows}}
              </tbody>
            </table>
          </td>
        </tr>

        <!-- Footer / Action -->
        
      </table>
    </center>
  </body>
</html>
