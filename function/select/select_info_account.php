<?php
    
                          
                            
                            $idagent = $_SESSION['id_Gbutkm'];
                            $sql2 = "SELECT id, UPPER(nom) as nom, prenom, sexe, tel, email, pass, role FROM agent WHERE  id='$idagent'";
                            $data2=mysqli_query($bdd,$sql2);
                            if (mysqli_num_rows($data2) > 0)
                            {
                            while($row2=mysqli_fetch_array($data2))
                                   {
                                       
                                        
                                        $nom=$row2["nom"];
                                        $prenom=$row2["prenom"];
                                        $tel=$row2["tel"];
                                        $sexe=$row2["sexe"];
                                        $email=$row2["email"];
                                        $pass=$row2["pass"];
                                     
                                        $role=$row2["role"];
                                        
                                   }
                                  
                            }
                            else
                            {
                                 echo"<script>window.open('error2.php', '_self');</script>  ";   
                            }
                         
                          
                            
                            
                           
                            
           
        
                                        
                                   
                           

                             
                             
          
         
         ?>