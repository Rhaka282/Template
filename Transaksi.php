<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Transaksi - Admin Panel</title>
  <style>
    /* Reset & basic */
    * {
      box-sizing: border-box;
    }

    body,
    html {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f9;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 220px;
      height: 100vh;
      background-color: #343a40;
      color: white;
      padding-top: 20px;
      display: flex;
      flex-direction: column;
    }

    .sidebar h1 {
      font-size: 22px;
      font-weight: bold;
      text-align: center;
      margin-bottom: 30px;
      user-select: none;
    }

    .sidebar nav ul {
      list-style: none;
      padding: 0;
      margin: 0;
      flex-grow: 1;
    }

    .sidebar nav ul li {
      padding: 12px 25px;
      cursor: pointer;
      user-select: none;
    }

    .sidebar nav ul li:hover,
    .sidebar nav ul li.active {
      background-color: #495057;
    }

    /* Main Content */
    .main-content {
      margin-left: 220px;
      padding: 30px;
    }

    /* Breadcrumb */
    .breadcrumb {
      font-size: 14px;
      color: #6c757d;
      margin-bottom: 20px;
      user-select: none;
    }

    .breadcrumb a {
      color: #007bff;
      text-decoration: none;
    }

    .breadcrumb a:hover {
      text-decoration: underline;
    }

    /* Container white box */
    .container {
      background: white;
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
      margin-top: 0;
      margin-bottom: 30px;
    }

    /* Form styles */
    .form-row {
      display: flex;
      gap: 15px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .form-group {
      flex: 1;
      min-width: 150px;
      display: flex;
      flex-direction: column;
    }

    label {
      font-weight: 600;
      margin-bottom: 6px;
      user-select: none;
    }

    input[type=text],
    input[type=number] {
      padding: 8px 12px;
      border: 1px solid #ced4da;
      border-radius: 5px;
      font-size: 14px;
      outline: none;
      user-select: text;
    }

    input[disabled] {
      background-color: #e9ecef;
      cursor: not-allowed;
    }

    /* Total besar di header */
    .total-header {
      flex: 1;
      font-weight: 700;
      font-size: 26px;
      text-align: right;
      color: #212529;
      user-select: none;
      min-width: 150px;
    }

    /* Tombol Tambah */
    .btn-primary {
      background-color: #6C63FF;
      color: white;
      border: none;
      padding: 12px;
      font-weight: 700;
      border-radius: 6px;
      cursor: default;
      width: 100%;
      user-select: none;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #5848c2;
    }

    hr {
      border: none;
      border-top: 1px solid #dee2e6;
      margin: 25px 0;
      user-select: none;
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      user-select: none;
    }

    table thead tr {
      background-color: #e9ecef;
    }

    th,
    td {
      border: 1px solid #dee2e6;
      padding: 12px;
      text-align: center;
      font-size: 14px;
      color: #495057;
    }

    /* Tombol Edit dan Hapus */
    .btn-edit {
      background-color: blue;
      border: none;
      color: white;
      padding: 6px 14px;
      margin-right: 6px;
      border-radius: 4px;
      cursor: default;
      user-select: none;
      font-weight: 600;
      font-size: 13px;
    }

    .btn-hapus {
      background-color: red;
      border: none;
      color: white;
      padding: 6px 14px;
      border-radius: 4px;
      cursor: default;
      user-select: none;
      font-weight: 600;
      font-size: 13px;
    }

    /* Keterangan input */
    .keterangan-group {
      margin-top: 20px;
      user-select: none;
    }

    .keterangan-group label {
      font-weight: 600;
      margin-bottom: 6px;
      display: block;
    }

    .keterangan-group input[type=text] {
      width: 100%;
      padding: 10px 12px;
      border-radius: 5px;
      border: 1px solid #ced4da;
      font-size: 14px;
      user-select: text;
    }

    /* Tombol Simpan */
    .btn-danger {
      margin-top: 20px;
      background-color: red;
      color: white;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 6px;
      font-weight: 700;
      cursor: default;
      user-select: none;
      font-size: 16px;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h1>AdminLTE 4</h1>
    <nav>
      <ul>
        <li>Dashboard</li>
        <li>User</li>
        <li>Master Data</li>
        <li class="active">Transaksi</li>
        <li>Laporan</li>
      </ul>
    </nav>
  </div>

  <div class="main-content">
    <div class="breadcrumb">
      <a href="#">Home</a> / <span>Transaksi</span>
    </div>

    <div class="container">
      <h2>Data Transaksi</h2>

      <div class="form-row">
        <div class="form-group" style="max-width: 150px;">
          <label>No. Nota:</label>
          <input type="text" value="001" readonly>
        </div>
        <div class="form-group" style="max-width: 200px;">
          <label>Tanggal Barang:</label>
          <input type="text" placeholder="mm/dd/yyyy" readonly>
        </div>
        <div class="total-header">
          Rp. 0
        </div>
      </div>

      <hr>

      <div class="form-row">
        <div class="form-group" style="max-width: 130px;">
          <label>Kode:</label>
          <input type="text" value="BRG001" readonly>
        </div>
        <div class="form-group" style="min-width: 150px;">
          <label>Nama Barang:</label>
          <input type="text" placeholder="" readonly>
        </div>
        <div class="form-group" style="max-width: 130px;">
          <label>Harga Barang:</label>
          <input type="text" placeholder="" readonly>
        </div>
        <div class="form-group" style="max-width: 150px;">
          <label>Jumlah Pembelian:</label>
          <input type="text" placeholder="" readonly>
        </div>
        <div class="form-group" style="max-width: 150px;">
          <label>Total:</label>
          <input type="text" value="Auto" disabled>
        </div>
      </div>

      <button class="btn-primary">Tambahkan</button>

      <h3 style="margin-top: 40px;">Daftar Barang</h3>

      <table>
        <thead>
          <tr>
            <th>No. Nota</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Harga Barang</th>
            <th>Jumlah Pembelian</th>
            <th>Total</th>
            <th>Opsi</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>001</td>
            <td>BRG001</td>
            <td>Kulkas</td>
            <td>3.299.999</td>
            <td>10</td>
            <td>32.999.990</td>
            <td>
              <button class="btn-edit">Edit</button>
              <button class="btn-hapus">Hapus</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="keterangan-group">
        <label>Keterangan:</label>
        <input type="text" placeholder="Tambah Keterangan" readonly>
      </div>

      <button class="btn-danger">Simpan</button>
    </div>
  </div>

  </b