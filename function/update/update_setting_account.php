<?php


if(isset($_POST['update'])) 

{
  
            $id=$_SESSION['id_Gbutkm'];
            $tel=$_POST["tel"];
            $email=$_POST["email"];
            
            
            $sql = "UPDATE `agent` SET `tel` = :tel,`email` = :email WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":tel", $tel);
            $statement->bindValue(":email", $email);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                            ?>
                            <script>window.location.href ="account.php";</script> 
                            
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