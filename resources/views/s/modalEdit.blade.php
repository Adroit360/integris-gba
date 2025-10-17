<script>
    $(function() {
        $(document).on('click', "#edit-item", function() {
            $post_id = $(this).data('id');

            $modal = $(this).data('target');

            $($modal).on('shown.bs.modal', function () {
                var f = $($modal).closest( "form" );
                console.log(f);
                $.ajax({
                    url: '{{ $edit_url }}' + $post_id,
                    dataType: 'json',
                    success: function (data) {
                        $($modal + ' input:not(.nochange)').each(function() {
                            var name = $(this).attr('name');
                            $($modal + ' input[name='+name+']').val(data[name])
                        });
                        $($modal + ' textarea:not(.nochange)').each(function() {
                            var name = $(this).attr('name');
                            $($modal + ' textarea[name='+name+']').val(data[name])
                        });
                        $($modal + ' select:not(.nochange)').each(function() {
                            var name = $(this).attr('name');
                            $($modal + ' select[name='+name+']').val(data[name]).trigger('change');
                        });
                    }
                });
                f.attr('action', '{{ $action }}/' + $post_id );
            })
        });
    });
</script>