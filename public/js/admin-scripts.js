$(document).ready(function(){
    let start_date = $("#dateStart").val()
	if (start_date) {
		appendDate(start_date)
	}
    $("#dateStart").on('change', function(){
        if ($(this).val()) {
            appendDate($(this).val())
        }
    })
    function appendDate(sdate) {
        var downurl = new URL(window.location.href + '/excel');
        var search_params = downurl.searchParams;
        search_params.set('start_date', sdate);
        downurl.search = search_params.toString();
        var new_url = downurl.toString();
        // console.log(downurl);
		$('#downAllButton').attr('href', new_url);
    }
});
