<script>
    $(function() {
        $('#search').on("blur", function(){
            var searchVal = $('#search').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/whitelist/data?id=') }}' + $('#search').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.v-success').text('Bar # does not exist in our records');
                        }else{
                            $('.v-success').html('<strong>Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })

        $('#search-d').on("blur", function(){
            var searchVal = $('#search-d').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/whitelist/data?id=') }}' + $('#search-d').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.vd-success').text('Bar # does not exist in our records');
                        }else{
                            $('.vd-success').html('<strong>Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
    });
</script>