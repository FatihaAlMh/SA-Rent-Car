<?php
setlocale(LC_ALL, 'fr_FR.utf8');
         if(isset($_GET["idclient"]))
                  {
                          
                           
                            $idclient = (int)$_GET["idclient"];
                            require_once __DIR__ . '/../commercial_helper.php';
                            if (isset($conn) && $conn instanceof PDO) {
                                $__tidChk = (int)($_SESSION['tenant_id'] ?? 1);
                                $__aidChk = (int)($_SESSION['id_Gbutkm'] ?? 0);
                                if (!gp_can_access_client_record($conn, $idclient, $__tidChk, $__aidChk)) {
                                    echo "<script>alert('Accès refusé : ce client appartient au portefeuille d\\'un autre commercial.'); window.location.href='list_client.php';</script>";
                                    exit;
                                }
                            }
                            $sql = "SELECT `id`, UPPER(`nom`) as nom, `prenom`,UPPER(`cin`) as cin, `date_validite`, `permis`,
                            `date_delivree`, `passport`, `passport_validite`, `adresse`, `adresse_etranger`, `sexe`, `type`, 
                            `date_naissance`, `nationalite`, `pays`, `email`, `tel`,UPPER(`nom_ste_client`) as nom_ste_client, `ice_client`, 
                            `patente_client`, `cnss_client`, 
                            `if_client`, `rc_client`, `adresse_ste`, `ville_client`, `codepostal_client` FROM `client` where id='$idclient' AND tenant_id='".(int)($_SESSION['tenant_id']??1)."'";
                            $data=mysqli_query($bdd,$sql);
                            if (mysqli_num_rows($data) > 0)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                     $id_client=$row["id"]; 
                                     $nom=$row["nom"];
                                     $prenom=$row["prenom"];
                                     $sexe=$row["sexe"];
                                     $dns=$row["date_naissance"];
                                     $tel=$row["tel"];
                                     $email=$row["email"];
                                     $adresse=$row["adresse"];
                                     $adresseetr=$row["adresse_etranger"];
                                     $numpermis=$row["permis"];
                                     $permisdelev=$row["date_delivree"];
                                     $nationalite=$row["nationalite"];
                                     $cin=$row["cin"];
                                     $pays=$row["pays"];
                                     $passport=$row["passport"];
                                     $type=$row["type"];
                                     $cinvld=$row["date_validite"];
                                     $passportvld=$row["passport_validite"];
                                     $cinvld2=$row["date_validite"];
                                     $passportvld2=$row["passport_validite"];
                                     $cinvld3=$cinvld2;
                                     $passportvld3=$passportvld2;
                                     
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
                                 echo"<script>window.open('error2.php', '_self');</script>  ";   
                            }
                         
                          
                            
                            
                           
                            
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                                        
                                   
                           

                             
                             
          
         
         ?>