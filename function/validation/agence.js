function validateForm() {

          
            var adresse=document.forms["myForm"]["adresse"].value;
            var ville=document.forms["myForm"]["ville"].value;
            var tel=document.forms["myForm"]["tel"].value;
            var email=document.forms["myForm"]["email"].value;
            
            var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
            
  if (adresse=== ""|| ville=== ""|| tel=== ""|| email=== "")
  {
    	notes.show("Remplire Les Champs *", {
		type: "warning",
    title: "Attention",
		icon: "<i class='icon-alert-octagon'></i>"
	});
    return false;
  }
}









