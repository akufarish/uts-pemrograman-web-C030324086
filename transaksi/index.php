

<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
	<div class="pcoded-wrapper">
		<div class="pcoded-content">
			<div class="pcoded-inner-content">
				<div class="main-body">
					<div class="page-wrapper">
						<!-- [ breadcrumb ] start -->
						<div class="page-header">
							<div class="page-block">
								<div class="row align-items-center">
									<div class="col-md-12">
										<div class="page-header-title">
											<h5>Home</h5>
										</div>
										<ul class="breadcrumb">
											<li class="breadcrumb-item"><a href="index.php"><i
														class="feather icon-home"></i></a></li>
											<li class="breadcrumb-item"><a href="?page=produk">Modul Transaksi</a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<!-- [ breadcrumb ] end -->
						<!-- [ Main Content ] start -->
						<div class="row">
                            <!-- [ basic-table ] start -->
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div style="flex: auto; justify-content: space-between; display: flex; align-items: center;">
<h5>Data Transaksi</h5>
<a href="?page=transaksi/tambah" class="btn btn-primary">Tambah Transaksi</a>
                                        </div>
                                    </div>
                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Detail dan Stok</th>
                                                        <th>Tanggal Transaksi</th>
                                                        <th>Status Transaksi</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tableBody" style="color: white;">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ basic-table ] end -->
                      
                            
                            <!-- [ Background-Utilities ] start -->

                            <!-- [ Background-Utilities ] end -->
                        </div>

						<!-- [ Main Content ] end -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
async function doDelete() {
    const id = document.getElementById("id_produk")    

    if (window.confirm("Apakah kamu mau menghapus data ini?")) {
        try {
            const res = await fetch(`/api/produk.php?id=${id.value}`, {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json"
                },
            })
            const data = await res.json()
            console.log(data);
            
            const status = await res.status

            if (status == 200) {
                window.location.reload()
            }
        } catch (error) {
            console.log(error);
            
        }
    } else {
        console.log("Cancel");
        
    }
}

async function getDataKategori() {
    try {
        const tableBody = document.getElementById("tableBody")
        const res = await fetch("/api/transaksi.php")
        const data = await res.json()
        console.log(data);

        data.data.forEach((transaksi, index) => {
            const tr = document.createElement("tr")
            const td = document.createElement("td")
            const td2 = document.createElement("td")
            const td3 = document.createElement("td")
            const td4 = document.createElement("td")
            const td6 = document.createElement("td")
            const editLink = document.createElement("a")
            const hapusLink = document.createElement("a")
            const hapusBtn = document.createElement("button")
            hapusBtn.className = "btn btn-sm btn-danger"
            hapusBtn.innerHTML = "Hapus"
            hapusBtn.onclick = () => doDelete(transaksi.id_transaksi)
            editLink.href = `?page=transaksi/edit&id=${transaksi.id_transaksi}`
            editLink.className = "btn btn-sm btn-warning"
            editLink.innerHTML = "Edit"
            td.innerHTML = index += 1
            transaksi.detail.forEach(detail => {
                const nama = detail.produk.nama_produk;
                const beli = detail.pcs;
                const stok = detail.produk.stok;

                td2.innerHTML += `
                    <div style="margin-bottom: 5px;">
                        <strong>${nama}</strong> <br>
                        <small>Beli: ${beli} pcs | Stok Gudang: ${stok}</small>
                    </div>
                    <hr style="border: 0.5px solid #eee;">
                `;
            });
            td3.innerHTML = new Date(transaksi.tanggal_transaksi).toLocaleDateString()
            td4.innerHTML = transaksi.status
            td6.appendChild(editLink)
            td6.appendChild(hapusBtn)
            tr.appendChild(td)
            tr.appendChild(td2)
            tr.appendChild(td3)
            tr.appendChild(td4)
            tr.appendChild(td6)
            tableBody.appendChild(tr)
        });
        
    } catch (error) {
        console.log(error);
    }
}

async function doDelete(id) {
 if (confirm("Apakah mau menghapus data ini?")) {
    try {
            const res = await fetch(`/api/transaksi.php?id=${id}`, {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json"
                },
            })
            const data = await res.json()
            console.log(data);
            window.location.reload()
        } catch (error) {
            console.log(error);
        }
 } else {
    console.log("cancel");
    
 }
}

getDataKategori()
</script>
<!-- [ Main Content ] end -->