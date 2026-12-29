<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Uber - Display Panel</title>
    <link rel="shortcut icon" href="{{asset('uber')}}/images/Uber_logo.png" type="image/x-icon" />
    <!-- Bootstrap Intigration -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <!-- CSS Intigration  -->
    <link rel="stylesheet" href="{{asset('uber')}}/css/style.css" />
    <!--Responsive CSS Intigration  -->
    <link rel="stylesheet" href="{{asset('uber')}}/css/responsive.css" />
</head>
<body onload=display_ct();>
<header>
    <div class="container-fluid">
        <div class="row g-0">
            <div class="col-12">
                <div class="display-header">
                    <img
                        class="img-fluid"
                        src="{{asset('uber')}}/images/dashboard-logo.png"
                        alt="logo"
                    />
                    <h4>Token - Queue Management System</h4>
                    <h4 style="width: 361px !important;text-align: center !important;" > <span id='ct7'></span></h4>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <section class="display-token">
        <div class="container-fluid">
            <div class="row token-box">
                <div class="col-xl-3 col-lg-4 col-md-3">
                    <div class="waiting-token-box">
                        <p style="color: #c17526">Waiting Token</p>
                    </div>
                    <table class="table">
                        <tbody id="waitingToken" class="waiting-token">

                        </tbody>
                    </table>
                </div>
                <div class="col-xl-9 col-lg-8 col-md-9">
                    <div class="waiting-token-box">
                        <p style="color: aqua">Now Serving</p>
                    </div>
                    <div id="counterDiv" class="row">
                        <tbody id="counterDiv" class="waiting-token">

                        </tbody>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- jQuery -->
<script src="{{asset('uber')}}/data-table/jquery/jquery.min.js"></script>

<script>

    console.log('kaj');

    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    //WAITING TOKEN -> LEFT SIDE
    setInterval(function (){
        $.ajax({
            type:"GET",
            dataType:'json',
            url:'waiting/token',
            success: function (result){
                var info = "";
                var sl = 1;
                $.each(result,function (key,value){
                    info = info + "<tr>";
                    info = info + "<td>"+ 'TOKEN-'+ value.token_number +"</td>";
                    info = info + "</tr>";

                })
                $('#waitingToken').html(info);
                console.log('hello');

            }
        });
    },2000)

    //COUNTER DISPLAY -> RIGHT SIDE
    setInterval(function (){
        $.ajax({
            type:"GET",
            dataType:'json',
            url:'display/counter',
            success: function (result){
                var info = "";
                var sl = 1;
                $.each(result,function (key,value){

                    info = info + "<div class='col-md-6'>";
                    info = info + "<div class='serving-token'>";
                    info = info + "<h5>"+ 'Counter-'+ value.counter_name +"</h5>";
                    if (!$.trim(value.token_number)){
                        info = info + "<h5 style='color: green '>"+ 'Token-'+ value.token_number +"</h5>";
                    }else {
                        info = info + "<h5 style='color: #A42E41;'>"+ 'Token-'+ value.token_number +"</h5>";
                    }

                    info = info + "</div>";
                    info = info + "</div>";

                })
                $('#counterDiv').html(info);
                console.log('hi counter');

            }
        });
    },2000)

</script>

<script>
    function display_ct7() {
        var x = new Date()
        var ampm = x.getHours( ) >= 12 ? ' PM' : ' AM';
        hours = x.getHours( ) % 12;
        hours = hours ? hours : 12;
        hours=hours.toString().length==1? 0+hours.toString() : hours;

        var minutes=x.getMinutes().toString()
        minutes=minutes.length==1 ? 0+minutes : minutes;

        var seconds=x.getSeconds().toString()
        seconds=seconds.length==1 ? 0+seconds : seconds;

        var month=(x.getMonth() +1).toString();
        month=month.length==1 ? 0+month : month;

        var dt=x.getDate().toString();
        dt=dt.length==1 ? 0+dt : dt;

        var x1=month + "/" + dt + "/" + x.getFullYear();
        x1 = x1 + " - " +  hours + ":" +  minutes + ":" +  seconds + " " + ampm;
        document.getElementById('ct7').innerHTML = x1;
        display_c7();
    }

    function display_c7(){
        var refresh=1000; // Refresh rate in milli seconds
        mytime=setTimeout('display_ct7()',refresh)
    }

    display_c7()
</script>

</body>
</html>
