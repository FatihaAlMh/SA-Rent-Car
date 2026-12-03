  $('#basicModal').on('show.bs.modal', function(e) {
  var numcontrat = $(e.relatedTarget).data('numcontrat');
  var datereception = $(e.relatedTarget).data('datereception');
  var prixttc = $(e.relatedTarget).data('prixttc');
  var prixrest = $(e.relatedTarget).data('prixrest');
  var numcontrat2 = $(e.relatedTarget).data('numcontrat2');
  var reglement = $(e.relatedTarget).data('reglement');
  var prixavance = $(e.relatedTarget).data('prixavance');
  
  
  $("#numcontrat").val(numcontrat);
  $("#avance").val(reglement);
  $("#prixavance").val(prixavance);
  $("#datereception").val(datereception);
  $("#prixttc").html(prixttc);
  $("#prixrest").html(prixrest);
  $("#numcontrat2").html(numcontrat2);
  
});