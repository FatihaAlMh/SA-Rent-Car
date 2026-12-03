<?php


if(isset($_POST['update'])) 

{
  
          $id=$_GET["idclient"];
          $nom=$_POST["nom"];
          $prenom=$_POST["prenom"];
          $sexe=$_POST["sexe"];
          $dns=$_POST["dns"]; 
          $tel=$_POST["tel"];
          $email=$_POST["email"];
          $adresse=$_POST["adresse"];
          $adresseetr=$_POST["adresseetr"];
          $numpermis=$_POST["numpermis"];
          $permisdelev=$_POST["permisdelev"]; 
          $nationalite=$_POST["nationalite"];
          $cin=$_POST["cin"];
          $pays=$_POST["pays"];
          $passport=$_POST["passport"];
          $type=$_POST["type"];
          $cinvld2=$_POST["cinvld"];
          $passportvld2=$_POST["passportvld"];
          $redirect=$_GET["idclient"];
          
          if (!empty($_POST['nom_ste_client'])) {$nom_ste_client = $_POST["nom_ste_client"];} else {$nom_ste_client = null;}
          if (!empty($_POST['ice_client'])) {$ice_client = $_POST["ice_client"];} else {$ice_client = null;}
          if (!empty($_POST['patente_client'])) {$patente_client = $_POST["patente_client"];} else {$patente_client = null;}
          if (!empty($_POST['cnss_client'])) {$cnss_client = $_POST["cnss_client"];} else {$cnss_client = null;}
          if (!empty($_POST['if_client'])) {$if_client = $_POST["if_client"];} else {$if_client = null;}
          if (!empty($_POST['rc_client'])) {$rc_client = $_POST["rc_client"];} else {$rc_client = null;}
          if (!empty($_POST['adresse_ste'])) {$adresse_ste = $_POST["adresse_ste"];} else {$adresse_ste = null;}
          if (!empty($_POST['ville_client'])) {$ville_client = $_POST["ville_client"];} else {$ville_client = null;}
          if (!empty($_POST['codepostal_client'])) {$codepostal_client = $_POST["codepostal_client"];} else {$codepostal_client = null;}
         
          
          
          
          if($cinvld2=="" && $passportvld2=="" )
          {
            $cinvld="";
            $passportvld="";
          }
           else if($cinvld2!="" && $passportvld2=="" )
          {
            
            $cinvld=$cinvld2; 
            $passportvld="";
          }
          else if ($cinvld2=="" && $passportvld2!="" )
          {
            
            $passportvld=$passportvld2; 
            $cinvld="";
            
          }
          
          else
          {
            $cinvld=$cinvld2; 
            $passportvld=$passportvld2; 
          }
            
            
            
            
            $sql = "UPDATE `client` SET `nom`=:nom,`prenom`=:prenom,`cin`=:cin,`date_validite`=:cinvld,`permis`=:numpermis,`date_delivree`=:permisdelev,`passport`=:passport,`passport_validite`=:passportvld,`adresse`=:adresse,`adresse_etranger`=:adresseetr,`sexe`=:sexe,`type`=:type,`date_naissance`=:dns,`nationalite`=:nationalite,`pays`=:pays,`email`=:email,`tel`=:tel  
            ,`nom_ste_client`=:nom_ste_client,`ice_client`=:ice_client,`patente_client`=:patente_client,`cnss_client`=:cnss_client,`if_client`=:if_client,`rc_client`=:rc_client,`adresse_ste`=:adresse_ste,`ville_client`=:ville_client, `codepostal_client`=:codepostal_client
            WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":nom", $nom);
            $statement->bindValue(":prenom", $prenom);
            $statement->bindValue(":cin", $cin);
            $statement->bindValue(":cinvld", $cinvld);
            $statement->bindValue(":numpermis", $numpermis);
            $statement->bindValue(":permisdelev", $permisdelev);
            $statement->bindValue(":passport", $passport);
            $statement->bindValue(":passportvld", $passportvld);
            $statement->bindValue(":adresse", $adresse);
            $statement->bindValue(":adresseetr", $adresseetr);
            $statement->bindValue(":sexe", $sexe);
            $statement->bindValue(":type", $type);
            $statement->bindValue(":dns", $dns);
            $statement->bindValue(":nationalite", $nationalite);
            $statement->bindValue(":pays", $pays);
            $statement->bindValue(":email", $email);
            $statement->bindValue(":tel", $tel);
            $statement->bindValue(":nom_ste_client", $nom_ste_client);
            $statement->bindValue(":ice_client", $ice_client);
            $statement->bindValue(":patente_client", $patente_client);
            $statement->bindValue(":cnss_client", $cnss_client);
            $statement->bindValue(":if_client", $if_client);
            $statement->bindValue(":rc_client", $rc_client);
            $statement->bindValue(":adresse_ste", $adresse_ste);
            $statement->bindValue(":ville_client", $ville_client);
            $statement->bindValue(":codepostal_client", $codepostal_client);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                            ?>
                            <script>window.location.href ="details_client.php?idclient=<?php echo $redirect; ?>";</script> 
                            
                            <?php
                        }
          
            else
                        {
                                    
                            include('function/alerts/danger_insert.php');
                        }

               
}

  
?>

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>