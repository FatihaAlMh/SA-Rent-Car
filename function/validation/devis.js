function validateForm()
{
  var id_vehicule=document.forms["myForm"]["id_vehicule"].value;
  var id_client=document.forms["myForm"]["id_client"].value;
  var lieu_livraison=document.forms["myForm"]["lieu_livraison"].value;
  var date_livraison=document.forms["myForm"]["date_livraison"].value;
  var lieu_reception=document.forms["myForm"]["lieu_reception"].value;
  var date_reception=document.forms["myForm"]["date_reception"].value;
  var prix_jour=document.forms["myForm"]["prix_jour"].value;
  var duree_validite=document.forms["myForm"]["duree_validite"].value;
  var mode_reglm=document.forms["myForm"]["mode_reglm"].value;
  var condiction_reglm=document.forms["myForm"]["condiction_reglm"].value;
  var id_agence=document.forms["myForm"]["id_agence"].value;
 
  
  var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
  
   
						

     if (id_vehicule=== ""||id_client=== ""||id_agence=== ""||lieu_livraison=== ""||date_livraison=== ""||lieu_reception=== "" ||date_reception=== ""||prix_jour=== ""||duree_validite=== ""||mode_reglm=== ""||condiction_reglm=== "")
      {
          notes.show("Remplire Les Champs *", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
    	
  
  
 
  
  
}