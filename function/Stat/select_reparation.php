<?php

      

    
       
       
                            $sql = "SELECT `id`,YEAR(`date_reparation`), SUM(`frais_reparation`) AS prix_total_repar,COUNT(id) AS quantite_repar
FROM reparation WHERE 
YEAR(`date_reparation`)='$Years_Filtre'
GROUP BY YEAR(`date_reparation`)";
                            $data=mysqli_query($bdd,$sql);
                            $numofrows = mysqli_num_rows($data);
                            if($numofrows>=1)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        
                                        $prix_total_repar=$row["prix_total_repar"];
                                        $quantite_repar=$row["quantite_repar"];
                                   }
                            }
                            else
                            {
                                        $prix_total_repar=0;
                                        $quantite_repar=0;  
                            }
                            
                             
                           
          
         
         ?>