<?php


if(isset($_POST['update'])) 

{
  
            $id=$_GET["idagence"];
            $adresse=$_POST["adresse"];
            $ville=$_POST["ville"];
            $tel=$_POST["tel"];
            $fax=$_POST["fax"];
            $email=$_POST["email"];
            $redirect=$_GET["idagence"];
            
            $sql = "UPDATE `agence` SET `adresse` = :adresse,`ville` = :ville,`tel` = :tel,`fax` = :fax,`email` = :email  WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":adresse", $adresse);
            $statement->bindValue(":ville", $ville);
            $statement->bindValue(":tel", $tel);
            $statement->bindValue(":fax", $fax);
            $statement->bindValue(":email", $email);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                            ?>
                            <script>window.location.href ="details_agence.php?idagence=<?php echo $redirect; ?>";</script> 
                            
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