<?php
         $__setTid = !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : 1;
         $sql = "SELECT *,devis AS devis2,SUBSTR(devis, 1, 3) AS devis,SUBSTR(devis, 5, 773) AS devis_represente FROM compte WHERE tenant_id = {$__setTid} ORDER BY id DESC LIMIT 1";
         $data=mysqli_query($bdd,$sql);   

         while($row=mysqli_fetch_array($data))
           {
            $nom_repre= $row['nom_repre'];
            $prenom_repre= $row['prenom_repre'];
            $cin_repre= $row['cin_repre'];
            $image= $row['image'];
            $nom_ste= $row["nom_ste"];
            $adresse=$row["adresse"];
            $ville=$row["ville"];
            $codepostal=$row["codepostal"];
            $pays=$row["pays"];
            $tel_compte=$row["tel"];
            $fax=$row["fax"];
            $email_compte=$row["email"];
            $siteweb=$row["siteweb"];
            $capital=$row["capital"];
            $nom_bank=$row["nom_bank"];
            $RIB=$row["RIB"];
            $rc=$row["rc"];
            $idf=$row["idf"];
            $cnss=$row["cnss"];
            $ice=$row["ice"];
            $patente=$row["patente"];
            $tva=$row["tva"];
            $devis=$row["devis"];
            $devis2=$row["devis2"];
            $alert_vidange =$row["alert_vidange"];
            $alert_chained =$row["alert_chained"];
            $devis_represente =$row["devis_represente"];
            $alert_assur_visite=$row["alert_assur_visite"];
            $condition_img=$row["condition_img"];
           
            
           }
         
         ?>