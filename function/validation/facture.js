function validateForm()
{
  var date_facture=document.forms["myForm"]["date_facture"].value;
  var prix_jours=document.forms["myForm"]["prix_jours"].value;
  var frais_retard=document.forms["myForm"]["frais_retard"].value;
  var frais_supl=document.forms["myForm"]["frais_supl"].value;
  var prix_avence=document.forms["myForm"]["prix_avence"].value;

 
  
  var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
  
   
						

     if (date_facture=== ""||prix_jours=== ""||frais_retard=== ""||frais_supl=== "" ||prix_avence=== "")
      {
          notes.show("Remplire Les Champs *", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
    	
  
  
 
  
  
}