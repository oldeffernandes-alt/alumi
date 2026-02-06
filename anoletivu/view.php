<?php
include 'config/database.php';
?>

<div class="col-md-12">

    <div class="d-flex justify-content-between my-3">
        <button type="button" class="btn btn-primary px-3 btnAumenta rounded-5">
            <i class="bi bi-plus-circle"></i> Aumenta Dadus
        </button>

        <button type="button" class="btn btn-warning px-3 btnReport rounded-5">
            <i class="bi bi-printer"></i> Report
        </button>
    </div>

    <!-- Container AJAX -->
    <div class="dadusContainer"></div>
</div>

<?php
createModal("lg","Form Dadus Ano-Letivu");
createModalReport("fullscreen","Report Dadus Ano-Letivu");
?>

<script>
$(function(){
    const dataForm = "pages/anoletivu/form.php";
    const dataProsesu = "pages/anoletivu/prosesu.php";
    const loadDadus = "pages/anoletivu/dadus.php";

    $(".btnAumenta").on("click", function(){
        $("#modalForm").modal("show");
        lokeForm('foun');
    });

    $(".btnReport").click(function(){
        $("#modalReport").modal("show");
        $("#fatinReport").attr("src","pages/anoletivu/report.php");
    });

    $(".btnPrint").on("click", function(){
        $("#fatinReport").contents().find(".print").trigger("click");
    });

    function lokeDadus(){
        $.post(loadDadus,{sobre:"vSobre"},function(rezDadus){
            $(".dadusContainer").html(rezDadus);
        });
    }
    lokeDadus();

    function lokeForm(vSobre){
        $.post(dataForm,{sobre:vSobre},function(rezForm){
            $("#fatinForm").html(rezForm);
        });
    }

    $("#formData").on("submit", function(f){
        f.preventDefault();
        var dadus = new FormData(this);
        $.ajax({
            type:'POST',
            url:dataProsesu,
            data:dadus,
            cache:false,
            contentType:false,
            processData:false,
            success:function(rezProsesu){
                lokeDadus();
                Mix.fire({
                    title: rezProsesu==1 ? 'Rai dadus susesu' : rezProsesu,
                    icon: rezProsesu==1 ? 'success' : 'error'
                });
                $(".btnAumenta").trigger("click");
            }
        });
    });

    $(".dadusContainer").delegate(".btnEdit","click",function(){
        var vid = this.id;
        $("#modalForm").modal("show");
        lokeForm(vid);
    });

    $(".dadusContainer").delegate(".btnApaga","click",function(){
        var nrn = $(this).data("nranal");
        var vid = this.id;
        Swal.fire({
            icon:'question',
            title:'Konfirmasaun',
            html:`<div class='px-5'>Hakarak apaga dadus Ano-Letivu : ${nrn} husi Database?</div>`,
            showCancelButton:true,
            confirmButtonText:`<i class='bi bi-trash'></i> Apaga`,
            cancelButtonText:`<i class='bi bi-x'></i> Cancela`,
            cancelButtonClass:'bg-success rounded-5',
            confirmButtonClass:'bg-danger rounded-5'
        }).then((konfirma)=>{
            if(konfirma.isConfirmed){
                $.ajax({
                    type:'POST',
                    url:dataProsesu,
                    data:{sobre:'apaga',id:vid},
                    cache:false,
                    dataType:'json',
                    success:function(rezDel){
                        Mix.fire({
                            title: rezDel.text,
                            icon: rezDel.icon
                        });
                        lokeDadus();
                    }
                });
            }
        });
    });

    var Mix = Swal.mixin({
        toast:true,
        showConfirmButton:false,
        timer:3000,
        timerProgressBar:true,
        position:'center'
    });
});
</script>
