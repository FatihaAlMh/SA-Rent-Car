<?php


if(isset($_POST['update'])) 

{
  
            $id=$_GET["idagent"];
            $nom=$_POST["nom"];
            $prenom=$_POST["prenom"];
            $sexe=$_POST["sexe"];
            $tel=$_POST["tel"];
            $email=$_POST["email"];
            $role=$_POST["type"];
            $agence=$_POST["agence"];
            
            
            $sql = "UPDATE `agent` SET `nom` = :nom,`prenom` = :prenom,`sexe` = :sexe,`tel` = :tel,`email` = :email,`role` = :role,`id_agence` = :id_agence  WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":nom", $nom);
            $statement->bindValue(":prenom", $prenom);
            $statement->bindValue(":tel", $tel);
            $statement->bindValue(":email", $email);
            $statement->bindValue(":sexe", $sexe);
            $statement->bindValue(":role", $role);
            $statement->bindValue(":id_agence", $agence);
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