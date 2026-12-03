<?php


if(isset($_POST['update'])) 

{
  
          $num_facture=$_GET["num_facture"];
          $date_facture=$_POST["date_facture"]; 
          $prix_jour=$_POST["prix_jours"];
          $frais_retard=$_POST["frais_retard"];
          $frais_supl=$_POST["frais_supl"];
          $prix_avence=$_POST["prix_avence"];
          
          
             

            
            $sql = "UPDATE facture f,contrat t SET f.date_facture=:date_facture,f.frais_retard=:frais_retard,
            f.frais_supl=:frais_supl,t.prix_jour=:prix_jour,t.prix_avance=:prix_avance
            WHERE f.num_facture=:num_facture AND t.num_facture=:num_facture";
            
         

            $statement = $conn->prepare($sql);
            $statement->bindValue(":date_facture", $date_facture);
            $statement->bindValue(":frais_retard", $frais_retard);
            $statement->bindValue(":frais_supl", $frais_supl);
            $statement->bindValue(":prix_jour", $prix_jour);
            $statement->bindValue(":prix_avance", $prix_avence);
            $statement->bindValue(":num_facture", $num_facture);
 
            if ($count = $statement->execute())
                        {
                          
                              ?>
                                        <script>window.location.href ="details_facture.php?num_facture=<?php echo $num_facture; ?>";</script> 
                                        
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