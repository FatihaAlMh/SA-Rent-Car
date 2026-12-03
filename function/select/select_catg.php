<?php
         if(isset($_GET["idcatg"]))
                  {
                          
                           
                            $idagent = $_GET["idcatg"];
                            $sql2 = "SELECT * FROM `categorie` where id=$idagent";
                            $data2=mysqli_query($bdd,$sql2);
                            if (mysqli_num_rows($data2) > 0)
                            {
                            while($row2=mysqli_fetch_array($data2))
                                   {
                                       
                                        
                                        $categorie=$row2["categorie"];
                                       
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