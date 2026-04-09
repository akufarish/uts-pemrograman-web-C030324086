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
											<li class="breadcrumb-item"><a href="?page=pelanggan">Modul Produk</a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<!-- [ breadcrumb ] end -->
						<!-- [ Main Content ] start -->
						<div class="row">
                            <!-- [ basic-form ] start -->
                            <div class="col-md-12">
                                
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Form Produk</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form action="?page=produk/tambah" method="POST" onsubmit="doCreateProduk(event)">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="nama">Nama</label>
                                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Enter nama" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="kategori">Kategori</label>
                                                        <select class="form-control" name="kategori" id="kategori">
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="deskripsi">Deskripsi</label>
                                                        <input type="text" class="form-control" id="deskripsi" name="deskripsi" placeholder="Enter Deskripsi" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="stok">Stok</label>
                                                        <input type="number" class="form-control" id="stok" name="stok" placeholder="Enter stok" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="harga">Harga</label>
                                                        <input type="number" class="form-control" id="harga" name="harga" placeholder="Enter harga" required>
                                                    </div>
                                                    <button type="submit" name="simpan" class="btn btn-primary mb-4">Submit</button>
                                                </form>

                                                <script>
                                                async function getKategori() {
                                                    try {
                                                        const res = await fetch("/api/kategori.php")
                                                        const data = await res.json()
                                                        console.log(data);
                                                        data.data.forEach(data => {
                                                            const option = document.createElement("option")
                                                            option.value = data.id_kategori
                                                            option.innerHTML = data.nama_kategori
                                                            kategori.appendChild(option)
                                                        });
                                                    } catch (error) {
                                                        console.log(error);
                                                        
                                                    }
                                                }
                                                getKategori()

                                                async function doCreateProduk(event) {
                                                    event.preventDefault()
                                                    try {
                                                        const nama = document.getElementById("nama")
                                                        const kategori = document.getElementById("kategori")
                                                        const deskripsi = document.getElementById("deskripsi")
                                                        const stok = document.getElementById("stok")
                                                        const harga = document.getElementById("harga")

                                                        const formData = new FormData()
                                                        formData.append("nama_produk", nama.value)
                                                        formData.append("deskripsi", deskripsi.value)
                                                        formData.append("harga", harga.value)
                                                        formData.append("stok", stok.value)
                                                        formData.append("id_kategori", kategori.value)

                                                        const res = await fetch("/api/produk.php", {
                                                            method: "POST",
                                                            body: formData
                                                        })

                                                        const data = await res.json()

                                                        if (res.ok) {
                                                            window.history.back()
                                                        }
                                                    } catch (error) {
                                                        console.log(error);
                                                    }
                                                }
                                                </script>
                                            </div>
                                           
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- [ basic-form] end -->
                      
                            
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
<!-- [ Main Content ] end -->