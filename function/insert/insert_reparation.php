<?php
if(isset($_POST['insert'])) 

{
          
           $type_reparation=$_POST["type_reparation"];
          $frais_reparation=$_POST["frais_reparation"];
          $id_vehicule=$_POST["id_vehicule"];
          $date_reparation=$_POST["date_reparation"];
       
           
           $sql = "INSERT INTO `reparation`(`type_reparation`, `frais_reparation`, `date_reparation`, `id_vehicule`)
            VALUES (:type_reparation, :frais_reparation, :date_reparation, :id_vehicule)";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":type_reparation", $type_reparation);
            $statement->bindValue(":frais_reparation", $frais_reparation);
            $statement->bindValue(":date_reparation", $date_reparation);
            $statement->bindValue(":id_vehicule", $id_vehicule);
         
            
            if ($count = $statement->execute())
                        {
                          
                            ?>
                            <script>window.location.href ="list_Reparation.php";</script> 
                            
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