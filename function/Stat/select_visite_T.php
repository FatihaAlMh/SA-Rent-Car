<?php

       
                            $sql = "SELECT `id`,YEAR(`date_visite`), SUM(`prix_visite`) AS prix_total_visiteT,COUNT(id) AS quantite_visiteT
FROM `visite technique` WHERE 
YEAR(`date_visite`)=$Years_Filtre
GROUP BY YEAR(`date_visite`)";
                            $data=mysqli_query($bdd,$sql);
                            $numofrows = mysqli_num_rows($data);
                            if($numofrows>=1)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        
                                        $quantite_visiteT=$row["quantite_visiteT"];
                                        $prix_total_visiteT=$row["prix_total_visiteT"];
                                   }
                            }
                            else
                            {
                                        $quantite_visiteT=0;
                                        $prix_total_visiteT=0; 
                            }
                            
                             
                           
          
         
         ?>