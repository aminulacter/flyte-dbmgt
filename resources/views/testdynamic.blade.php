<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
</head>
<body>


<h1>Hello, world!</h1>



<div class="col-md-6">
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered token-table" id="example122">
                <thead>
                <tr>
                    <th scope="col">Sl</th>
                    <th scope="col">Issue Type</th>
                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
</div>




<!-- Optional JavaScript; choose one of the two! -->

<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<!-- Option 2: Separate Popper and Bootstrap JS -->
<!--
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
-->



<!-- jQuery -->
<script src="{{asset('uber')}}/data-table/jquery/jquery.min.js"></script>

<script>
    // $(document).ready(function (){
    //     setInterval(function (){
    //         jQuery.ajax({
    //             type:"GET",
    //             url: "2list",
    //             data: "",
    //             beforeSend:function (){
    //
    //             },
    //             complete:function (){
    //
    //             },
    //             success:function (data){
    //                 $("#example122").html(data);
    //             }
    //         });
    //     },2000);
    //
    // });
    console.log('kaj');

    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
   setInterval(function (){
       $.ajax({
           type:"GET",
           dataType:'json',
           url:'dynamic/view',
           success: function (result){
               var info = "";
               var id = 1;
               $.each(result,function (key,value){
                   info = info + "<tr>";
                   info = info + "<td>"+ id++ +"</td>";
                   info = info + "<td>"+ value.name +"</td>";
                   info = info + "</tr>";
               })
               $('tbody').html(info);
               console.log('hello');

           }
       });
   },2000)


</script>
</body>
</html>
