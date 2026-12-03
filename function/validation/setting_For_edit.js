function validateForm() {
  
  

            var nom_ste= document.forms["myForm"]["nom_ste"].value;
            var adresse=document.forms["myForm"]["adresse"].value;
            var ville=document.forms["myForm"]["ville"].value;
            var tel=document.forms["myForm"]["tel"].value;
            var email=document.forms["myForm"]["email"].value;
            var capital=document.forms["myForm"]["capital"].value;
            var rc=document.forms["myForm"]["rc"].value;
            var idf=document.forms["myForm"]["idf"].value;
            var cnss=document.forms["myForm"]["cnss"].value;
            var ice=document.forms["myForm"]["ice"].value;
            var patente=document.forms["myForm"]["patente"].value;
            var tva=document.forms["myForm"]["tva"].value;
            var devis=document.forms["myForm"]["devis"].value;
            var alert_vidange =document.forms["myForm"]["alert_vidange"].value;
            var alert_chained =document.forms["myForm"]["alert_chained"].value;
            var pays =document.forms["myForm"]["pays"].value;
            var alert_assur_visite =document.forms["myForm"]["alert_assur_visite"].value;
            var image =document.forms["myForm"]["image"].value;
            var nom_bank =document.forms["myForm"]["nom_bank"].value;
            var RIB =document.forms["myForm"]["RIB"].value;
            
            var nom_repre =document.forms["myForm"]["nom_repre"].value;
            var prenom_repre =document.forms["myForm"]["prenom_repre"].value;
            var cin_repre =document.forms["myForm"]["cin_repre"].value;
            var codepostal =document.forms["myForm"]["codepostal"].value;
          
            
            var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
    
    if(document.getElementById('customSwitch1').checked===true)
    {
      if (nom_ste === "" ||nom_repre === "" ||prenom_repre === "" ||cin_repre === "" || adresse=== ""|| nom_bank === "" || RIB=== ""|| ville=== ""||codepostal === "" || tel=== ""|| email=== ""|| capital=== ""|| rc=== ""|| idf=== ""|| cnss=== ""|| ice=== ""|| patente=== ""|| tva=== ""|| alert_vidange=== ""|| alert_chained=== ""|| pays=== ""|| alert_assur_visite=== "" || image=== "")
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
      if (nom_ste === "" ||nom_repre === "" ||prenom_repre === "" ||cin_repre === "" || adresse=== ""|| nom_bank === "" || RIB=== ""|| ville=== ""||codepostal === "" || tel=== ""|| email=== ""|| capital=== ""|| rc=== ""|| idf=== ""|| cnss=== ""|| ice=== ""|| patente=== ""|| tva=== ""|| alert_vidange=== ""|| alert_chained=== ""|| pays=== ""|| alert_assur_visite=== "")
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








