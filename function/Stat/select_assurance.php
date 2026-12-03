<?php
 
       
                            $sql = "SELECT `id`,YEAR(`date_debut`), SUM(`prix_assurance`) AS prix_total_assurance,COUNT(id) AS quantite_assurance
FROM assurance WHERE 
YEAR(`date_debut`)='$Years_Filtre'
GROUP BY YEAR(`date_debut`) ";
                            $data=mysqli_query($bdd,$sql);
                            $numofrows = mysqli_num_rows($data);
                            if($numofrows>=1)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        
                                        $quantite_assurance=$row["quantite_assurance"];
                                        $prix_total_assurance=$row["prix_total_assurance"];
                                   }
                            }
                            else
                            {
                                        $quantite_assurance=0;
                                        $prix_total_assurance=0; 
                            }
                            
                             
                           
          
         
         ?>