<!-- [ Main Content ] start -->
<div div class="pcoded-main-container">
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
											<li class="breadcrumb-item"><a href="?page=kategori">Modul Kategori</a></li>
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
                                        <h5>Form Kategori</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form onsubmit="doUpdate(event)">
                                                <div class="mb-3">
                                                        <label class="form-label" for="nama">Nama</label>
                                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Enter nama" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="kategori">Kategori</label>
                                                        <select name="kategori" id="kategori">
                                                            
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
                                                    <button id="update" type="submit" name="Perbaharui" class="btn btn-primary mb-4">Update</button>
                                                </form>

                                                <script>
                                                    const params = new URLSearchParams(window.location.search);
                                                    const id = params.get('id');                                                    

                                                const nama = document.getElementById('nama');
                                                const kategori = document.getElementById("kategori")
                                                const deskripsi = document.getElementById("deskripsi")
                                                const stok = document.getElementById("stok")
                                                const harga = document.getElementById("harga")

                                                async function doUpdate(event) {
                                                    event.preventDefault()
                                                    try {
                                                        const payload = {
                                                            nama_produk: nama.value,
                                                            deskripsi: deskripsi.value,
                                                            harga: harga.value,
                                                            stok: stok.value,
                                                            id_kategori: kategori.value
                                                        }
                                                        console.log(payload);
                                                        
                                                        const res = await fetch(`/api/produk.php?id=${id}`, {
                                                            method: "PUT",
                                                            headers: {
                                                                'Content-Type': 'application/json' 
                                                            },
                                                            body: JSON.stringify(payload)
                                                        })
                                                        const data = await res.json()
                                                        console.log(data);
                                                        const response = await res.status

                                                        if (response == 200) {
                                                            window.history.back()
                                                        }
                                                        
                                                    } catch (error) {
                                                        console.log(error);
                                                    }
                                                }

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

                                                async function getDataProdukById(id) {
                                                    try {
                                                        const nama = document.getElementById('nama');
                                                        const kategori = document.getElementById("kategori")
                                                        const deskripsi = document.getElementById("deskripsi")
                                                        const stok = document.getElementById("stok")
                                                        const harga = document.getElementById("harga")
                                                        const res = await fetch(`/api/produk.php?id=${id}`)
                                                        const data = await res.json()
                                                        console.log(data.data);
                                                        nama.value = data.data.nama_produk
                                                        deskripsi.value = data.data.deskripsi
                                                        stok.value = data.data.stok
                                                        harga.value = data.data.harga
                                                        kategori.value = data.data.id_kategori
                                                    } catch (error) {
                                                        console.log(error);
                                                        
                                                    }
                                                }

                                                getKategori()
                                                getDataProdukById(id)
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