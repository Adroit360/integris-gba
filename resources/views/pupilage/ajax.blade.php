<script>
    $(function() {
        $('#search').on("blur", function(){
            var searchVal = $('#search').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/goodlawyers/data?id=') }}' + $('#search').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.v-success').text('Bar # does not exist in our records');
                        } else if(data == 'badlawyer') {
                            $('.v-success').text('Sorry, you cannot select this number at this time. Please contact the General Legal Council');
                        } else {
                            $('.v-success').html('<strong>Senior\'s Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
        $('#chamber_num').on("blur", function(){
            var searchVal = $('#chamber_num').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/pupchambers/data?id=') }}' + $('#chamber_num').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.ch-success').text('Chambers/Legal Department #  is either invalid or not approved for Pupillage');
                        }else{
                            $('.ch-success').html('<strong>Chambers:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
    });
</script>