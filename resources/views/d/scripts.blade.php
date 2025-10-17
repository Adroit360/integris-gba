<script>
    $(function() {
        $('#mst-datatable').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            dom: 'C<"clear">lBfrtip',
            colVis: {
                "buttonText": "Show / Hide columns"
            },
            buttons: [{
                extend: "csv",
                className: "btn-sm"
            }, {
                extend: "excel",
                exportOptions: {
                    modifier: {
                      page: 'all',
                      search: 'none'   
                    }
                },
                className: "btn-sm"
            }, {
                extend: "pdf",
                className: "btn-sm"
            }, {
                extend: "print",
                className: "btn-sm"
            }],
            "aoColumnDefs": [
                { "sType": "html", "aTargets": [ 2 ] }
            ],
            ajax: '{{ $route }}',
            columns: columns,
            order: [ [0, 'desc'] ],
        });
    });
</script>