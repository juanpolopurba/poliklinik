// $(document).ready(function () {
// 	$("#name")
// 		.on("change", function () {
// 			$(".container").hide();
// 			$("#" + $(this).val()).fadeIn(700);
// 		})
// 		.change();
// });

function ftambah() {
	hasil.value = Number(angka1.value) + Number(hasil.value);
	var angka1 = document.getElementById("angka1");
	var angka2 = document.getElementById("angka2");
	var hasil = document.getElementById("hasil");
}

function fkurang() {
	hasil.value = Number(hasil.value) - Number(angka1.value);
}

function incrDecr(id, operator) {
	let elem = document.getElementById(id);
	let value = Number(elem.value);
	switch (operator) {
		case "+":
			value += 1;
			break;
		case "-":
			if (value <= 0) return false;
			value -= 1;
			break;
	}
	elem.value = value;
}

function autofillData() {
	var id_share = document.getElementById("id_share").value;
	var nama = document.getElementById("nama");
	var umur = document.getElementById("umur");
	var posisi = document.getElementById("posisi");
	var plant = document.getElementById("plant");
	var jenisKelaminPria = document.getElementById("Jk_pria");
	var jenisKelaminWanita = document.getElementById("Jk_wanita");

	if (id_share !== null) {
		$.ajax({
			type: "POST",
			url: '<?= base_url("home/getKaryawanByNik"); ?>',
			data: {
				id_share: id_share,
			},
			dataType: "json",
			success: function (response) {
				if (response) {
					nama.value = response.namaKaryawan;
					umur.value = response.umur;
					posisi.value = response.posisi;
					plant.value = response.plant;

					// Set Atrribut Readonly di masing masing kolom
					nama.setAttribute("readonly", true);
					posisi.setAttribute("readonly", true);
					plant.setAttribute("readonly", true);
					umur.setAttribute("readonly", true);

					// Set radio button jenis kelamin berdasarkan data response
					if (response.jk === "Pria") {
						jenisKelaminPria.checked = true;
					} else if (response.jk === "Wanita") {
						jenisKelaminWanita.checked = true;
					}
				} else {
					// Jika NIK tidak ditemukan, hapus atribut readonly & mengosongkan kolom input
					nama.removeAttribute("readonly");
					umur.removeAttribute("readonly");
					posisi.removeAttribute("readonly");
					plant.removeAttribute("readonly");
					document.getElementById("nama").value = "";
					document.getElementById("umur").value = "";
					document.getElementById("posisi").value = "";
					document.getElementById("plant").value = "";
					// Set radio button jenis kelamin ke default
					jenisKelaminPria.checked = false;
					jenisKelaminWanita.checked = false;
				}
			},
		});
	} else {
		// Jika NIK kosong, hapus atribut readonly & Hapus Bekas Pencarian Sebelumnya
		nama.removeAttribute("readonly");
		umur.removeAttribute("readonly");
		posisi.removeAttribute("readonly");
		plant.removeAttribute("readonly");
		document.getElementById("nama").value = "";
		document.getElementById("umur").value = "";
		document.getElementById("posisi").value = "";
		document.getElementById("plant").value = "";
		// Set radio button jenis kelamin ke default
		jenisKelaminPria.checked = false;
		jenisKelaminWanita.checked = false;
	}
}

// Default tab
$("#tab-2").css("display", "none");
$("#tab-1").css("display", "block");

function run(hideTab, showTab) {
	if (hideTab < showTab) {
		// If not press previous button
		// Validation if press next button
		var currentTab = 0;
		x = $("#tab-" + hideTab);
		y = $(x).find("input");
		for (i = 0; i < y.length; i++) {}
	}

	// Switch tab
	$("#tab-" + hideTab).css("display", "none");
	$("#tab-" + showTab).css("display", "block");
	$("input").css("background", "#fff");
}

// Start DataTables Input Data Visual
$(document).ready(function () {
	$("#tbl_inputDataVisual").DataTable({
		order: [],
		columnDefs: [
			{
				targets: "no-sort",
				orderable: false,
			},
		],
	});
});
// End DataTables Input Data Visual

//Start Datatables Input Data Karyawan
$(document).ready(function () {
	$("#tbl_inputDataKaryawan").DataTable({
		order: [],
		columnDefs: [
			{
				targets: "no-sort",
				orderable: false,
			},
		],
	});
});
//Sort Data By Hari Start

$(document).ready(function () {
	var table = $("#tbl_inputDataVisual").DataTable({
		// Konfigurasi DataTables
	});

	// Tambahkan event listener pada tombol sorting
	$("#sortButtonDay").on("click", function () {
		// Jalankan fungsi sorting per hari di sini
		sortByDay(table);
	});
});

function sortByDay(table) {
	table.order([0, "asc"]); // Mengurutkan berdasarkan kolom pertama (tanggal) secara ascending
	table.draw(); // Menerapkan pengurutan
}

//Sort Data By Hari End

// Start DataTables Detail
$(document).ready(function () {
	$("#tbl_detail").DataTable({
		order: [],
		columnDefs: [
			{
				targets: "no-sort",
				orderable: false,
			},
		],
	});
});
// End DataTables Detail

// Start SweetAlert Delete
function deleteResult(url) {
	Swal.fire({
		title: "Apakah Anda Yakin?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#DC3545",
		cancelButtonColor: "#6C757D",
		confirmButtonText: "Ya, Hapus!",
		cancelButtonText: "Batal",
	}).then((result) => {
		if (result.isConfirmed) {
			window.location.href = url;
		}
	});
}
// End SweetAlert DataTables Delete
function backToDashboard(url) {
	Swal.fire({
		title: "Yakin Ingin Kembali Ke Dashboard?",
		text: "Jika Pasien Sudah Selesai Pengobatan, Harap Tekan Tombol Selesaikan Pengobatan",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#0dcaf0",
		cancelButtonColor: "#6c757d",
		confirmButtonText: "Kembali Ke Dashboard!",
		cancelButtonText: "Batal",
	}).then((result) => {
		if (result.isConfirmed) {
			window.location.href = url;
		}
	});
}
// <!-- Function Autofill data Start -->
function autofillData() {
	var id_share = document.getElementById("id_share").value;
	var nama = document.getElementById("nama");
	var umur = document.getElementById("umur");
	var posisi = document.getElementById("posisi");
	var plant = document.getElementById("plant");
	var jenisKelaminPria = document.getElementById("Jk_pria");
	var jenisKelaminWanita = document.getElementById("Jk_wanita");

	if (id_share !== null) {
		$.ajax({
			type: "POST",
			url: '<?= base_url("home/getKaryawanByNik"); ?>',
			data: {
				id_share: id_share,
			},
			dataType: "json",
			success: function (response) {
				if (response) {
					nama.value = response.namaKaryawan;
					umur.value = response.umur;
					posisi.value = response.posisi;
					plant.value = response.plant;

					// Set Atrribut Readonly di masing masing kolom
					nama.setAttribute("readonly", true);
					posisi.setAttribute("readonly", true);
					plant.setAttribute("readonly", true);
					umur.setAttribute("readonly", true);

					// Set radio button jenis kelamin berdasarkan data response
					if (response.jk === "Pria") {
						jenisKelaminPria.checked = true;
					} else if (response.jk === "Wanita") {
						jenisKelaminWanita.checked = true;
					}
				} else {
					// Jika NIK tidak ditemukan, hapus atribut readonly & mengosongkan kolom input
					nama.removeAttribute("readonly");
					umur.removeAttribute("readonly");
					posisi.removeAttribute("readonly");
					plant.removeAttribute("readonly");
					document.getElementById("nama").value = "";
					document.getElementById("umur").value = "";
					document.getElementById("posisi").value = "";
					document.getElementById("plant").value = "";
					// Set radio button jenis kelamin ke default
					jenisKelaminPria.checked = false;
					jenisKelaminWanita.checked = false;
				}
			},
		});
	} else {
		// Jika NIK kosong, hapus atribut readonly & Hapus Bekas Pencarian Sebelumnya
		nama.removeAttribute("readonly");
		umur.removeAttribute("readonly");
		posisi.removeAttribute("readonly");
		plant.removeAttribute("readonly");
		document.getElementById("nama").value = "";
		document.getElementById("umur").value = "";
		document.getElementById("posisi").value = "";
		document.getElementById("plant").value = "";
		// Set radio button jenis kelamin ke default
		jenisKelaminPria.checked = false;
		jenisKelaminWanita.checked = false;
	}
}
// <!-- Function Autofill data End -->

function submitResultProsesVisual(e) {
	e.preventDefault();
	Swal.fire({
		title: "Apakah Anda Yakin?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#198754",
		cancelButtonColor: "#DC3545",
		confirmButtonText: "Ya, Simpan!",
		cancelButtonText: "Batal",
	}).then((result) => {
		if (result.isConfirmed) {
			document.getElementById("formProsesVisual").submit();
		}
	});
}

function submitResultUser(e) {
	e.preventDefault();
	Swal.fire({
		title: "Apakah Anda Yakin?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#198754",
		cancelButtonColor: "#DC3545",
		confirmButtonText: "Ya, Simpan!",
		cancelButtonText: "Batal",
	}).then((result) => {
		if (result.isConfirmed) {
			document.getElementById("formUser").submit();
		}
	});
}

function submitResultEdit(e) {
	e.preventDefault();
	Swal.fire({
		title: "Apakah Anda Yakin?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#198754",
		cancelButtonColor: "#DC3545",
		confirmButtonText: "Ya, Simpan!",
		cancelButtonText: "Batal",
	}).then((result) => {
		if (result.isConfirmed) {
			document.getElementById("formEditPasien").submit();
		}
	});
}

// capitalize huruf inputan START
function capitalizeFirstLetter(inputId) {
	let inputElement = document.getElementById(inputId);
	let inputValue = inputElement.value;

	// Memastikan nilai tidak kosong sebelum mengubah huruf pertama
	if (inputValue.length > 0) {
		inputElement.value =
			inputValue.charAt(0).toUpperCase() + inputValue.slice(1);
	}
}
// capitalize huruf inputan END
