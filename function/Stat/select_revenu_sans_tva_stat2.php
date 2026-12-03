<?php
$Janvier5=0;
$Février5=0;
$Mars5=0;
$Avril5=0;
$Mai5=0;
$Juin5=0;
$Juillet5=0;
$Août5=0;
$Septembre5=0;
$Octobre5=0;
$Novembre5=0;
$Décembre5=0;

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

if(isset($_GET["idclient"])) 
{
    $idclientfilter= $_GET["idclient"];
if(isset($_POST['filtrer'])) 

{
     $Years_Filtre=$_POST['years_stat'];
         $id_vehicule=$_POST['id_vehicule'];
    
     $sql5 ="SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
 SUM((DATEDIFF(date_reception,date_livraison)*prix_jour)+frais_assurance) AS revenu_sans_tva
 
 
 FROM contrat WHERE dateinsert=$Years_Filtre AND id_vehicule LIKE '$id_vehicule' AND id_client='$idclientfilter' AND  num_facture is null GROUP BY MONTH(dateinsert)";      
      
    
                            $data5=mysqli_query($bdd,$sql5);
                          
                            while($row5=mysqli_fetch_array($data5,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois5 = explode(',', $row5['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois5))
                                             {
                                                $Janvier5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois5))
                                             {
                                                $Février5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois5))
                                             {
                                                $Mars5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois5))
                                             {
                                                $Avril5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois5))
                                             {
                                                $Mai5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois5))
                                             {
                                                $Juin5=$row5['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois5))
                                             {
                                                $Juillet5=$row5['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois5))
                                             {
                                                $Août5=$row5['revenu_sans_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois5))
                                             {
                                                $Septembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois5))
                                             {
                                                $Octobre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois5))
                                             {
                                                $Novembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois5))
                                             {
                                                $Décembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                   }
    
}

else
{
 
     
 $sql5 ="SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
 SUM((DATEDIFF(date_reception,date_livraison)*prix_jour)+frais_assurance) AS revenu_sans_tva
 
 
 FROM contrat WHERE id_vehicule LIKE '$id_vehicule' AND dateinsert=$Years_Filtre AND id_client='$idclientfilter' AND num_facture is null GROUP BY MONTH(dateinsert)";      
      
    
                            $data5=mysqli_query($bdd,$sql5);
                          
                            while($row5=mysqli_fetch_array($data5,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois5 = explode(',', $row5['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois5))
                                             {
                                                $Janvier5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois5))
                                             {
                                                $Février5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois5))
                                             {
                                                $Mars5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois5))
                                             {
                                                $Avril5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois5))
                                             {
                                                $Mai5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois5))
                                             {
                                                $Juin5=$row5['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois5))
                                             {
                                                $Juillet5=$row5['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois5))
                                             {
                                                $Août5=$row5['revenu_sans_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois5))
                                             {
                                                $Septembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois5))
                                             {
                                                $Octobre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois5))
                                             {
                                                $Novembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois5))
                                             {
                                                $Décembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                   }
                                   
                                    
                         




} 

}


// sans filter client
else
{
  if(isset($_POST['filtrer'])) 

{
     $Years_Filtre=$_POST['years_stat'];
         $id_vehicule=$_POST['id_vehicule'];
    
     $sql5 ="SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
 SUM((DATEDIFF(date_reception,date_livraison)*prix_jour)+frais_assurance) AS revenu_sans_tva
 
 
 FROM contrat WHERE dateinsert=$Years_Filtre AND id_vehicule LIKE '$id_vehicule' AND  num_facture is null GROUP BY MONTH(dateinsert)";      
      
    
                            $data5=mysqli_query($bdd,$sql5);
                          
                            while($row5=mysqli_fetch_array($data5,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois5 = explode(',', $row5['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois5))
                                             {
                                                $Janvier5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois5))
                                             {
                                                $Février5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois5))
                                             {
                                                $Mars5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois5))
                                             {
                                                $Avril5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois5))
                                             {
                                                $Mai5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois5))
                                             {
                                                $Juin5=$row5['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois5))
                                             {
                                                $Juillet5=$row5['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois5))
                                             {
                                                $Août5=$row5['revenu_sans_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois5))
                                             {
                                                $Septembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois5))
                                             {
                                                $Octobre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois5))
                                             {
                                                $Novembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois5))
                                             {
                                                $Décembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                   }
    
}

else
{
 
     
 $sql5 ="SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
 SUM((DATEDIFF(date_reception,date_livraison)*prix_jour)+frais_assurance) AS revenu_sans_tva
 
 
 FROM contrat WHERE id_vehicule LIKE '$id_vehicule' AND dateinsert=$Years_Filtre AND num_facture is null GROUP BY MONTH(dateinsert)";      
      
    
                            $data5=mysqli_query($bdd,$sql5);
                          
                            while($row5=mysqli_fetch_array($data5,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois5 = explode(',', $row5['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois5))
                                             {
                                                $Janvier5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois5))
                                             {
                                                $Février5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois5))
                                             {
                                                $Mars5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois5))
                                             {
                                                $Avril5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois5))
                                             {
                                                $Mai5=$row5['revenu_sans_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois5))
                                             {
                                                $Juin5=$row5['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois5))
                                             {
                                                $Juillet5=$row5['revenu_sans_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois5))
                                             {
                                                $Août5=$row5['revenu_sans_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois5))
                                             {
                                                $Septembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois5))
                                             {
                                                $Octobre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois5))
                                             {
                                                $Novembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois5))
                                             {
                                                $Décembre5=$row5['revenu_sans_tva'];
                                                
                                              }
                                   }
                                   
                                    
                         




}    
}


?>