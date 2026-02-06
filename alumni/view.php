<?php
include 'config/database.php';
?>

<div class="col-md-12">

    <!-- Tombol Tambah & Report -->
    <div class="d-flex justify-content-between my-3">
        <button type="button" class="btn btn-primary px-3 btnAumenta rounded-5">
            <i class="bi bi-plus-circle"></i> Aumenta Dadus
        </button>

        <button type="button" class="btn btn-warning px-3 btnReport rounded-5">
            <i class="bi bi-printer"></i> Report
        </button>
    </div>

    <!-- Container untuk tabel AJAX -->
    <div class="dadusContainer"></div>

</div>

<?php
// Modal Form
createModal("lg","Form Dadus Alumni");

// Modal Report
createModalReport("fullscreen","Report Dadus Alumni");
?>

<!-- Filter Departamentu untuk report -->
<div class='dadusFiltru row d-none'>
    <label class="form-label col-md-4">Departamentu</label>
    <div class="col-md-8">
        <select class="form-select" id="idDepart">
            <option selected value="hotu">Dadus Hotu</option>
            <?php
            $Q = $con->query("SELECT * FROM t_departamentu");
            while ($d = $Q->fetch(PDO::FETCH_LAZY)) {
                echo "<option value='$d->id_departamentu'>$d->nrn_departamentu</option>";
            }
            ?>
        </select>
    </div>
</div>

<script>
$(function(){
    const dataForm = "pages/alumni/form.php";
    const dataProsesu = "pages/alumni/prosesu.php";
    const loadDadus = "pages/alumni/dadus.php";

    // Tombol Tambah
    $(".btnAumenta").on("click", function(){
        $("#modalForm").modal("show");
        lokeForm('foun');
    });

    // Tombol Report
    $(".btnReport").click(function(){
        $("#modalReport").modal("show");
        $("#fatinReport").attr("src","pages/alumni/report.php");
    });

    $(".btnPrint").on("click", function(){
        $("#fatinReport").contents().find(".print").trigger("click");
    });

    // Filter Departamentu
    $("#idDepart").change(function(){
        var vidp = $(this).val();
        $("#fatinReport").attr("src","pages/alumni/report.php?vid="+vidp);
    });

    // Load tabel AJAX
    function lokeDadus(){
        $.post(loadDadus,{sobre:"vSobre"},function(rezDadus){
            $(".dadusContainer").html(rezDadus); // hasil AJAX masuk sini
        });
    }
    lokeDadus();

    // Load Form modal
    function lokeForm(vSobre){
        $.post(dataForm,{sobre:vSobre},function(rezForm){
            $("#fatinForm").html(rezForm);
        });
    }

    // Submit form (Tambah / Edit)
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

    // Edit Alumni
    $(".dadusContainer").delegate(".btnEdit","click",function(){
        var vid = this.id;
        $("#modalForm").modal("show");
        lokeForm(vid);
    });

    // Delete Alumni
    $(".dadusContainer").delegate(".btnApaga","click",function(){
        var nrn = $(this).data("naranal");
        var vid = this.id;
        Swal.fire({
            icon:'question',
            title:'Konfirmasaun',
            html:`<div class='px-5'>Hakarak apaga dadus Alumni : ${nrn} husi Database?</div>`,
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

    // Toast
    var Mix = Swal.mixin({
        toast:true,
        showConfirmButton:false,
        timer:3000,
        timerProgressBar:true,
        position:'center'
    });
});
</script>
