<?php


if(isset($_POST['update'])) 

{
  
          $id=$_GET["id_devis"];
          $lieu_livraison=$_POST["lieu_livraison"];
          $date_livraison=$_POST["date_livraison"]; 
          $lieu_reception=$_POST["lieu_reception"];
          $date_reception=$_POST["date_reception"]; 
          $prix_jour=$_POST["prix_jour"];
          $duree_validite=$_POST["duree_validite"];
          $mode_reglm=$_POST["mode_reglm"];
          $condiction_reglm=$_POST["condiction_reglm"];
          $id_vehicule=$_POST["id_vehicule"];
          $id_client=$_POST["id_client"];
          $id_agence=$_POST["id_agence"];
          $redirect=$_GET["id_devis"];  

            
            $sql = "UPDATE `devis` SET `lieu_livraison`=:lieu_livraison,`date_livraison`=:date_livraison,
`lieu_reception`=:lieu_reception,`date_reception`=:date_reception,`prix_jour`=:prix_jour,
`duree_validite`=:duree_validite,`mode_reglm`=:mode_reglm,`condiction_reglm`=:condiction_reglm,
`id_client`=:id_client,`id_vehicule`=:id_vehicule,`id_agence`=:id_agence WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_livraison", $lieu_livraison);
            $statement->bindValue(":date_livraison", $date_livraison);
            $statement->bindValue(":lieu_reception", $lieu_reception);
            $statement->bindValue(":date_reception", $date_reception);
            $statement->bindValue(":prix_jour", $prix_jour);
            $statement->bindValue(":duree_validite", $duree_validite);
            $statement->bindValue(":mode_reglm", $mode_reglm);
            $statement->bindValue(":condiction_reglm", $condiction_reglm);
            $statement->bindValue(":id_client", $id_client);
            $statement->bindValue(":id_vehicule", $id_vehicule);
            $statement->bindValue(":id_agence", $id_agence); 
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                            ?>
                            <script>window.location.href ="details_devis.php?id_devis=<?php echo $redirect; ?>";</script> 
                            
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