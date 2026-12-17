<?php
if(isset($_POST['insert'])) 

{
       
        $resTid      = function_exists('gp_tenant_id') ? gp_tenant_id() : (int)($_SESSION['tenant_id'] ?? 1);
        $id_client   = $_POST["id_client"] ?? '';
        $id_vehicule = !empty($_POST["id_vehicule"]) ? (int)$_POST["id_vehicule"] : (int)($_GET["id_vehicule"] ?? 0);
        $date_livraison = $_POST["date_livraison"] ?? '';
        $date_reception = $_POST["date_reception"] ?? '';
        $num_contrat = null;
        $etatclient  = $_POST["etatclient"] ?? 'new';
        $nom         = strtoupper(trim((string)($_POST["nom"] ?? '')));
        $prenom      = trim((string)($_POST["prenom"] ?? ''));
        $tel         = trim((string)($_POST["tel"] ?? ''));
        $email       = trim((string)($_POST["email"] ?? ''));
        $cin         = strtoupper(trim((string)($_POST["cin"] ?? '')));
        $permis      = trim((string)($_POST["permis"] ?? ''));
        $date_naissance = trim((string)($_POST["date_naissance"] ?? ''));
        $sexe        = trim((string)($_POST["sexe"] ?? 'Homme')) ?: 'Homme';
        $pays        = trim((string)($_POST["pays"] ?? 'Maroc')) ?: 'Maroc';
        $nationalite = (stripos($pays, 'Maroc') !== false) ? 'Marocaine' : $pays;
        $adresse     = trim((string)($_POST["adresse"] ?? ''));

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
            
           
            $sql = "INSERT INTO `reservation`(`id_client`, `id_vehicule`, `date_livraison`, `date_reception`, `num_contrat`, `tenant_id`) 
           VALUES (:id_client,:id_vehicule,:date_livraison,:date_reception,:num_contrat,:tenant_id)";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":id_client", $id_client);
            $statement->bindValue(":id_vehicule", $id_vehicule);
            $statement->bindValue(":date_livraison", $date_livraison);
            $statement->bindValue(":date_reception", $date_reception);
            $statement->bindValue(":num_contrat", $num_contrat);
            $statement->bindValue(":tenant_id", $resTid, PDO::PARAM_INT);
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
        $sql = "INSERT INTO `client`(`nom`, `prenom`, `cin`, `date_validite`, `permis`, `date_delivree`, `passport`,
         `passport_validite`, `adresse`, `adresse_etranger`, `sexe`, `type`, `date_naissance`, `nationalite`, `pays`, `email`, `tel`,`nom_ste_client`, `ice_client`, `patente_client`, `cnss_client`, `if_client`, `rc_client`, `adresse_ste`, `tenant_id`)
         VALUES (:nom,:prenom,:cin,:date_validite,:permis,:date_delivree,:passport,
         :passport_validite, :adresse, :adresse_etranger, :sexe, :type, :date_naissance, :nationalite, :pays, :email, :tel,:nom_ste_client, :ice_client, :patente_client, :cnss_client, :if_client, :rc_client, :adresse_ste, :tenant_id)";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":nom", $nom);
            $statement->bindValue(":prenom", $prenom);
            $statement->bindValue(":cin", $cin);
            $statement->bindValue(":date_validite", "");
            $statement->bindValue(":permis", $permis);
            $statement->bindValue(":date_delivree", "");
            $statement->bindValue(":passport", "");
            $statement->bindValue(":passport_validite", "");
            $statement->bindValue(":adresse", $adresse);
            $statement->bindValue(":adresse_etranger", "");
            $statement->bindValue(":sexe", $sexe);
            $statement->bindValue(":type", "Particulier");
            $statement->bindValue(":date_naissance", $date_naissance);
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
            $statement->bindValue(":tenant_id", $resTid, PDO::PARAM_INT);
            
            if ($count = $statement->execute())
                        {
                            $id_client_new = (int)$conn->lastInsertId();
                            $sql = "INSERT INTO `reservation`(`id_client`, `id_vehicule`, `date_livraison`, `date_reception`, `num_contrat`, `tenant_id`) 
                            VALUES (:id_client,:id_vehicule,:date_livraison,:date_reception,:num_contrat,:tenant_id)";
                            $statement = $conn->prepare($sql);
                            $statement->bindValue(":id_client", $id_client_new);
                            $statement->bindValue(":id_vehicule", $id_vehicule);
                            $statement->bindValue(":date_livraison", $date_livraison);
                            $statement->bindValue(":date_reception", $date_reception);
                            $statement->bindValue(":num_contrat", $num_contrat);
                            $statement->bindValue(":tenant_id", $resTid, PDO::PARAM_INT);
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