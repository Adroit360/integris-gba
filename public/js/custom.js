$(function() {
	$('.gb-datepicker').datepicker({
		startView: 2,
		format: 'dd/mm/yyyy',
		endDate: new Date()
	});

	$("select").on("select2:select", function (evt) {
		var element = evt.params.data.element;
		var $element = $(element);

		$element.detach();
		$(this).append($element);
		$(this).trigger("change");
	});

	$(".c-input").change(function() {
        $(this).removeClass('c-input--danger');
        $(this).siblings(".c-field__message.u-color-danger").hide();
    });

    $(".confirm-action").on("click", function(){
        return confirm("Are you sure?");
    });

    $("#fees-box").hide();
    $('#fees-box :input').each(function(){
    	$(this).prop('required', false);
    	$(this).val(null);
    });
});

$(document).on('click', '#add-fees', function() {
	var checked = this.checked;
	if(checked){
		$("#fees-box").show();
		$('#fees-box :input').each(function(){
	    	$(this).prop('required', true);
	    });
	} else {
		$("#fees-box").hide();
		$('#fees-box :input').each(function(){
	    	$(this).prop('required', false);
	    	$(this).val(null);
	    });
	}
});

function printDiv() {
	var divToPrint=document.getElementById('print-area');
	var newWin=window.open('','Print-Window');
	newWin.document.open();
	newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
	newWin.document.close();
	setTimeout(function(){newWin.close();},10);
}