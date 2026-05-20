

<script>
    function satusActiveDeactive(table, id, field = null){
        var  url = '{{route("statusChange")}}';
        $.ajax({
            url:url,
            method:"get",
            data:{table:table,field:field,id:id},
            success:function(data){
                if(data.status){
                    toastr.success(data.message);
                }else{
                    toastr.error(data.message);
                }
            }
            
        });
    }
  </script> 

<script>
    $(document).ready(function(){
        $( "#positionSorting").sortable({
            placeholder : "ui-state-highlight",

            update  : function(event, ui)
            {
                var ids = new Array();
                
                $('#positionSorting tr').each(function(){
                    ids.push($(this).attr("id"));
                });
                var table = $(this).attr('data-table');

                $.ajax({
                    url:"{{route('positionSorting')}}",
                    method:"get",
                    data:{ids:ids,table:table},
                    success:function(data){
                        toastr.success(data)
                    }
                });
            }
        });
    });
</script>



