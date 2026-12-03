function validateForm() {
  
  

            var matricule= document.forms["myForm"]["matricule"].value;
            var marque=document.forms["myForm"]["marque"].value;
            var modele=document.forms["myForm"]["modele"].value;
            var Carburant=document.forms["myForm"]["Carburant"].value;
            var num_chas=document.forms["myForm"]["num_chas"].value;
            var date_achat=document.forms["myForm"]["date_achat"].value;
            var km_compteur=document.forms["myForm"]["km_compteur"].value;
            var nbr_porte_vehicule=document.forms["myForm"]["nbr_porte_vehicule"].value;
            var prix_achat=document.forms["myForm"]["prix_achat"].value;
            var couleur=document.forms["myForm"]["couleur"].value;
            var prix_jour=document.forms["myForm"]["prix_jour"].value;
            var id_agence=document.forms["myForm"]["id_agence"].value;
            var id_categorie=document.forms["myForm"]["id_categorie"].value;
            var image =document.forms["myForm"]["image"].value;
            var assurance=document.forms["myForm"]["assurance"].value;
            var visit_tech=document.forms["myForm"]["visit_tech"].value;
            var chaine_distr=document.forms["myForm"]["chaine_distr"].value;
            var vidange =document.forms["myForm"]["vidange"].value;
          
            
            var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
    
    if(document.getElementById('customSwitch1').checked===true)
    {
      if (matricule === "" || marque=== ""|| modele=== ""|| Carburant=== ""|| num_chas=== ""|| date_achat=== ""|| assurance=== ""|| visit_tech=== ""|| chaine_distr=== ""|| vidange=== ""|| km_compteur=== ""|| nbr_porte_vehicule=== ""|| prix_achat=== ""|| couleur=== ""|| prix_jour=== ""|| id_agence=== ""|| id_categorie=== "" || image=== "")
        {
    	notes.show("Remplire Les Champs Avec image*", {
		type: "warning",
    title: "Attention",
		icon: "<i class='icon-alert-octagon'></i>"
        });
    return false;
        }
            
    }
    
    else if(document.getElementById('customSwitch1').checked===false)
    {
      if (matricule === "" || marque=== ""|| modele=== ""|| Carburant=== ""|| num_chas=== ""|| date_achat=== ""|| assurance=== ""|| visit_tech=== ""|| chaine_distr=== ""|| vidange=== ""|| km_compteur=== ""|| nbr_porte_vehicule=== ""|| prix_achat=== ""|| couleur=== ""|| prix_jour=== ""|| id_agence=== ""|| id_categorie=== "")
        {
    	notes.show("Remplire Les Champs *", {
		type: "warning",
    title: "Attention",
		icon: "<i class='icon-alert-octagon'></i>"
        });
    return false;
        }
            
    }
    
    
  
}









