<?php include('templates/header.php') ?>

<!--begin::App Main-->
<main class="app-main">

  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Stock Data</h3>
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
              <h5 class="card-title">Stock Data</h5>
            </div>

            <div class="card-body">
              <table class="table table-bordered table-striped">
                <thead class="table-primary text-center">
                  <tr>
                    <th style="width: 50px;">No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Stock Barang</th>
                    <th>Harga Beli</th>
                    <th>Terjual</th>
                  </tr>
                </thead>
                <tbody class="text-center align-middle">
                  <tr>
                    <td>1</td>
                    <td>OFJ90</td>
                    <td>Kulkas</td>
                    <td>568</td>
                    <td>4.999.999</td>
                    <td>543</td>
                    <td>

                    </td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>UJC93</td>
                    <td>Batik</td>
                    <td>4378</td>
                    <td>199.999</td>
                    <td>4290</td>
                    <td>

                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="card-body">
              <table class="table table-bordered table-striped">
                <thead class="table-primary text-center">
                  <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                  </tr>
                </thead>
                <tbody class="text-center align-middle">
                  <tr>
                    <td>MUJAER</td>
                    <td>MUJAERAH@GMAIL.COM</td>
                    <td>Batik</td>
                    <td>543</td>
                    <td>

                    </td>
                  </tr>
                </tbody>
              </table>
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