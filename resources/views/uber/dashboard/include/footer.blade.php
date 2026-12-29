</div>
</div>
</div>
</main>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        $(".fa-edit").html("&#9989;");
        $(".fa-eye").html("&#x270B;");
        $(".fa-window-close").html("&#10062;");
    });
</script>
@yield('extraJS')
<!-- Bootstrap JS  -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openNav() {
        document.getElementById("mySidebar").style.width = "350px";
        //document.getElementById("main").style.marginLeft = "380px";
        document.getElementById("main").style.display = "none";
    }

    function closeNav() {
        document.getElementById("mySidebar").style.width = "0";
        //document.getElementById("main").style.marginLeft= "0";
        document.getElementById("main").style.display = "revert";
    }
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('store_data'))
    <script>

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        Toast.fire({
            icon: 'success',
            title: '{{session('store_data')}}'
        })

    </script>
@endif


<script>

    function virtualAgentMessage(){
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        Toast.fire({
            icon: 'success',
            title: 'Message Has Come '
        })
    }
    //tests();
</script>




</body>
</html>
