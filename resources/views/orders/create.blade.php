<!DOCTYPE html>
<html>
<head>
    <title>Upload Pesanan Print</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h2>Form Pesanan Print</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email (opsional)</label>
            <input type="email" name="customer_email" class="form-control">
        </div>
        <div class="mb-3">
            <label>Upload File</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Layanan</label>
            <select name="service_type" class="form-control" required>
                <option value="print">Print</option>
                <option value="fotocopy">Fotocopy</option>
                <option value="foto">Foto</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Warna</label>
            <select name="color" class="form-control" required>
                <option value="bw">Hitam Putih</option>
                <option value="color">Warna</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Ukuran Kertas</label>
            <select name="paper_size" class="form-control" required>
                <option value="A4">A4</option>
                <option value="A3">A3</option>
                <option value="F4">F4</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Jumlah Copy</label>
            <input type="number" name="copies" class="form-control" value="1" min="1">
        </div>
        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
    </form>
</div>
</body>
</html>
