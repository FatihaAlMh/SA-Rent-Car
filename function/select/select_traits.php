<?php
         if(isset($_GET["id"]))
                  {
                          
                           
                            $id_trait_get = $_GET["id"];
                            $sql2 = "SELECT id_trait, id_car, date_trait, prix_trait FROM traites  WHERE id_trait=$id_trait_get";
                            
                            
                            $data2=mysqli_query($bdd,$sql2);
                            while($row2=mysqli_fetch_array($data2))
                                   {
                                       
                                        //------------- trait
				                        $id_trait=$row["id_trait"];
				                        $id_car=$row["id_car"];
				                        $date_trait=$row["date_trait"];
				                        $prix_trait=$row["prix_trait"];
				                        $date_trait2=strftime('%d %B %Y', strtotime($row["date_trait"]));
				                     
                                   }
                                  
                            
                         
                          
                            
                            
                           
                            
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                                        
                                   
                           

                             
                             
          
         
         ?>