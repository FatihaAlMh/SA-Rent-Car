<?php
         if(isset($_GET["idclient"]))
                  {
                          
                           
                            $idclient = $_GET["idclient"];
                            $sql = "SELECT count(*) AS count_infraction FROM infraction WHERE id_client='$idclient'";
                            $data=mysqli_query($bdd,$sql);
                           
                            while($row=mysqli_fetch_array($data))
                                   {
                                       $count_infraction=$row['count_infraction'];
                                    }
                   
                      
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                                        
                                   
                           

                             
                             
          
         
         ?>