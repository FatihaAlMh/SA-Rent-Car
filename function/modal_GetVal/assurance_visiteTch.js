  //Assurance
  $('#basicModal').on('show.bs.modal', function(e) {
  var id = $(e.relatedTarget).data('id');
  var assurance = $(e.relatedTarget).data('assurancefin');
  $("#id_assu").val(id);
  $("#date_fin").val(assurance);

});
  
  
    //Visite Tch
  $('#basicModal_2').on('show.bs.modal', function(e) {
  var id_visite = $(e.relatedTarget).data('id');
  var visiteT = $(e.relatedTarget).data('visit_tech');
  $("#id_visite").val(id_visite);
  $("#date_prochaine").val(visiteT);

});


    //trait
  $('#basicModal_3').on('show.bs.modal', function(e) {
  var id_trait = $(e.relatedTarget).data('id');
  $("#id_trait").val(id_trait);

});


 //trait
  $('#basicModal_4').on('show.bs.modal', function(e) {
  var idtrait = $(e.relatedTarget).data('idtrait');
  var prixtrait = $(e.relatedTarget).data('prixtrait');
  var datetrait = $(e.relatedTarget).data('datetrait');
  var idcar = $(e.relatedTarget).data('idcar');
  $("#id_trait").val(idtrait);
  $("#date_trait").val(datetrait);
  $("#prix_trait_an").val(prixtrait);
  $("#prix_trait").val(prixtrait);
   $("#idcar").val(idcar);

});