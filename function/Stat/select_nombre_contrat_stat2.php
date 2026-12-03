<?php
$Janvier=0;
$Février=0;
$Mars=0;
$Avril=0;
$Mai=0;
$Juin=0;
$Juillet=0;
$Août=0;
$Septembre=0;
$Octobre=0;
$Novembre=0;
$Décembre=0;

$Janvier_m='Janvier';
$Février_m='Février';
$Mars_m='Mars';
$Avril_m='Avril';
$Mai_m='Mai';
$Juin_m='Juin';
$Juillet_m='Juillet';
$Août_m='Août';
$Septembre_m='Septembre';
$Octobre_m='Octobre';
$Novembre_m='Novembre';
$Décembre_m='Décembre';

if(isset($_GET["idclient"])) 
{
    $idclientfilter= $_GET["idclient"];

if(isset($_POST['filtrer'])) 

{
         $Years_Filtre=$_POST['years_stat'];
         $id_vehicule=$_POST['id_vehicule'];
        
  $sql = "SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS mois1 , COUNT(*) AS Nombre_contrat FROM contrat WHERE dateinsert=$Years_Filtre AND id_vehicule LIKE '$id_vehicule'  AND id_client='$idclientfilter' GROUP BY MONTH(dateinsert)";
                            $data=mysqli_query($bdd,$sql);
                           
                             while($row=mysqli_fetch_array($data,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois = explode(',', $row['mois1']);
                                      
                                       if (in_array($Janvier_m, $array_mois))
                                             {
                                                $Janvier=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Février_m, $array_mois))
                                             {
                                                $Février=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Mars_m, $array_mois))
                                             {
                                                $Mars=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Avril_m, $array_mois))
                                             {
                                                $Avril=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Mai_m, $array_mois))
                                             {
                                                $Mai=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Juin_m, $array_mois))
                                             {
                                                $Juin=$row['Nombre_contrat'];
                                                
                                              }
                                      else if (in_array($Juillet_m, $array_mois))
                                             {
                                                $Juillet=$row['Nombre_contrat'];
                                                
                                              }
                                      else if (in_array($Août_m, $array_mois))
                                             {
                                                $Août=$row['Nombre_contrat'];
                                                
                                              }
                                    else if (in_array($Septembre_m, $array_mois))
                                             {
                                                $Septembre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Octobre_m, $array_mois))
                                             {
                                                $Octobre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Novembre_m, $array_mois))
                                             {
                                                $Novembre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Décembre_m, $array_mois))
                                             {
                                                $Décembre=$row['Nombre_contrat'];
                                                
                                              }
                                             
                                             
                                     

                                        
                                        
                                   }
                                   
                                  echo"  <script>
			document.getElementById('Years_fil').value='$Years_Filtre';
                           document.getElementById('id_vehicule').value='$id_vehicule';
		</script>";
}

else
{
          
        
  $sql = "SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS mois1 , COUNT(*) AS Nombre_contrat FROM contrat WHERE dateinsert=$Years_Filtre  AND id_client='$idclientfilter'  GROUP BY MONTH(dateinsert)";
                            $data=mysqli_query($bdd,$sql);
                            
                             while($row=mysqli_fetch_array($data,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois = explode(',', $row['mois1']);
                                      
                                       if (in_array($Janvier_m, $array_mois))
                                             {
                                                $Janvier=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Février_m, $array_mois))
                                             {
                                                $Février=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Mars_m, $array_mois))
                                             {
                                                $Mars=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Avril_m, $array_mois))
                                             {
                                                $Avril=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Mai_m, $array_mois))
                                             {
                                                $Mai=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Juin_m, $array_mois))
                                             {
                                                $Juin=$row['Nombre_contrat'];
                                                
                                              }
                                      else if (in_array($Juillet_m, $array_mois))
                                             {
                                                $Juillet=$row['Nombre_contrat'];
                                                
                                              }
                                      else if (in_array($Août_m, $array_mois))
                                             {
                                                $Août=$row['Nombre_contrat'];
                                                
                                              }
                                    else if (in_array($Septembre_m, $array_mois))
                                             {
                                                $Septembre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Octobre_m, $array_mois))
                                             {
                                                $Octobre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Novembre_m, $array_mois))
                                             {
                                                $Novembre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Décembre_m, $array_mois))
                                             {
                                                $Décembre=$row['Nombre_contrat'];
                                                
                                              }
                                             
                                             
                                     

                                        
                                        
                                   }
}
}




//-------------else sans filter client
else
{
    
if(isset($_POST['filtrer'])) 

{
         $Years_Filtre=$_POST['years_stat'];
         $id_vehicule=$_POST['id_vehicule'];
        
  $sql = "SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS mois1 , COUNT(*) AS Nombre_contrat FROM contrat WHERE dateinsert=$Years_Filtre AND id_vehicule LIKE '$id_vehicule' GROUP BY MONTH(dateinsert)";
                            $data=mysqli_query($bdd,$sql);
                           
                             while($row=mysqli_fetch_array($data,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois = explode(',', $row['mois1']);
                                      
                                       if (in_array($Janvier_m, $array_mois))
                                             {
                                                $Janvier=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Février_m, $array_mois))
                                             {
                                                $Février=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Mars_m, $array_mois))
                                             {
                                                $Mars=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Avril_m, $array_mois))
                                             {
                                                $Avril=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Mai_m, $array_mois))
                                             {
                                                $Mai=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Juin_m, $array_mois))
                                             {
                                                $Juin=$row['Nombre_contrat'];
                                                
                                              }
                                      else if (in_array($Juillet_m, $array_mois))
                                             {
                                                $Juillet=$row['Nombre_contrat'];
                                                
                                              }
                                      else if (in_array($Août_m, $array_mois))
                                             {
                                                $Août=$row['Nombre_contrat'];
                                                
                                              }
                                    else if (in_array($Septembre_m, $array_mois))
                                             {
                                                $Septembre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Octobre_m, $array_mois))
                                             {
                                                $Octobre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Novembre_m, $array_mois))
                                             {
                                                $Novembre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Décembre_m, $array_mois))
                                             {
                                                $Décembre=$row['Nombre_contrat'];
                                                
                                              }
                                             
                                             
                                     

                                        
                                        
                                   }
                                   
                                  echo"  <script>
			document.getElementById('Years_fil').value='$Years_Filtre';
                           document.getElementById('id_vehicule').value='$id_vehicule';
		</script>";
}

else
{
          
        
  $sql = "SELECT MONTHNAME(dateinsert), CASE MONTH(dateinsert) WHEN 1 Then 'Janvier' WHEN
  2 then 'Février' WHEN 3 then 'Mars' WHEN 4 Then 'Avril' WHEN 5 Then 'Mai' WHEN 6 Then 'Juin'
  WHEN 7 then 'Juillet' WHEN 8 then 'Août' WHEN 9 then 'Septembre' WHEN 10 then 'Octobre'
  WHEN 11 then 'Novembre' WHEN 12 then 'Décembre' END AS mois1 , COUNT(*) AS Nombre_contrat FROM contrat WHERE dateinsert=$Years_Filtre  GROUP BY MONTH(dateinsert)";
                            $data=mysqli_query($bdd,$sql);
                            
                             while($row=mysqli_fetch_array($data,MYSQL_ASSOC))
                                   {
                                        
                                       $array_mois = explode(',', $row['mois1']);
                                      
                                       if (in_array($Janvier_m, $array_mois))
                                             {
                                                $Janvier=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Février_m, $array_mois))
                                             {
                                                $Février=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Mars_m, $array_mois))
                                             {
                                                $Mars=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Avril_m, $array_mois))
                                             {
                                                $Avril=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Mai_m, $array_mois))
                                             {
                                                $Mai=$row['Nombre_contrat'];
                                                
                                              }
                                       else if (in_array($Juin_m, $array_mois))
                                             {
                                                $Juin=$row['Nombre_contrat'];
                                                
                                              }
                                      else if (in_array($Juillet_m, $array_mois))
                                             {
                                                $Juillet=$row['Nombre_contrat'];
                                                
                                              }
                                      else if (in_array($Août_m, $array_mois))
                                             {
                                                $Août=$row['Nombre_contrat'];
                                                
                                              }
                                    else if (in_array($Septembre_m, $array_mois))
                                             {
                                                $Septembre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Octobre_m, $array_mois))
                                             {
                                                $Octobre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Novembre_m, $array_mois))
                                             {
                                                $Novembre=$row['Nombre_contrat'];
                                                
                                              }
                                     else if (in_array($Décembre_m, $array_mois))
                                             {
                                                $Décembre=$row['Nombre_contrat'];
                                                
                                              }
                                             
                                             
                                     

                                        
                                        
                                   }
}
}


                                   
                             


 

                  


?>