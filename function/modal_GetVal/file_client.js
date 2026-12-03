  $('#basicModal').on('show.bs.modal', function(e) {
  var id = $(e.relatedTarget).data('id');
  $("#id").val(id);
 
});