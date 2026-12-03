<?php
         if(isset($_GET["num_contrat"]))
                  {
                            $tid = (int)($_SESSION['tenant_id'] ?? 1);
                            $num_contrat = (string)$_GET["num_contrat"];
                            $num_contrat_esc = mysqli_real_escape_string($bdd, $num_contrat);
                            $sql ="SELECT t.id, t.num_contrat, t.num_devis, t.lieu_livraison, t.date_livraison, t.heure_livraison,
t.lieu_reception, t.date_reception, t.heure_reception, t.prix_jour, t.caution,
t.frais_assurance, t.reservoir, t.km_depart, t.km_retour, t.id_conducteursupl, t.mode_reglm,t.option_car,t.documents_car,
t.condiction_reglm, t.date_echeance, t.prix_avance, t.note_compl, t.id_client, t.id_vehicule, t.id_agence,t.num_facture,t.dateinsert
 ,DATEDIFF(t.date_reception,t.date_livraison) AS duree,
 
c.id, UPPER(c.nom) AS nom_client, c.prenom as prenom_client, UPPER(c.cin) as cin_client,
c.date_validite as date_validite_client, c.permis as permis_client,
c.date_delivree as date_delivree_client, c.passport as passport_client,
c.passport_validite as passport_valid_client, c.adresse as adresse_client,
c.adresse_etranger as adresse_etranger_client, c.sexe as sexe_client,
c.type as type_client, c.date_naissance as dns_client, c.nationalite as nat_client,
c.pays as pays_client, c.email as email_client, c.tel as tel_client,c.ville_client,c.codepostal_client,

g.id, g.adresse as adresse_agence ,g.ville as ville_agence, g.tel as tel_agence,g.fax as fax_agence, g.email as email_agence,

UPPER(v.matricule) AS matricule,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant

FROM contrat t,client c,agence g,vehicule v WHERE t.id_client=c.id AND t.id_agence=g.id AND t.id_vehicule=v.id AND t.num_contrat='$num_contrat_esc' AND t.tenant_id=$tid";


                            
                            $data=mysqli_query($bdd,$sql);
                            if (mysqli_num_rows($data) > 0)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        
                                        
                                        
                                        
				 //------------- contrat
				    $id=$row["id"];
				    $num_contrat=$row["num_contrat"];
				    $num_devis=$row["num_devis"];
				    $lieu_livraison=$row["lieu_livraison"];
                    $date_livraison=$row["date_livraison"];
				    $heure_livraison=$row["heure_livraison"];
				    $lieu_reception=$row["lieu_reception"];
                    $date_reception=$row["date_reception"];
				    $heure_reception=$row["heure_reception"];
				    $prix_jour=$row["prix_jour"];
				    $caution=$row["caution"];
				    $frais_assurance=$row["frais_assurance"];
				    $reservoir=$row["reservoir"];
				    $km_depart=$row["km_depart"];
				    $km_retour=$row["km_retour"];
                                        $id_conducteursupl=$row["id_conducteursupl"];
				    $mode_reglm=$row["mode_reglm"];
                                        $condiction_reglm=$row["condiction_reglm"];
				    $date_echeance=$row["date_echeance"];
				    $prix_avance=$row["prix_avance"];
				    $note_compl=$row["note_compl"];
                                        $id_client=$row["id_client"];
				    $id_vehicule=$row["id_vehicule"];
                                        $id_agence=$row["id_agence"];
				    $duree=$row["duree"];
				    $num_facture=$row["num_facture"];
				    $dateinsert=$row["dateinsert"];
				    $documents_car=$row["documents_car"];
				    $option_car=$row["option_car"];
				    //-------------client
                                       
				    $nom_client=$row["nom_client"];
				    $prenom_client=$row["prenom_client"];
				    $cin_client=$row["cin_client"];
				    $date_validite_client=$row["date_validite_client"];
				    $permis_client=$row["permis_client"];
				    $date_delivree_client=$row["date_delivree_client"];
				    $passport_valid_client=$row["passport_valid_client"];
				    $adresse_client=$row["adresse_client"];
				    $adresse_etranger_client=$row["adresse_etranger_client"];
				    $sexe_client=$row["sexe_client"];
				    $type_client=$row["type_client"];
				    $pays_client=$row["pays_client"];
				    $dns_client=$row["dns_client"];
				    $nat_client=$row["nat_client"];
				    $email_client=$row["email_client"];
				    $tel_client=$row["tel_client"];
                    $passport_client=$row["passport_client"];
                    
                    $ville_client=$row["ville_client"];
                    $codepostal_client=$row["codepostal_client"];
				    
				    //---------- agence
                                       
				    $adresse_agence=$row["adresse_agence"];
				    $ville_agence=$row["ville_agence"];
				    $tel_agence=$row["tel_agence"];
				    $fax_agence=$row["fax_agence"];
				    $email_agence=$row["email_agence"];
				    
				    //---------------car
				    
				    $matricule=$row["matricule"];
				    $marque=$row["marque"];
				    $modele=$row["modele"];
				    $Carburant=$row["Carburant"];
                                        
                                     
                                     
         
          
                                     
                                     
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