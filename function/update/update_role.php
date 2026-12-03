<?php


if(isset($_POST['update'])) 

{
            $id=$_GET["idagent"];
            
            if (!isset($_POST['vehicule'])){$vehicule='no';}else{$vehicule=$_POST["vehicule"];}
            if (!isset($_POST['categorie'])){$categorie='no';}else{$categorie=$_POST["categorie"];}
            if (!isset($_POST['reservation'])){$reservation='no';}else{$reservation=$_POST["reservation"];}
            if (!isset($_POST['client'])){$client='no';}else{$client=$_POST["client"];}
            if (!isset($_POST['agence'])){$agence='no';}else{$agence=$_POST["agence"];}
            if (!isset($_POST['agent'])){$agent='no';}else{$agent=$_POST["agent"];}
            if (!isset($_POST['entretien'])){$entretien='no';}else{$entretien=$_POST["entretien"];}
            if (!isset($_POST['devis'])){$devis='no';}else{$devis=$_POST["devis"];}
            if (!isset($_POST['contrat'])){$contrat='no';}else{$contrat=$_POST["contrat"];}
            if (!isset($_POST['facture'])){$facture='no';}else{$facture=$_POST["facture"];}
            if (!isset($_POST['parametre'])){$parametre='no';}else{$parametre=$_POST["parametre"];}
            if (!isset($_POST['statistique'])){$statistique='no';}else{$statistique=$_POST["statistique"];}
            
            
            $sql = "UPDATE `role` SET `vehicule` = :vehicule,`categorie` = :categorie,`reservation` = :reservation,
            `client` = :client,`agence` = :agence,`agent` = :agent,`entretien` = :entretien,`devis` = :devis,
            `contrat` = :contrat,`facture` = :facture,`parametre` = :parametre,`statistique` = :statistique
            WHERE `code_agent` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":vehicule", $vehicule);
            $statement->bindValue(":categorie", $categorie);
            $statement->bindValue(":reservation", $reservation);
            $statement->bindValue(":client", $client);
            $statement->bindValue(":agence", $agence);
            $statement->bindValue(":agent", $agent);
            $statement->bindValue(":entretien", $entretien);
            $statement->bindValue(":devis", $devis);
            $statement->bindValue(":contrat", $contrat);
            $statement->bindValue(":facture", $facture);
            $statement->bindValue(":parametre", $parametre);
            $statement->bindValue(":statistique", $statistique);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                            ?>
                            <script>window.location.href ="list_agent.php";</script> 
                            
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