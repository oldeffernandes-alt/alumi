<?php 
	include 'config/database.php';
?>
<div class="col-md-12">
	
	<div class="d-flex justify-content-between">
		<button type="button" class="btn btn-primary px-3 my-3 btnAumenta rounded-5">
			<i class="bi bi-plus-circle"></i> Aumenta Dadus
		</button>

		<button type="button" class="btn btn-warning px-3 my-3 btnReport rounded-5">
			<i class="bi bi-printer"></i> Report
		</button>
	</div>

	<?php 
		createTable(
			"Id, Departamentu, Inicial, Fakuldade, Observasaun",
			"primary",
			"dadusTabela"
		);
		closeTable();
	?> 
</div>

<?php 
	createModal("lg","Form Dadus Departamentu");
	createModalReport("fullscreen","Report Dadus Departamentu");
?>

<!-- FILTER REPORT -->
<div class='dadusFiltru row d-none'>
	<label class="form-label col-md-4">Departamentu</label>
	<div class="col-md-8">
		<select class="form-select" id="idDepartamentu">
			<option selected value="hotu">Dadus Hotu</option>
			<?php 
				$Q = $con->query("SELECT * FROM t_departamentu ORDER BY nrn_departamentu");
				while ($d = $Q->fetch(PDO::FETCH_LAZY)) {
					echo "<option value='$d->id_departamentu'>
						$d->nrn_departamentu
					</option>";
				}
			?>
		</select>
	</div>
</div>

<script type="text/javascript">
$(function(){

	const dataForm    = "pages/departamentu/form.php";
	const dataProsesu = "pages/departamentu/prosesu.php";
	const loadDadus   = "pages/departamentu/dadus.php";

	$(".btnAumenta").on("click", function(){
		$("#modalForm").modal("show");
		lokeForm('foun');
	});

	$(".filtru").html($(".dadusFiltru").html());

	$(".btnReport").click(function(){
		$("#modalReport").modal("show");
		$("#fatinReport").attr("src", "pages/departamentu/report.php");
	});

	$(".btnPrint").on("click", function(){
		$("#fatinReport").contents().find(".print").trigger("click");
	});

	$("#idDepartamentu").change(function(){
		let vid = $(this).val();
		$("#fatinReport").attr(
			"src",
			"pages/departamentu/report.php?vid=" + vid
		);
	});

	function lokeDadus(){
		$.post(loadDadus, {sobre: "vSobre"}, function(rez){
			$(".dadusTabela").html(rez);
		});
	}
	lokeDadus();

	function lokeForm(vSobre){
		$.post(dataForm, {sobre: vSobre}, function(rez){
			$("#fatinForm").html(rez);
		});
	}

	$("#formData").on("submit", function(e){
		e.preventDefault();
		let dadus = new FormData(this);

		$.ajax({
			type: 'POST',
			url: dataProsesu,
			data: dadus,
			cache: false,
			contentType: false,
			processData: false,
			success: function(rez){
				lokeDadus();
				Mix.fire({
					title : rez==1 ? 'Rai dadus susesu' : rez,
					icon  : rez==1 ? 'success' : 'error'
				});
				$(".btnAumenta").trigger("click");
			}
		});
	});

	$(".dadusTabela").delegate(".btnEdit","click", function(){
		let vid = this.id;
		$("#modalForm").modal("show");
		lokeForm(vid);
	});

	$(".dadusTabela").delegate(".btnApaga","click", function(){
		let naran = $(this).data("narandp");
		let vid   = this.id;

		Swal.fire({
			icon: 'question',
			title: 'Konfirmasaun',
			html: `<div class='px-5'>
				Hakarak apaga dadus Departamentu:
				<b>${naran}</b> ?
			</div>`,
			showCancelButton: true,
			confirmButtonText: `<i class='bi bi-trash'></i> Apaga`,
			cancelButtonText: `<i class='bi bi-x'></i> Cancela`,
			cancelButtonClass: 'bg-success rounded-5',
			confirmButtonClass: 'bg-danger rounded-5'
		}).then((res)=>{
			if(res.isConfirmed){
				$.ajax({
					type: 'post',
					url: dataProsesu,
					data: {sobre:'apaga', id:vid},
					dataType: 'json',
					success: function(rez){
						Mix.fire({
							title: rez.text,
							icon: rez.icon
						});
						lokeDadus();
					}
				});
			}
		});
	});

	var Mix = Swal.mixin({
		toast: true,
		showConfirmButton: false,
		timer: 3000,
		timerProgressBar: true,
		position: 'center'
	});

});
</script>
