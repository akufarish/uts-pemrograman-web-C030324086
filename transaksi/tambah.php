<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Form Transaksi Multi-Produk</h5>
                                    </div>
                                    <div class="card-body">
                                        <form onsubmit="doCreateTransaksi(event)">
                                            <div class="mb-4">
                                                <label class="form-label font-weight-bold">Pelanggan</label>
                                                <select name="pelanggan" id="pelanggan" class="form-control" required>
                                                    <option value="">Pilih Pelanggan</option>
                                                </select>
                                            </div>

                                            <hr>
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5>Daftar Produk</h5>
                                                <button type="button" class="btn btn-success btn-sm" onclick="addRow()">
                                                    <i class="feather icon-plus"></i> Tambah Produk
                                                </button>
                                            </div>

                                            <div id="produk-container">
                                                </div>

                                            <div class="mt-4">
                                                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                                                <a href="?page=transaksi" class="btn btn-light">Batal</a>
                                            </div>
                                        </form>

                                        <script>
                                            let daftarProdukMaster = []; 

                                            async function getPelanggan() {
                                                try {
                                                    const res = await fetch("/api/pelanggan.php");
                                                    const data = await res.json();
                                                    const select = document.getElementById("pelanggan");
                                                    data.data.forEach(p => {
                                                        const opt = new Option(p.nama_pelanggan, p.id_pelanggan);
                                                        select.add(opt);
                                                    });
                                                } catch (e) { console.error(e); }
                                            }

                                            async function getProdukMaster() {
                                                try {
                                                    const res = await fetch("/api/produk.php");
                                                    const data = await res.json();
                                                    daftarProdukMaster = data.data;
                                                    addRow(); 
                                                } catch (e) { console.error(e); }
                                            }

                                            function addRow() {
                                                const container = document.getElementById("produk-container");
                                                const rowId = Date.now();
                                                const div = document.createElement("div");
                                                div.className = "row mb-3 align-items-end item-produk";
                                                div.id = `row-${rowId}`;

                                                let options = daftarProdukMaster.map(p => 
                                                    `<option value="${p.id_produk}">${p.nama_produk}</option>`
                                                ).join("");

                                                div.innerHTML = `
                                                    <div class="col-md-6">
                                                        <label class="form-label">Nama Produk</label>
                                                        <select class="form-control select-produk" required>
                                                            <option value="">Pilih Produk</option>
                                                            ${options}
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Pcs (Jumlah)</label>
                                                        <input type="number" class="form-control input-pcs" min="1" value="1" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-danger btn-block" onclick="removeRow('row-${rowId}')">
                                                            Hapus
                                                        </button>
                                                    </div>
                                                `;
                                                container.appendChild(div);
                                            }

                                            function removeRow(id) {
                                                const row = document.getElementById(id);
                                                if (document.querySelectorAll('.item-produk').length > 1) {
                                                    row.remove();
                                                } else {
                                                    alert("Minimal harus ada 1 produk.");
                                                }
                                            }

                                            async function doCreateTransaksi(event) {
                                                event.preventDefault();
                                                
                                                const idPelanggan = document.getElementById("pelanggan").value;
                                                const rows = document.querySelectorAll(".item-produk");
                                                
                                                const produkArray = Array.from(rows).map(row => {
                                                    return {
                                                        id_produk: parseInt(row.querySelector(".select-produk").value),
                                                        pcs: parseInt(row.querySelector(".input-pcs").value)
                                                    };
                                                });

                                                const payload = {
                                                    id_pelanggan: parseInt(idPelanggan),
                                                    produk: produkArray
                                                };

                                                console.log("Payload yang dikirim:", payload);

                                                try {
                                                    const res = await fetch("/api/transaksi.php", {
                                                        method: "POST",
                                                        headers: { "Content-Type": "application/json" },
                                                        body: JSON.stringify(payload)
                                                    });

                                                    if (res.ok) {
                                                        alert("Transaksi berhasil disimpan!");
                                                        window.location.href = "?page=transaksi";
                                                    } else {
                                                        alert("Gagal menyimpan transaksi.");
                                                    }
                                                } catch (error) {
                                                    console.error(error);
                                                }
                                            }

                                            getPelanggan();
                                            getProdukMaster();
                                        </script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>