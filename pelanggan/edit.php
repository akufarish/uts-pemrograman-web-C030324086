<?php

require_once('./orm/PelangganORM.php');

$pelanggan = PelangganORM::findOne($_GET['id']);
?>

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
											<li class="breadcrumb-item"><a href="?page=pelanggan">Modul Pelanggan</a></li>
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
                                        <h5>Form Pelanggan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form onsubmit="doUpdate(event)">
                                                    <div class="mb-3">
                                                        <input type="text" name="id_pelanggan" id="id_pelanggan" hidden value="<?= $pelanggan->id_pelanggan ?>">
                                                        <label class="form-label" for="nama">Nama</label>
                                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Enter nama" required value="<?= $pelanggan->nama_pelanggan ?>">
                                                    </div>
                                                    <button id="update" type="submit" name="Perbaharui" class="btn btn-primary mb-4">Update</button>
                                                </form>

                                                <script>
                                                const nama = document.getElementById('nama').value.trim();
                                                const idPelanggan = document.getElementById("id_pelanggan")

                                                function validateForm() {
                                                    const nama = document.getElementById('nama').value.trim();
                                                    const idPelanggan = document.getElementById("id_pelanggan")

                                                    if (!nama) {
                                                        alert('Semua field harus diisi');
                                                        return false;
                                                    }

                                                    return true;
                                                }

                                                async function doUpdate(event) {
                                                    event.preventDefault()
                                                    const nama = document.getElementById('nama');
                                                    const idPelanggan = document.getElementById("id_pelanggan")
                                                    try {
                                                        const payload = {
                                                            nama_pelanggan: nama.value
                                                        }
                                                        const res = await fetch(`/api/pelanggan.php?id=${idPelanggan.value}`, {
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