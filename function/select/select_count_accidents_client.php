<?php
         if(isset($_GET["idclient"]))
                  {
                          
                           
                            $idclient = $_GET["idclient"];
                            $sql = "SELECT count(a.id) AS count_accident FROM  client c,contrat t,accidents a  WHERE 
                            a.num_contrat=t.num_contrat AND t.id_client=c.id AND c.id='$idclient'";
                            

                            $data=mysqli_query($bdd,$sql);
                            
                            while($row=mysqli_fetch_array($data))
                                   {
                                      $count_accident=$row['count_accident'];
                                   }
                   
                      
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                                        
                                   
                           

                             
                             
          
         
         ?>