@<?php
$db = mysqli_connect("127.0.0.1","root","Harsco123$","ppmas2",3306);
if(!$db){echo "DB_CONN_FAIL"; exit(1);} 
mysqli_set_charset($db,"utf8");
$res=mysqli_query($db,"SELECT state_id,state_name,allow_changeTo,require_change_note,state_color,state_icon FROM helpdesk_state ORDER BY state_id");
while($row=mysqli_fetch_assoc($res)){ echo $row["state_id"]."|".$row["state_name"]."|".$row["allow_changeTo"]."|".$row["require_change_note"]."|".$row["state_color"]."|".$row["state_icon"]."\n"; }
?>
