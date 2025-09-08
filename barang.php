<?php include('templates/header.php') ?>

<!--begin::App Main-->
<main class="app-main">

  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Barang Kategori</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Kategori</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <!--begin::Card-->
          <div class="card">
            <div class="card-header">
              <h5 class="card-title"> Data Barang</h5>
            </div>

            <div class="card-body">
              <table class="table table-bordered table-striped">
                <thead class="table-primary text-center">
                  <tr style="background-color:aquamarine;">
                    <th style="width: 50px;">No.</th>
                    <th>Kode Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th style="width: 100px;">Opsi</th>
                  </tr>
                </thead>
                <tbody class="text-center align-middle">
                  <tr>
                    <td>1</td>
                    <td>KAT001</td>
                    <td>Elektronik</td>
                    <td>4.000.000</td>
                    <td>4.999.000</td>
                    <td>
                      <button class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>KOT32</td>
                    <td>PAKAIAN</td>
                    <td>190.000</td>
                    <td>190.999</td>
                    <td>
                      <button class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="card-footer text-end">
              <small>Data kategori sederhana</small>
            </div>
          </div>

          <!--end::Card-->

        </div>
      </div>
    </div>
  </div>
  <!--end::App Content-->

</main>

<?php include('templates/footer.php') ?>