<?php

      

    
       
       
                            $sql = "SELECT `id_trait`,YEAR(`date_trait`), SUM(`prix_trait`) AS prix_total_trait,COUNT(`id_trait`) AS quantite_trait
FROM traites WHERE 
YEAR(`date_trait`)='$Years_Filtre'
GROUP BY YEAR(`date_trait`)";
                            $data=mysqli_query($bdd,$sql);
                            $numofrows = mysqli_num_rows($data);
                            if($numofrows>=1)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        
                                        $prix_total_trait=$row["prix_total_trait"];
                                        $quantite_trait=$row["quantite_trait"];
                                   }
                            }
                            else
                            {
                                        $prix_total_trait=0;
                                        $quantite_trait=0;  
                            }
                            
                             
                           
          
         
         ?>