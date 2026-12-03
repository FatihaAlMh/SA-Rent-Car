<?php


if(isset($_POST['delete'])) 

{
    

    
  
            $id=$_GET["id"];
            $sql = "DELETE FROM `infraction` WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                             ?>
                            <script>window.location.href ="list_infraction.php";</script> 
                            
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