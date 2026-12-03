<?php
         if(isset($_GET["id_devis"]))
                  {
                          
                           
                            $id_devis = $_GET["id_devis"];
                            $sql ="SELECT d.id,d.num_devis,d.lieu_livraison,d.date_livraison,d.lieu_reception,d.date_reception,d.prix_jour,d.duree_validite,
d.mode_reglm,d.condiction_reglm,d.dateinsert,d.id_client,

UPPER(c.nom) AS nom,c.prenom AS prenom,c.type,c.nom_ste_client, c.ice_client,c.patente_client, c.cnss_client, c.if_client, c.rc_client, 
c.adresse_ste, c.ville_client, c.codepostal_client,


UPPER(c.cin) AS cin_client,c.permis AS permis_client,c.passport AS passport_client,c.adresse AS adresse_client,c.adresse_etranger AS adresse_etranger_client,
c.nationalite AS nationalite_client,c.pays AS pays_client,c.tel AS tel_client,
d.id_vehicule,UPPER(v.matricule) AS matricule,v.marque AS marque,
v.modele AS modele,v.Carburant AS Carburant,d.num_contrat,DATEDIFF(d.date_reception,d.date_livraison) AS duree,d.id_agence, g.ville AS ville_agence, g.adresse AS adresse_agence,g.tel AS tel_agence,g.fax AS fax_agence,g.email AS email_agence
FROM devis d, vehicule v, client c,agence g
WHERE d.id_client=c.id AND d.id_vehicule=v.id  AND d.id_agence=g.id AND d.id='$id_devis'";
                            
                            $data=mysqli_query($bdd,$sql);
                            if (mysqli_num_rows($data) > 0)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        
                                        $id=$row["id"];
				    $num_devis=$row["num_devis"];
                                        $lieu_livraison=$row["lieu_livraison"];
                                        $date_livraison=$row["date_livraison"];
                                        $lieu_reception=$row["lieu_reception"];
                                        $date_reception=$row["date_reception"];
				    $prix_jour=$row["prix_jour"];
                                        $duree_validite=$row["duree_validite"];
                                        $mode_reglm=$row["mode_reglm"];
                                        $condiction_reglm=$row["condiction_reglm"];
                                        $dateinsert=$row["dateinsert"];
                                        $id_client=$row["id_client"];
				    $nom=$row["nom"];
                                        $prenom=$row["prenom"];
				    $id_vehicule=$row["id_vehicule"];
                                        $id_agence=$row["id_agence"];
				    $matricule=$row["matricule"];
                                        $marque=$row["marque"];
                                        $modele=$row["modele"];
                                        $Carburant=$row["Carburant"];
                                        $num_contrat=$row["num_contrat"];
				    $duree=$row["duree"];
                                        $id_agence=$row["id_agence"];
                                        $ville_agence=$row["ville_agence"];
                                        $adresse_agence=$row["adresse_agence"];
                                        $tel_agence=$row["tel_agence"];
                                        $fax_agence=$row["fax_agence"];
                                        $email_agence=$row["email_agence"];
                                        
                                        $cin_client=$row["cin_client"];
                                        $permis_client=$row["permis_client"];
                                        $passport_client=$row["passport_client"];
                                        $adresse_client=$row["adresse_client"];
                                        
                                        $adresse_etranger_client=$row["adresse_etranger_client"];
                                        $nationalite_client=$row["nationalite_client"];
                                        $pays_client=$row["pays_client"];
                                        $tel_client=$row["tel_client"];
                                        
                                        $type=$row["type"];
                                        
                                 
                                  $nom_ste_client=$row["nom_ste_client"];
                                   $ice_client=$row["ice_client"];
                                    $patente_client=$row["patente_client"];
                                     $cnss_client=$row["cnss_client"];
                                      $if_client=$row["if_client"];
                                       $rc_client=$row["rc_client"];
                                       
                                        $adresse_ste=$row["adresse_ste"];
                                         $ville_client=$row["ville_client"];
                                     $codepostal_client=$row["codepostal_client"];
                                        
                                     
                                     
         
          
                                     
                                     
                                   }
                                  
                            }
                            else
                            {
                                 echo"<script>window.open('error.php', '_self');</script>  ";   
                            }
                         
                          
                            
                            
                           
                            
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                                        
                                   
                           

                             
                             
          
         
         ?>