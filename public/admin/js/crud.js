$(document).ready(function(){
	// Activate tooltip
	$('[data-toggle="tooltip"]').tooltip();
	
	// Select/Deselect checkboxes
	var checkbox = $('table tbody input[type="checkbox"]');
	$("#selectAll").click(function(){
		if(this.checked){
			checkbox.each(function(){
				this.checked = true;                        
			});
		} else{
			checkbox.each(function(){
				this.checked = false;                        
			});
		} 
	});
	checkbox.click(function(){
		if(!this.checked){
			$("#selectAll").prop("checked", false);
		}
	});

    $('.export').on('click', function() {
        // Get data from the clicked link
        var clientId = $(this).data('id');
        var clientName = $(this).data('name');
        var clientEmail = $(this).data('email');
        var clientPhone = $(this).data('phone');
        var clientService = $(this).data('service');
        var clientSubject = $(this).data('subject');
        var clientMessage = $(this).data('message');

        // Populate the modal fields with the data
        $('#modalClientId').val(clientId);
        $('#modalClientName').val(clientName);
        $('#modalClientEmail').val(clientEmail);
        $('#modalClientPhone').val(clientPhone);
        $('#modalClientService').val(clientService);
        $('#modalClientSubject').val(clientSubject);
        $('#modalClientMessage').val(clientMessage);
    });
});