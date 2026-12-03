<?php
include_once('function/Last_id/last_id_client.php');
if(isset($_POST['insert'])) 

{
    
        
          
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
          $redirect=$LastAutoIncrement_client;
          
         
          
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
             
    
        
            $tenantIdInsert = (int)($_SESSION['tenant_id'] ?? 1);
            $ownerAgentInsert = (int)($_SESSION['id_Gbutkm'] ?? 0);
            require_once __DIR__ . '/../commercial_helper.php';
            gp_ensure_commercial_schema($conn);
            $sql = "INSERT INTO `client`(`nom`, `prenom`, `cin`, `date_validite`, `permis`, `date_delivree`, `passport`,
         `passport_validite`, `adresse`, `adresse_etranger`, `sexe`, `type`, `date_naissance`, `nationalite`, `pays`, `email`,
         `tel`,`nom_ste_client`, `ice_client`, `patente_client`, `cnss_client`, `if_client`, `rc_client`, `adresse_ste`, `ville_client`, `codepostal_client`, `tenant_id`, `owner_agent_id`, `lead_source`)
         VALUES (:nom,:prenom,:cin,:date_validite,:permis,:date_delivree,:passport,
         :passport_validite, :adresse, :adresse_etranger, :sexe, :type, :date_naissance, :nationalite, :pays, :email, :tel,:nom_ste_client, :ice_client, :patente_client, :cnss_client, :if_client, :rc_client, :adresse_ste, :ville_client, :codepostal_client, :tenant_id, :owner_agent_id, 'agency')";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":nom", $nom);
            $statement->bindValue(":prenom", $prenom);
            $statement->bindValue(":cin", $cin);
            $statement->bindValue(":date_validite", $cinvld);
            $statement->bindValue(":permis", $numpermis);
            $statement->bindValue(":date_delivree", $permisdelev);
            $statement->bindValue(":passport", $passport);
            $statement->bindValue(":passport_validite", $passportvld);
            $statement->bindValue(":adresse", $adresse);
            $statement->bindValue(":adresse_etranger", $adresseetr);
            $statement->bindValue(":sexe", $sexe);
            $statement->bindValue(":type", $type);
            $statement->bindValue(":date_naissance", $dns);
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
            $statement->bindValue(":tenant_id", $tenantIdInsert, PDO::PARAM_INT);
            $statement->bindValue(":owner_agent_id", $ownerAgentInsert > 0 ? $ownerAgentInsert : null, $ownerAgentInsert > 0 ? PDO::PARAM_INT : PDO::PARAM_NULL);
            
 
            if ($count = $statement->execute())
                        {
                            $newClientId = (int)$conn->lastInsertId();
                            if ($newClientId <= 0) {
                                $newClientId = (int)$redirect;
                            }
                            // Save scanned / imported Permis de Conduire if provided
                            require_once __DIR__ . '/../permis_helper.php';
                            gp_ensure_permis_schema($conn);
                            $rFile = null;
                            $vFile = null;
                            if (!empty($_FILES['permis_recto_file']['tmp_name'])) {
                                $resR = gp_save_permis_upload($_FILES['permis_recto_file'], $tenantIdInsert, $newClientId, 'recto');
                                if (!empty($resR['ok'])) $rFile = $resR['filename'];
                            } elseif (!empty($_POST['permis_recto_b64'])) {
                                $resR = gp_save_permis_base64((string)$_POST['permis_recto_b64'], $tenantIdInsert, $newClientId, 'recto');
                                if (!empty($resR['ok'])) $rFile = $resR['filename'];
                            }
                            if (!empty($_FILES['permis_verso_file']['tmp_name'])) {
                                $resV = gp_save_permis_upload($_FILES['permis_verso_file'], $tenantIdInsert, $newClientId, 'verso');
                                if (!empty($resV['ok'])) $vFile = $resV['filename'];
                            } elseif (!empty($_POST['permis_verso_b64'])) {
                                $resV = gp_save_permis_base64((string)$_POST['permis_verso_b64'], $tenantIdInsert, $newClientId, 'verso');
                                if (!empty($resV['ok'])) $vFile = $resV['filename'];
                            }
                            if ($rFile !== null || $vFile !== null) {
                                $conn->prepare("UPDATE client SET permis_scan_recto = :r, permis_scan_verso = :v, permis_ocr_text = :ocr, permis_scanned_at = NOW() WHERE id = :id")
                                    ->execute([
                                        ':r'   => $rFile,
                                        ':v'   => $vFile,
                                        ':ocr' => trim((string)($_POST['permis_ocr_text'] ?? '')) ?: null,
                                        ':id'  => $newClientId,
                                    ]);
                            }
                            ?>
                            <script>window.location.href ="details_client.php?idclient=<?php echo $newClientId; ?>";</script> 
                            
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