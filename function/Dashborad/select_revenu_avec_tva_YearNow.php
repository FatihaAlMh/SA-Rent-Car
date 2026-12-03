<?php
$Janvier3=0;
$Février3=0;
$Mars3=0;
$Avril3=0;
$Mai3=0;
$Juin3=0;
$Juillet3=0;
$Août3=0;
$Septembre3=0;
$Octobre3=0;
$Novembre3=0;
$Décembre3=0;

$Janvier_m2='Janvier';
$Février_m2='Février';
$Mars_m2='Mars';
$Avril_m2='Avril';
$Mai_m2='Mai';
$Juin_m2='Juin';
$Juillet_m2='Juillet';
$Août_m2='Août';
$Septembre_m2='Septembre';
$Octobre_m2='Octobre';
$Novembre_m2='Novembre';
$Décembre_m2='Décembre';

$Years_Now_Filtere=date('Y');

     
 $sql3 ="SELECT MONTHNAME(t.dateinsert), CASE MONTH(t.dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
SUM(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)+

(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)*'$tva')/100) AS revenu_avec_tva

FROM facture f,contrat t WHERE t.num_facture=f.num_facture AND t.dateinsert=$Years_Now_Filtere GROUP BY MONTH(t.dateinsert)
";
      
      
    
                           
                            $data3=mysqli_query($bdd,$sql3);
                          
                            while($row3=mysqli_fetch_array($data3,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois3 = explode(',', $row3['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois3))
                                             {
                                                $Janvier3=$row3['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois3))
                                             {
                                                $Février3=$row3['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois3))
                                             {
                                                $Mars3=$row3['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois3))
                                             {
                                                $Avril3=$row3['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois3))
                                             {
                                                $Mai3=$row3['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois3))
                                             {
                                                $Juin3=$row3['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois3))
                                             {
                                                $Juillet3=$row3['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois3))
                                             {
                                                $Août3=$row3['revenu_avec_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois3))
                                             {
                                                $Septembre3=$row3['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois3))
                                             {
                                                $Octobre3=$row3['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois3))
                                             {
                                                $Novembre3=$row3['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois3))
                                             {
                                                $Décembre3=$row3['revenu_avec_tva'];
                                                
                                              }
                                             
                                             
                                     

                                        
                                        
                                   }
                                   
                                    


                                   
                             




                  


?>