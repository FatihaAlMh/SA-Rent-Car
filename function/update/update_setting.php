<?php


if(isset($_POST['update'])) 

{
  
            $id=1;
            $nom_ste= $_POST["nom_ste"];
            $adresse=$_POST["adresse"];
            $ville=$_POST["ville"];
            $tel=$_POST["tel"];
            $fax=$_POST["fax"];
            $email=$_POST["email"];
            $siteweb=$_POST["siteweb"];
            $capital=$_POST["capital"];
            $rc=$_POST["rc"];
            $idf=$_POST["idf"];
            $cnss=$_POST["cnss"];
            $ice=$_POST["ice"];
            $patente=$_POST["patente"];
            $tva=$_POST["tva"];
            $devis=$_POST["devis"];
            $pays=$_POST["pays"];
            $alert_vidange =$_POST["alert_vidange"];
            $alert_chained =$_POST["alert_chained"];
            $alert_assur_visite=$_POST["alert_assur_visite"];
            $nom_bank =$_POST["nom_bank"];
            $RIB=$_POST["RIB"];
            
            $nom_repre=$_POST["nom_repre"];
            $prenom_repre=$_POST["prenom_repre"];
            $cin_repre=$_POST["cin_repre"];
            $codepostal=$_POST["codepostal"];
            
            $folder2 ="image/condition_contrat/"; 
            $image2 = $_FILES['files']['name']; 
            
            
    // update avec image  
    if(isset($_POST["check_changer"]))
    {
        if($_FILES['files']['name'] == "")
        {
            $folder ="image/logo/"; 
            $image = $_FILES['image']['name']; 
            $path = $folder.$image ; 
            $target_file=$folder.basename($_FILES["image"]["name"]);
            $imageFileType=pathinfo($target_file,PATHINFO_EXTENSION);
            $allowed=array('jpeg','png' ,'jpg'); $filename=$_FILES['image']['name']; 
            $ext=pathinfo($filename, PATHINFO_EXTENSION);
            if(!in_array($ext,$allowed) ) 
            {
               include('function/alerts/warning_type_img.php');
            }
            else
            { 
                if(move_uploaded_file( $_FILES['image'] ['tmp_name'], $path))
                {
                $sql = "UPDATE `compte` SET `nom_ste`=:nom_ste,`nom_bank`=:nom_bank,`nom_repre`=:nom_repre,`prenom_repre`=:prenom_repre,`cin_repre`=:cin_repre,`RIB`=:RIB,`rc`=:rc,`ice`=:ice,`idf`=:idf,
                `cnss`=:cnss,`patente`=:patente,`adresse`=:adresse,`ville`=:ville,`codepostal`=:codepostal,`pays`=:pays,`email`=:email,`tel`=:tel,
                `fax`=:fax,`siteweb`=:siteweb,`capital`=:capital,
                `tva`=:tva,`devis`=:devis,`alert_chained`=:alert_chained,`alert_vidange`=:alert_vidange,`alert_assur_visite`=:alert_assur_visite,`image`=:image WHERE `id` = :id";
                        $statement = $conn->prepare($sql);
                        $statement->bindValue(":nom_ste", $nom_ste);
                        $statement->bindValue(":nom_bank", $nom_bank);
                        $statement->bindValue(":nom_repre", $nom_repre);
                        $statement->bindValue(":prenom_repre", $prenom_repre);
                        $statement->bindValue(":cin_repre", $cin_repre);
                        $statement->bindValue(":RIB", $RIB);
                        $statement->bindValue(":rc", $rc);
                        $statement->bindValue(":ice", $ice);
                        $statement->bindValue(":idf", $idf);
                        $statement->bindValue(":cnss", $cnss);
                        $statement->bindValue(":patente", $patente);
                        $statement->bindValue(":adresse", $adresse);
                        $statement->bindValue(":ville", $ville);
                        $statement->bindValue(":codepostal", $codepostal);
                        $statement->bindValue(":pays", $pays);
                        $statement->bindValue(":email", $email);
                        $statement->bindValue(":tel", $tel);
                        $statement->bindValue(":fax", $fax);
                        $statement->bindValue(":siteweb", $siteweb);
                        $statement->bindValue(":capital", $capital);
                        $statement->bindValue(":tva", $tva);
                        $statement->bindValue(":devis", $devis);
                        $statement->bindValue(":alert_chained", $alert_chained);
                        $statement->bindValue(":alert_vidange", $alert_vidange);
                        $statement->bindValue(":alert_assur_visite", $alert_assur_visite);
                        $statement->bindValue(":image", $image);
                        $statement->bindValue(":id", $id);
                        if ($count = $statement->execute())
                        {
                           ?>
                            <script>window.location.href ="details_setting.php";</script> 
                            
                            <?php
                        }
                        else
                        {
                           include('function/alerts/danger_insert.php');
                        }
                }
                else
                {
                  include('function/alerts/danger_upload_img.php');
                }
                    
            }
        }
        else
        {
            //---------------------------------
            $path = $folder2.$image2 ; 
            $target_file=$folder2.basename($_FILES["files"]["name"]);
            $imageFileType=pathinfo($target_file,PATHINFO_EXTENSION);
            $allowed=array('jpeg','png' ,'jpg'); $filename=$_FILES['files']['name']; 
            $ext=pathinfo($filename, PATHINFO_EXTENSION);
            if(!in_array($ext,$allowed) ) 
            {
              include('function/alerts/warning_type_img.php');
            }
            else
            {
                if(move_uploaded_file( $_FILES['files'] ['tmp_name'], $path))
                {
            $folder ="image/logo/"; 
            $image = $_FILES['image']['name']; 
            $path = $folder.$image ; 
            $target_file=$folder.basename($_FILES["image"]["name"]);
            $imageFileType=pathinfo($target_file,PATHINFO_EXTENSION);
            $allowed=array('jpeg','png' ,'jpg'); $filename=$_FILES['image']['name']; 
            $ext=pathinfo($filename, PATHINFO_EXTENSION);
            if(!in_array($ext,$allowed) ) 
            {
               include('function/alerts/warning_type_img.php');
            }
            else
            { 
                if(move_uploaded_file( $_FILES['image'] ['tmp_name'], $path))
                {
                $sql = "UPDATE `compte` SET `nom_ste`=:nom_ste,`nom_bank`=:nom_bank,`nom_repre`=:nom_repre,`prenom_repre`=:prenom_repre,`cin_repre`=:cin_repre,`RIB`=:RIB,`rc`=:rc,`ice`=:ice,`idf`=:idf,
                `cnss`=:cnss,`patente`=:patente,`adresse`=:adresse,`ville`=:ville,`codepostal`=:codepostal,`pays`=:pays,`email`=:email,`tel`=:tel,
                `fax`=:fax,`siteweb`=:siteweb,`capital`=:capital,
                `tva`=:tva,`devis`=:devis,`alert_chained`=:alert_chained,`alert_vidange`=:alert_vidange,`alert_assur_visite`=:alert_assur_visite,`image`=:image,`condition_img`=:condition_img WHERE `id` = :id";
                        $statement = $conn->prepare($sql);
                        $statement->bindValue(":nom_ste", $nom_ste);
                        $statement->bindValue(":nom_bank", $nom_bank);
                        $statement->bindValue(":nom_repre", $nom_repre);
                        $statement->bindValue(":prenom_repre", $prenom_repre);
                        $statement->bindValue(":cin_repre", $cin_repre);
                        $statement->bindValue(":RIB", $RIB);
                        $statement->bindValue(":rc", $rc);
                        $statement->bindValue(":ice", $ice);
                        $statement->bindValue(":idf", $idf);
                        $statement->bindValue(":cnss", $cnss);
                        $statement->bindValue(":patente", $patente);
                        $statement->bindValue(":adresse", $adresse);
                        $statement->bindValue(":ville", $ville);
                        $statement->bindValue(":codepostal", $codepostal);
                        $statement->bindValue(":pays", $pays);
                        $statement->bindValue(":email", $email);
                        $statement->bindValue(":tel", $tel);
                        $statement->bindValue(":fax", $fax);
                        $statement->bindValue(":siteweb", $siteweb);
                        $statement->bindValue(":capital", $capital);
                        $statement->bindValue(":tva", $tva);
                        $statement->bindValue(":devis", $devis);
                        $statement->bindValue(":alert_chained", $alert_chained);
                        $statement->bindValue(":alert_vidange", $alert_vidange);
                        $statement->bindValue(":alert_assur_visite", $alert_assur_visite);
                        $statement->bindValue(":image", $image);
                        $statement->bindValue(":condition_img", $image2);
                        $statement->bindValue(":id", $id);
                        if ($count = $statement->execute())
                        {
                           ?>
                            <script>window.location.href ="details_setting.php";</script> 
                            
                            <?php
                        }
                        else
                        {
                           include('function/alerts/danger_insert.php');
                        }
                }
                else
                {
                  include('function/alerts/danger_upload_img.php');
                }
                    
            }
        }
                else
                {
                    include('function/alerts/danger_upload_img.php');
                }
            }
        }
        
    }
    
    //update sans image 
   else
   {
       if($_FILES['files']['name'] == "")
       {
             $sql = "UPDATE `compte` SET `nom_ste`=:nom_ste,`nom_bank`=:nom_bank,`nom_repre`=:nom_repre,`prenom_repre`=:prenom_repre,`cin_repre`=:cin_repre,`RIB`=:RIB,`rc`=:rc,`ice`=:ice,`idf`=:idf,
            `cnss`=:cnss,`patente`=:patente,`adresse`=:adresse,`ville`=:ville,`codepostal`=:codepostal,`pays`=:pays,`email`=:email,`tel`=:tel,
            `fax`=:fax,`siteweb`=:siteweb,`capital`=:capital,
            `tva`=:tva,`devis`=:devis,`alert_chained`=:alert_chained,`alert_vidange`=:alert_vidange,`alert_assur_visite`=:alert_assur_visite WHERE `id` = :id";
                        $statement = $conn->prepare($sql);
                        $statement->bindValue(":nom_ste", $nom_ste);
                        $statement->bindValue(":nom_bank", $nom_bank);
                        $statement->bindValue(":nom_repre", $nom_repre);
                        $statement->bindValue(":prenom_repre", $prenom_repre);
                        $statement->bindValue(":cin_repre", $cin_repre);
                        $statement->bindValue(":RIB", $RIB);
                        $statement->bindValue(":rc", $rc);
                        $statement->bindValue(":ice", $ice);
                        $statement->bindValue(":idf", $idf);
                        $statement->bindValue(":cnss", $cnss);
                        $statement->bindValue(":patente", $patente);
                        $statement->bindValue(":adresse", $adresse);
                        $statement->bindValue(":ville", $ville);
                        $statement->bindValue(":codepostal", $codepostal);
                        $statement->bindValue(":pays", $pays);
                        $statement->bindValue(":email", $email);
                        $statement->bindValue(":tel", $tel);
                        $statement->bindValue(":fax", $fax);
                        $statement->bindValue(":siteweb", $siteweb);
                        $statement->bindValue(":capital", $capital);
                        $statement->bindValue(":tva", $tva);
                        $statement->bindValue(":devis", $devis);
                        $statement->bindValue(":alert_chained", $alert_chained);
                        $statement->bindValue(":alert_vidange", $alert_vidange);
                        $statement->bindValue(":alert_assur_visite", $alert_assur_visite);
                        $statement->bindValue(":id", $id);
                        if ($count = $statement->execute())
                        {
                          ?>
                            <script>window.location.href ="details_setting.php";</script> 
                            
                            <?php
                        }
                        else
                        {
                            include('function/alerts/danger_insert.php');
                        }
       }
       
       else
       {
           //---------------------------------
            $path = $folder2.$image2 ; 
            $target_file=$folder2.basename($_FILES["files"]["name"]);
            $imageFileType=pathinfo($target_file,PATHINFO_EXTENSION);
            $allowed=array('jpeg','png' ,'jpg'); $filename=$_FILES['files']['name']; 
            $ext=pathinfo($filename, PATHINFO_EXTENSION);
            if(!in_array($ext,$allowed) ) 
            {
              include('function/alerts/warning_type_img.php');
            }
            else
            {
                if(move_uploaded_file( $_FILES['files'] ['tmp_name'], $path))
                {
                    //-----------3
                    $sql = "UPDATE `compte` SET `nom_ste`=:nom_ste,`nom_bank`=:nom_bank,`nom_repre`=:nom_repre,`prenom_repre`=:prenom_repre,`cin_repre`=:cin_repre,`RIB`=:RIB,`rc`=:rc,`ice`=:ice,`idf`=:idf,
            `cnss`=:cnss,`patente`=:patente,`adresse`=:adresse,`ville`=:ville,`codepostal`=:codepostal,`pays`=:pays,`email`=:email,`tel`=:tel,
            `fax`=:fax,`siteweb`=:siteweb,`capital`=:capital,
            `tva`=:tva,`devis`=:devis,`alert_chained`=:alert_chained,`alert_vidange`=:alert_vidange,`alert_assur_visite`=:alert_assur_visite,`condition_img`=:condition_img WHERE `id` = :id";
                        $statement = $conn->prepare($sql);
                        $statement->bindValue(":nom_ste", $nom_ste);
                        $statement->bindValue(":nom_bank", $nom_bank);
                        $statement->bindValue(":nom_repre", $nom_repre);
                        $statement->bindValue(":prenom_repre", $prenom_repre);
                        $statement->bindValue(":cin_repre", $cin_repre);
                        $statement->bindValue(":RIB", $RIB);
                        $statement->bindValue(":rc", $rc);
                        $statement->bindValue(":ice", $ice);
                        $statement->bindValue(":idf", $idf);
                        $statement->bindValue(":cnss", $cnss);
                        $statement->bindValue(":patente", $patente);
                        $statement->bindValue(":adresse", $adresse);
                        $statement->bindValue(":ville", $ville);
                        $statement->bindValue(":codepostal", $codepostal);
                        $statement->bindValue(":pays", $pays);
                        $statement->bindValue(":email", $email);
                        $statement->bindValue(":tel", $tel);
                        $statement->bindValue(":fax", $fax);
                        $statement->bindValue(":siteweb", $siteweb);
                        $statement->bindValue(":capital", $capital);
                        $statement->bindValue(":tva", $tva);
                        $statement->bindValue(":devis", $devis);
                        $statement->bindValue(":alert_chained", $alert_chained);
                        $statement->bindValue(":alert_vidange", $alert_vidange);
                        $statement->bindValue(":alert_assur_visite", $alert_assur_visite);
                        $statement->bindValue(":condition_img", $image2);
                        $statement->bindValue(":id", $id);
                        if ($count = $statement->execute())
                        {
                          ?>
                            <script>window.location.href ="details_setting.php";</script> 
                            
                            <?php
                        }
                        else
                        {
                            include('function/alerts/danger_insert.php');
                        }
      
                }
                else
                {
                    include('function/alerts/danger_upload_img.php');
                }
            }
       }
   }
    
}

  
?>





<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>



