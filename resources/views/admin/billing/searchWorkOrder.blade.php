<form action="{{ route('billing.savePayment') }}" method="post">
    @csrf
    <input type="hidden" name="nomor_wo" value="{{ $searchResults[0]->nomor_wo }}">
    <input type="hidden" name="nama_customer" value="{{ $searchResults[0]->nama_customer }}">
    <!-- Tampilkan detail work order -->
    <div class="row">
        <div class="col-md-6">
            <h6 class="card-title mt-2">Nomor Work Order</h6>
            <input type="text" class="form-control" value="{{ $searchResults[0]->nomor_wo }}" readonly>
        </div>
        <div class="col-md-6">
            <h6 class="card-title mt-2">Nama Customer</h6>
            <input type="text" class="form-control" value="{{ $searchResults[0]->nama_customer }}" readonly>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-12">
            <table class="table table-bordered">
                <thead>
                    <tr class="bg-dark text-white">
                        <th>Nomor Container</th>
                        <th>Nama Kegiatan</th>
                        <th>Tarif</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalTarif = 0;
                        $jml_cont = 1;
                    @endphp
                    @foreach($searchResults as $row)
                        <tr>
                            <td>{{ $row->no_container }}</td>
                            <td>{{ $row->kegiatan }}</td>
                            <td>{{ 'Rp '.number_format($row->tarif, 0, ',', '.') }}</td>
                        </tr>
                        @php
                            $totalTarif += $row->tarif;
                            $jml_cont++;
                        @endphp
                    @endforeach
                    <tr>
                        <td><strong>Jumlah Container : {{ $jml_cont-1 }}</strong></td>
                        <td colspan="1"><strong>Total Tarif</strong></td>
                        <td>{{ 'Rp '.number_format($totalTarif, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="jumlah_container" value="{{ $jml_cont-1 }}">
    <!-- Input pembayaran -->
    <div class="row mt-3">
        <div class="col-md-6">
            <label for="total_payment">Total Bayar</label>
            <input type="number" class="form-control" id="total_payment" name="total_payment" placeholder="Masukkan jumlah pembayaran" required>
        </div>
        <div class="col-md-6">
            <label for="payment_method">Metode Pembayaran</label>
            <select class="form-control" id="payment_method" name="payment_method" required>
                <option value="TRANSFER">Transfer</option>
                <option value="DEPOSIT">Deposit</option>
                <option value="CASH">Cash</option>
                <!-- Tambahkan pilihan metode pembayaran lainnya sesuai kebutuhan -->
            </select>
        </div>
    </div>
    <!-- Perhitungan sisa bayar -->
    <div class="row mt-3">
        <div class="col-md-6">
            <label for="sisa_bayar">Sisa Bayar</label>
            <input type="text" class="form-control" id="sisa_bayar" name="sisa_bayar" readonly>
        </div>
    </div>
    <!-- Tombol untuk melakukan pembayaran -->
    <div class="row mt-3">
        <div class="col-md-12">
            <button type="submit" class="btn btn-success">Bayar</button>
        </div>
    </div>
</form>

<script>
    // Hitung sisa bayar saat input pembayaran diubah
    document.getElementById('total_payment').addEventListener('input', function() {
        var pembayaran = parseFloat(this.value);
        var sisaBayar = <?php echo $totalTarif; ?> - pembayaran;
        // Tampilkan sisa bayar dengan format mata uang
        document.getElementById('sisa_bayar').value = 'Rp ' + sisaBayar.toLocaleString();

        // Simpan nilai sisa bayar ke dalam input tersembunyi
        document.getElementById('hidden_sisa_bayar').value = sisaBayar;
    });
</script>



