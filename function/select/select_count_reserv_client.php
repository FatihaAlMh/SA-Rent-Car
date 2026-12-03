<?php
         if(isset($_GET["idclient"]))
                  {
                          
                           
                            $idclient = $_GET["idclient"];
                            $sql = "SELECT count(*) AS count_reserv FROM contrat WHERE id_client='$idclient'";
                            $data=mysqli_query($bdd,$sql);
                            
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                            
                                     
                                                      $count_reserv=$row['count_reserv'];
                                                      
                                                     if($count_reserv>1)
                                                     {
                                                      $count_reserv_string= $count_reserv.' Réservations'; 
                                                     }
                                                     else
                                                     {
                                                       $count_reserv_string= $count_reserv.' Réservation'; 
                                                     }
                                                      
                                                      
                                                    
          
                                     
                                     
                                   }
                            
                           
                         
                          
                            
                            
                           
                            
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                                        
                                   
                           

                             
                             
          
         
         ?>