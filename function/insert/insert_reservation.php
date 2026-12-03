<?php
if(isset($_POST['insert'])) 

{
       
        $id_client_new=$LastAutoIncrement_client+1;
        $id_client=$_POST["id_client"] ?? '';
        $id_vehicule = !empty($_POST["id_vehicule"]) ? (int)$_POST["id_vehicule"] : (int)($_GET["id_vehicule"] ?? 0);
        $date_livraison=$_POST["date_livraison"] ?? '';
        $date_reception=$_POST["date_reception"] ?? '';
        $num_contrat = null;
        $etatclient = $_POST["etatclient"] ?? 'new';
        $nom=trim((string)($_POST["nom"] ?? ''));
        $prenom=trim((string)($_POST["prenom"] ?? ''));

        if ($id_vehicule <= 0) {
            echo '<div class="alert alert-danger m-3">Veuillez sélectionner un véhicule valide.</div>';
            return;
        }
        //for insert client new
        $nom_ste_client = null;
        $ice_client = null;
        $patente_client = null;
        $cnss_client = null;
        $if_client = null;
        $rc_client = null;
        $adresse_ste = null;
        
        
       if($etatclient=="old")
       
       {
            
           
            $sql = "INSERT INTO `reservation`(`id_client`, `id_vehicule`, `date_livraison`, `date_reception`, `num_contrat`) 
           VALUES (:id_client,:id_vehicule,:date_livraison,:date_reception,:num_contrat)";
               $statement = $conn->prepare($sql);
            $statement->bindValue(":id_client", $id_client);
            $statement->bindValue(":id_vehicule", $id_vehicule);
            $statement->bindValue(":date_livraison", $date_livraison);
            $statement->bindValue(":date_reception", $date_reception);
            $statement->bindValue(":num_contrat", $num_contrat);
            if ($count = $statement->execute())
                        {
                          
                             ?>
                            <script>window.location.href ="list_reservation.php";</script> 
                            
                            <?php
                            
                        }
          
            else
                        {
                                    
                            include('function/alerts/danger_insert.php');
                        }
           
       }
       
      else  
    {
        $sql = "INSERT INTO `client`(`id`,`nom`, `prenom`, `cin`, `date_validite`, `permis`, `date_delivree`, `passport`,
         `passport_validite`, `adresse`, `adresse_etranger`, `sexe`, `type`, `date_naissance`, `nationalite`, `pays`, `email`, `tel`,`nom_ste_client`, `ice_client`, `patente_client`, `cnss_client`, `if_client`, `rc_client`, `adresse_ste`)
         VALUES (:id,:nom,:prenom,:cin,:date_validite,:permis,:date_delivree,:passport,
         :passport_validite, :adresse, :adresse_etranger, :sexe, :type, :date_naissance, :nationalite, :pays, :email, :tel,:nom_ste_client, :ice_client, :patente_client, :cnss_client, :if_client, :rc_client, :adresse_ste)";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":id", $id_client_new);
            $statement->bindValue(":nom", $nom);
            $statement->bindValue(":prenom", $prenom);
            $statement->bindValue(":cin", "");
            $statement->bindValue(":date_validite", "");
            $statement->bindValue(":permis", "");
            $statement->bindValue(":date_delivree", "");
            $statement->bindValue(":passport", "");
            $statement->bindValue(":passport_validite", "");
            $statement->bindValue(":adresse", "");
            $statement->bindValue(":adresse_etranger", "");
            $statement->bindValue(":sexe", "");
            $statement->bindValue(":type", "");
            $statement->bindValue(":date_naissance", "");
            $statement->bindValue(":nationalite", "");
            $statement->bindValue(":pays", "");
            $statement->bindValue(":email", "");
            $statement->bindValue(":tel", "");
            $statement->bindValue(":nom_ste_client", $nom_ste_client);
            $statement->bindValue(":ice_client", $ice_client);
            $statement->bindValue(":patente_client", $patente_client);
            $statement->bindValue(":cnss_client", $cnss_client);
            $statement->bindValue(":if_client", $if_client);
            $statement->bindValue(":rc_client", $rc_client);
            $statement->bindValue(":adresse_ste", $adresse_ste);
            
            if ($count = $statement->execute())
                        {
                            $sql = "INSERT INTO `reservation`(`id_client`, `id_vehicule`, `date_livraison`, `date_reception`, `num_contrat`) 
                            VALUES (:id_client,:id_vehicule,:date_livraison,:date_reception,:num_contrat)";
                            $statement = $conn->prepare($sql);
                            $statement->bindValue(":id_client", $id_client_new);
                            $statement->bindValue(":id_vehicule", $id_vehicule);
                            $statement->bindValue(":date_livraison", $date_livraison);
                            $statement->bindValue(":date_reception", $date_reception);
                            $statement->bindValue(":num_contrat", $num_contrat);
                            if ($count = $statement->execute())
                                {
                                  
                                     ?>
                            <script>window.location.href ="list_reservation.php";</script> 
                            
                            <?php
                                    
                                }
          
                            else
                                {
                                            
                                    include('function/alerts/danger_insert.php');
                                }
                            
                        }
            else
                        {
                            include('function/alerts/danger_insert.php');
                        }
    
        
    }
        
         
            
            
            
            
                                  
                        
                    
                        
              

}

  
?>

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>