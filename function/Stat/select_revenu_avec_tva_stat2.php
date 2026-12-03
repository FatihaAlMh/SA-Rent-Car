<?php
$Janvier4=0;
$Février4=0;
$Mars4=0;
$Avril4=0;
$Mai4=0;
$Juin4=0;
$Juillet4=0;
$Août4=0;
$Septembre4=0;
$Octobre4=0;
$Novembre4=0;
$Décembre4=0;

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
    
    $sql4 ="SELECT MONTHNAME(t.dateinsert), CASE MONTH(t.dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
SUM(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)+

(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)*'$tva')/100) AS revenu_avec_tva

FROM facture f,contrat t WHERE  t.num_facture=f.num_facture AND t.id_vehicule LIKE '$id_vehicule' AND t.dateinsert=$Years_Filtre AND t.id_client='$idclientfilter' GROUP BY MONTH(t.dateinsert)
";
      
      
    echo $Years_Filtre;
    echo $id_vehicule;
                           
                            $data4=mysqli_query($bdd,$sql4);
                          
                            while($row4=mysqli_fetch_array($data4,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois4 = explode(',', $row4['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois4))
                                             {
                                                $Janvier4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois4))
                                             {
                                                $Février4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois4))
                                             {
                                                $Mars4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois4))
                                             {
                                                $Avril4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois4))
                                             {
                                                $Mai4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois4))
                                             {
                                                $Juin4=$row4['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois4))
                                             {
                                                $Juillet4=$row4['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois4))
                                             {
                                                $Août4=$row4['revenu_avec_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois4))
                                             {
                                                $Septembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois4))
                                             {
                                                $Octobre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois4))
                                             {
                                                $Novembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois4))
                                             {
                                                $Décembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                             
                                             
                                     

                                        
                                        
                                   }
                                        echo"  <script>
			document.getElementById('Years_fil').value='$Years_Filtre';
                           document.getElementById('id_vehicule').value='$id_vehicule';
		</script>";
 
    
}



else
{
     
 $sql4 ="SELECT MONTHNAME(t.dateinsert), CASE MONTH(t.dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
SUM(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)+

(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)*'$tva')/100) AS revenu_avec_tva

FROM facture f,contrat t WHERE t.id_vehicule LIKE '$id_vehicule' AND t.num_facture=f.num_facture AND t.dateinsert=$Years_Filtre AND t.id_client='$idclientfilter' GROUP BY MONTH(t.dateinsert)
";
      
      
    
                           
                            $data4=mysqli_query($bdd,$sql4);
                          
                            while($row4=mysqli_fetch_array($data4,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois4 = explode(',', $row4['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois4))
                                             {
                                                $Janvier4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois4))
                                             {
                                                $Février4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois4))
                                             {
                                                $Mars4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois4))
                                             {
                                                $Avril4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois4))
                                             {
                                                $Mai4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois4))
                                             {
                                                $Juin4=$row4['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois4))
                                             {
                                                $Juillet4=$row4['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois4))
                                             {
                                                $Août4=$row4['revenu_avec_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois4))
                                             {
                                                $Septembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois4))
                                             {
                                                $Octobre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois4))
                                             {
                                                $Novembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois4))
                                             {
                                                $Décembre4=$row4['revenu_avec_tva'];
                                                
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
    
    $sql4 ="SELECT MONTHNAME(t.dateinsert), CASE MONTH(t.dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
SUM(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)+

(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)*'$tva')/100) AS revenu_avec_tva

FROM facture f,contrat t WHERE  t.num_facture=f.num_facture AND t.id_vehicule LIKE '$id_vehicule' AND t.dateinsert=$Years_Filtre GROUP BY MONTH(t.dateinsert)
";
      
      
    echo $Years_Filtre;
    echo $id_vehicule;
                           
                            $data4=mysqli_query($bdd,$sql4);
                          
                            while($row4=mysqli_fetch_array($data4,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois4 = explode(',', $row4['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois4))
                                             {
                                                $Janvier4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois4))
                                             {
                                                $Février4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois4))
                                             {
                                                $Mars4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois4))
                                             {
                                                $Avril4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois4))
                                             {
                                                $Mai4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois4))
                                             {
                                                $Juin4=$row4['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois4))
                                             {
                                                $Juillet4=$row4['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois4))
                                             {
                                                $Août4=$row4['revenu_avec_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois4))
                                             {
                                                $Septembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois4))
                                             {
                                                $Octobre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois4))
                                             {
                                                $Novembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois4))
                                             {
                                                $Décembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                             
                                             
                                     

                                        
                                        
                                   }
                                        echo"  <script>
			document.getElementById('Years_fil').value='$Years_Filtre';
                           document.getElementById('id_vehicule').value='$id_vehicule';
		</script>";
 
    
}



else
{
     
 $sql4 ="SELECT MONTHNAME(t.dateinsert), CASE MONTH(t.dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS MOIS ,
 
SUM(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)+

(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)*'$tva')/100) AS revenu_avec_tva

FROM facture f,contrat t WHERE t.id_vehicule LIKE '$id_vehicule' AND t.num_facture=f.num_facture AND t.dateinsert=$Years_Filtre GROUP BY MONTH(t.dateinsert)
";
      
      
    
                           
                            $data4=mysqli_query($bdd,$sql4);
                          
                            while($row4=mysqli_fetch_array($data4,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois4 = explode(',', $row4['MOIS']);
                                      
                                       if (in_array($Janvier_m2, $array_mois4))
                                             {
                                                $Janvier4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Février_m2, $array_mois4))
                                             {
                                                $Février4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mars_m2, $array_mois4))
                                             {
                                                $Mars4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Avril_m2, $array_mois4))
                                             {
                                                $Avril4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Mai_m2, $array_mois4))
                                             {
                                                $Mai4=$row4['revenu_avec_tva'];
                                                
                                              }
                                       else if (in_array($Juin_m2, $array_mois4))
                                             {
                                                $Juin4=$row4['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Juillet_m2, $array_mois4))
                                             {
                                                $Juillet4=$row4['revenu_avec_tva'];
                                                
                                              }
                                      else if (in_array($Août_m2, $array_mois4))
                                             {
                                                $Août4=$row4['revenu_avec_tva'];
                                                
                                              }
                                    else if (in_array($Septembre_m2, $array_mois4))
                                             {
                                                $Septembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Octobre_m2, $array_mois4))
                                             {
                                                $Octobre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Novembre_m2, $array_mois4))
                                             {
                                                $Novembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                     else if (in_array($Décembre_m2, $array_mois4))
                                             {
                                                $Décembre4=$row4['revenu_avec_tva'];
                                                
                                              }
                                          
                                   }
                                   
                                    


                                   
                             

}
}

                  


?>