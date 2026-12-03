<?php
$Janvier2=0;
$Février2=0;
$Mars2=0;
$Avril2=0;
$Mai2=0;
$Juin2=0;
$Juillet2=0;
$Août2=0;
$Septembre2=0;
$Octobre2=0;
$Novembre2=0;
$Décembre2=0;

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
     
 $sql2 ="SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
 SUM((DATEDIFF(date_reception,date_livraison)*prix_jour)+frais_assurance) AS revenu_sans_tva
 
 
 FROM contrat WHERE dateinsert=$Years_Now_Filtere AND num_facture is null GROUP BY MONTH(dateinsert)";      
      
    
                            $data2=mysqli_query($bdd,$sql2);
                          
                            while($row2=mysqli_fetch_array($data2,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois2 = explode(',', $row2['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois2))
                                             {
                                                $Janvier2=$row2['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois2))
                                             {
                                                $Février2=$row2['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois2))
                                             {
                                                $Mars2=$row2['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois2))
                                             {
                                                $Avril2=$row2['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois2))
                                             {
                                                $Mai2=$row2['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois2))
                                             {
                                                $Juin2=$row2['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois2))
                                             {
                                                $Juillet2=$row2['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois2))
                                             {
                                                $Août2=$row2['revenu_sans_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois2))
                                             {
                                                $Septembre2=$row2['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois2))
                                             {
                                                $Octobre2=$row2['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois2))
                                             {
                                                $Novembre2=$row2['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois2))
                                             {
                                                $Décembre2=$row2['revenu_sans_tva'];
                                                
                                              }
                                             
                                             
                                     

                                        
                                        
                                   }
                                   
                                    


                                   
                             




                  


?>