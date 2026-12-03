<?php

     if(isset($_GET["idclient"]))
                  {
                          
                           
                            $idclient = $_GET["idclient"];
       
$sql1 = "SELECT SUM(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)+

(((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance+f.frais_retard+f.frais_supl)*'$tva')/100) AS revenu_avec_tva

FROM facture f,contrat t WHERE t.num_facture=f.num_facture AND t.id_client='$idclient'";

$sql2 = "SELECT SUM((DATEDIFF(t.date_reception,t.date_livraison)*t.prix_jour)+t.frais_assurance) AS revenu_sans_tva

FROM contrat t WHERE t.num_facture IS NULL AND  t.id_client='$idclient'";



                            $data1=mysqli_query($bdd,$sql1);
                            $row1=mysqli_fetch_array($data1);
                            
                            $data2=mysqli_query($bdd,$sql2);
                            $row2=mysqli_fetch_array($data2);
                            
                            $revenu_avec_tva=$row1["revenu_avec_tva"];
                            $revenu_sans_tva=$row2["revenu_sans_tva"];
                            
                            $Total_TTC_revenu=$revenu_avec_tva+$revenu_sans_tva;
                            
                  }
                  
                   else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                            
                               
                            
                            
                             
                           
          
         
         ?>