 <?php 

    // Temp - Tohle bude resit import emailu
    
    $email = HelpdeskGetEmailById($id);


    

    if ($email["ticket_id"]!=""){
        echo "K emailu je prirazen tiket - zobrazime detail";
    }else{
        if ($email["state_id"]==25){
            //vice osob
            $data = HelpdeskSearchPersonByEmail($email["senderEmail"]);
            require_once("view/partial/email_confirm_person.php");
        }elseif($email["state_id"]==10){
            // Neznamy majitel - vyhledavani
            $source = "email";
            require_once("view/partial/search_person.php");
        }else{
            // Unikatni osoba
            $person = person_GetPersonByOwnershipPersonId($email["ownership_person_id"]);
            if($person){
                require_once("view/partial/email_ownership_card.php");
            }else{
                $source = "email";
                require_once("view/partial/search_person.php");
            }
            
        }
    }
?>