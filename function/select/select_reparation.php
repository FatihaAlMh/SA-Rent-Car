<?php
         if(isset($_GET["idreparation"]))
                  {
                            $idreparation = $_GET["idreparation"];
                            $sql2 ="SELECT r.id,r.type_reparation,r.frais_reparation,r.date_reparation,r.id_vehicule,
                             v.marque AS marque,UPPER(v.matricule) AS matricule,v.modele AS modele
                             FROM reparation r,vehicule v 
                             WHERE r.id_vehicule=v.id AND r.id='$idreparation'";
                            
                            $data2=mysqli_query($bdd,$sql2);
                            if (mysqli_num_rows($data2) > 0)
                            {
                            while($row2=mysqli_fetch_array($data2))
                                   {
                                       
                                        
                                        $type_reparation=$row2["type_reparation"];
                                        $frais_reparation=$row2["frais_reparation"];
                                        $date_reparation=$row2["date_reparation"];
                                        $id_vehicule=$row2["id_vehicule"];
                                        $marque=$row2["marque"];
                                        $matricule=$row2["matricule"];
                                        $modele=$row2["modele"];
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