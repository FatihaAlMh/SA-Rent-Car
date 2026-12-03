function validateForm()
{
  var nom=document.forms["myForm"]["nom"].value;
  var prenom=document.forms["myForm"]["prenom"].value;
  var sexe=document.forms["myForm"]["sexe"].value;
  var dns=document.forms["myForm"]["dns"].value;
  var tel=document.forms["myForm"]["tel"].value;
  var email=document.forms["myForm"]["email"].value;
  var adresse=document.forms["myForm"]["adresse"].value;
  var numpermis=document.forms["myForm"]["numpermis"].value;
  var permisdelev=document.forms["myForm"]["permisdelev"].value;
  var adresseetr=document.forms["myForm"]["adresseetr"].value;
  var nationalite=document.forms["myForm"]["nationalite"].value;
  var cin=document.forms["myForm"]["cin"].value;
  var cinvld=document.forms["myForm"]["cinvld"].value;
  var pays=document.forms["myForm"]["pays"].value;
  var passport=document.forms["myForm"]["passport"].value;
  var passportvld=document.forms["myForm"]["passportvld"].value;
  var type=document.forms["myForm"]["type"].value;
  var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
  
   
						
  if (nationalite=== "Marocaine")
  {
     if (nom=== ""|| prenom=== ""|| sexe=== ""|| dns=== "" || tel=== ""|| adresse=== ""|| numpermis=== "" || permisdelev=== ""|| cin=== ""|| cinvld=== ""|| pays=== ""|| type=== "")
      {
          notes.show("Remplire Les Champs *", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
    	
  }
  else if (nationalite=== "Etrangère")
  {
    if (nom=== ""|| prenom=== ""|| sexe=== ""|| dns=== "" || tel=== ""|| adresse=== "" || adresseetr=== ""|| numpermis=== "" || permisdelev=== ""|| passport=== ""|| passportvld=== ""|| pays=== ""|| type=== "")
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