@extends('admin.layouts.app', [
    'activePage' => 'Master',
])

@section('content')
<div class="app-content content">
  <div class="content-wrapper">
      <div class="content-body">
        <section id="basic-form-layouts">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header bg-gradient-directional-info pl-2 pt-1 pb-1">
                  <h4 class="card-title text-white" id="basic-layout-form">Billing</h4>
                </div>
                <div class="card-content">
                  <div class="card-body p-1">
                    <!-- Input pencarian nomor work order -->
                    <div class="row mb-1">
                      <div class="col-md-3">
                        <input type="text" class="form-control" id="searchWorkOrder" placeholder="Cari Nomor Work Order">
                      </div>
                      <div class="col-md-2">
                        <button class="btn btn-info" onclick="searchWorkOrder()">Cari</button>
                      </div>
                    </div>
                    <!-- Akhir input pencarian nomor work order -->
                    <!-- Input tersembunyi untuk menyimpan data -->
                    <input type="hidden" id="hidden_nomor_wo">
                    <input type="hidden" id="hidden_nama_customer">
                    <input type="hidden" id="hidden_no_container">
                    <input type="hidden" id="hidden_kegiatan">
                    <input type="hidden" id="hidden_total_tarif">
                    <div class="table-responsive">
                      <!-- <table class="table table-hover table-bordered" id="billingTable">
                          <thead class="thead-dark">
                              <tr>
                                  <th>Nomor Work Order</th>
                                  <th>Nama Customer</th>
                                  <th>Nomor Container</th>
                                  <th>Nama Kegiatan</th>
                                  <th>Tarif</th>
                                  <th>Action</th>
                              </tr>
                          </thead>
                          <tbody>

                          </tbody>
                          <tfoot>
                              <tr id="totalRow">
                                  <td colspan="4"><strong>Total Tarif</strong></td>
                                  <td id="totalTarif"></td>
                                  <td><button class="btn btn-success" onclick="savePayment()">Save</button></td>
                              </tr>
                          </tfoot>
                      </table> -->
                      <div id="data-table"></div>
                  </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</div>

<script>
  function searchWorkOrder() {
    var searchKeyword = $('#searchWorkOrder').val();
    $.ajax({
      url: '{{ route("billing.searchWorkOrder") }}',
      method: 'GET',
      data: { keyword: searchKeyword },
      success: function(response) {
        // console.log(response);
        // Contoh: Update tabel dengan hasil pencarian
        // updateTable(response);
        $('#data-table').html(response);
        // console.log(response);
      },
      error: function(xhr, status, error) {
        console.error(error);
      }
    });
  }

//   function updateTable(data) {
//     if (Array.isArray(data)) {
//         $('#billingTable tbody').empty();

//         var totalTarif = 0;

//         data.forEach(function(item) {
//             var row = '<tr>';
//             row += '<td>' + item.nomor_wo + '</td>'; // Kolom Nomor Work Order
//             row += '<td>' + item.nama_customer + '</td>'; // Kolom Nama Customer
//             row += '<td>' + item.no_container + '</td>'; // Kolom Nomor Container
//             row += '<td>' + item.kegiatan + '</td>'; // Kolom Nama Kegiatan
//             row += '<td>' + item.tarif + '</td>'; // Kolom Tarif
//             row += '</tr>';
//             $('#billingTable tbody').append(row);

//             totalTarif += parseFloat(item.tarif);
//         });

//         $('#totalTarif').text(totalTarif.toFixed(2)); // Menampilkan total tarif dengan dua angka di belakang koma

//         // Simpan data tersembunyi untuk pembayaran
//         $('#hidden_nomor_wo').val(data[0].nomor_wo);
//         $('#hidden_nama_customer').val(data[0].nama_customer);
//         $('#hidden_no_container').val(data[0].no_container);
//         $('#hidden_kegiatan').val(data[0].kegiatan);
//         $('#hidden_total_tarif').val(totalTarif.toFixed(2));
//     } else {
//         console.error('Respons tidak valid.');
//     }
// }

  // function savePayment() {
  //     var nomorWo = $('#hidden_nomor_wo').val();
  //     var namaCustomer = $('#hidden_nama_customer').val();
  //     var nomorContainer = $('#hidden_no_container').val();
  //     var kegiatan = $('#hidden_kegiatan').val();
  //     var totalTarif = $('#hidden_total_tarif').val();
      
  //     var csrfToken = $('meta[name="csrf-token"]').attr('content');

  //     var requestData = {
  //         nomor_wo: nomorWo,
  //         nama_customer: namaCustomer,
  //         no_container: nomorContainer,
  //         kegiatan: kegiatan,
  //         total_tarif: totalTarif
  //     };

  //     $.ajax({
  //         url: '{{ route("billing.savePayment") }}',
  //         method: 'POST',
  //         data: requestData,
  //         headers: { 'X-CSRF-TOKEN': csrfToken }, // Menambahkan header dengan token CSRF
  //         success: function(response) {
  //             console.log(response);
  //             alert('Pembayaran telah disimpan ke database.');
  //         },
  //         error: function(xhr, status, error) {
  //             console.error(error);
  //             alert('Terjadi kesalahan saat menyimpan pembayaran.');
  //         }
  //     });
  // }
</script>
@endsection
