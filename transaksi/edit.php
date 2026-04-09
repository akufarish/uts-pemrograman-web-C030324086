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
                                                <form onsubmit="doUpdateStatusTransaksi(event)">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="status">Status</label>
                                                        <select class="form-control" name="status" id="status">
                                                            <option value="pending">Pending</option>
                                                            <option value="sukses">Sukses</option>
                                                            <option value="Gagal">Gagal</option>
                                                        </select>
                                                    </div>
                                                    <button id="update" type="submit" name="Perbaharui" class="btn btn-primary mb-4">Update</button>
                                                </form>

                                                <script>
                                                    const params = new URLSearchParams(window.location.search);
                                                    const id = params.get('id');

                                                    async function getDetailTransaksi(id) {
                                                        const status = document.getElementById("status")
                                                        try {
                                                            const res = await fetch(`/api/transaksi.php?id=${id}`)
                                                            const data = await res.json()
                                                            console.log(data);
                                                            status.value = data.data.status
                                                        } catch (error) {
                                                            console.log(error);
                                                        }
                                                    }

                                                    async function doUpdateStatusTransaksi(event) {
                                                        event.preventDefault()
                                                        const status = document.getElementById("status")

                                                        try {
                                                            const payload = {
                                                                status: status.value
                                                            }
                                                            const res = await fetch(`/api/transaksi.php?id=${id}`, {
                                                                method: "PUT",
                                                                headers: {
                                                                    'Content-Type': 'application/json' 
                                                                },
                                                                body: JSON.stringify(payload)
                                                            })

                                                            const data = await res.json()

                                                            if (res.ok) {
                                                                window.history.back()
                                                            }
                                                        } catch (error) {
                                                            console.log(error);
                                                            
                                                        }
                                                    }

                                                    getDetailTransaksi(id)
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