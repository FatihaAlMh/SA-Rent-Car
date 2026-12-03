<?php
    
       
                            $sql = "SELECT COUNT(*) AS count_contrat FROM `contrat` WHERE dateinsert=$Years_Filtre";
                            $data=mysqli_query($bdd,$sql);
                            $row=mysqli_fetch_array($data);
                            $count_contrat=$row["count_contrat"];
                                   
                           
                             
                            
                             
                           
          
         
         ?>