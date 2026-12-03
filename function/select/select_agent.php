<?php
         if(isset($_GET["idagent"]))
                  {
                          
                           
                            $idagent = $_GET["idagent"];
                            $sql2 = "SELECT a.id, UPPER(a.nom) as nom, a.prenom, a.sexe, a.tel, a.email, a.pass, a.role, a.id_agence,an.ville AS agence_ville FROM agent a, agence an WHERE a.id_agence=an.id AND a.id='$idagent'";
                            $data2=mysqli_query($bdd,$sql2);
                            if (mysqli_num_rows($data2) > 0)
                            {
                            while($row2=mysqli_fetch_array($data2))
                                   {
                                       
                                        $id_agent=$row2["id"];
                                        $nom=$row2["nom"];
                                        $prenom=$row2["prenom"];
                                        $tel=$row2["tel"];
                                        $sexe=$row2["sexe"];
                                        $email=$row2["email"];
                                        $pass=$row2["pass"];
                                     
                                        $role=$row2["role"];
                                        $agence=$row2["id_agence"];
                                        $agenceville=$row2["agence_ville"];
                                   }
                                  
                            }
                            else
                            {
                                 echo"<script>window.open('error2.php', '_self');</script>  ";   
                            }
                         
                          
                            
                            
                           
                            
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                                        
                                   
                           

                             
                             
          
         
         ?>