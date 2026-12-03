<?php
if(isset($_POST['gen_facture'])) 

{
          $idplus1=$LastAutoIncrement_facture+1;
          $num_facture='FT'.date("dmY").'00'.$idplus1;
          $num_contrat=$_GET["num_contrat"];
          $date_facture=date("Y-m-d");
            
            $sql = "INSERT INTO `facture`(`num_facture`, `num_contrat`, `date_facture`) VALUES (:num_facture, :num_contrat, :date_facture)";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":num_facture", $num_facture);
            $statement->bindValue(":num_contrat", $num_contrat);
            $statement->bindValue(":date_facture", $date_facture);
           
            
            if ($count = $statement->execute())
                        {
                          
                            $sql2 = "UPDATE `contrat` SET `num_facture`=:num_facture WHERE `num_contrat` = :num_contrat";

                          $statement = $conn->prepare($sql2);
                          $statement->bindValue(":num_facture", $num_facture);
                          $statement->bindValue(":num_contrat", $num_contrat);
 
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