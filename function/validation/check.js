function validateForm()
{
  var date_livraison=document.forms["myForm"]["date_livraison"].value;
  var date_reception=document.forms["myForm"]["date_reception"].value;
  
  var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
  
   
						

     if (date_livraison=== "" || date_reception=== "")
      {
          notes.show("Remplire Les Champs *", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
	
	
	 if (date_reception<=date_livraison)
      {
          notes.show("Date de départ Supérieur à Date de retour", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
    	
  
  
 
  
  
}