</div>
<!-- Main Content Wrapper End -->



<!-- Footer -->

<footer class="bg-dark text-white py-3">


<div class="container text-center">


<small>

&copy; <?= date('Y'); ?> Dynamic Form Builder

|

Developed using CodeIgniter 4


</small>


</div>


</footer>




<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



<!-- jQuery -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>



<!-- SweetAlert2 -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




<script>


// Delete Confirmation

function confirmDelete(url)

{


Swal.fire({


title:"Delete Record?",

text:"This action cannot be undone.",

icon:"warning",

showCancelButton:true,

confirmButtonColor:"#dc3545",

cancelButtonColor:"#6c757d",

confirmButtonText:"Delete",

cancelButtonText:"Cancel"



}).then((result)=>{


if(result.isConfirmed)

{


window.location.href=url;


}


});


}




// Success Message

<?php if(session()->getFlashdata('success')): ?>


Swal.fire({


icon:"success",

title:"Success",

text:"<?= session()->getFlashdata('success'); ?>",

timer:2500,

showConfirmButton:false


});


<?php endif; ?>





// Error Message

<?php if(session()->getFlashdata('error')): ?>


Swal.fire({


icon:"error",

title:"Error",

text:"<?= session()->getFlashdata('error'); ?>"


});


<?php endif; ?>





// Auto hide alerts

setTimeout(function(){


$('.alert').fadeOut('slow');


},3000);



</script>



</body>

</html>