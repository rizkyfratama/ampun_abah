<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Pesanan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h2>Daftar Pesanan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Layanan</th>
                <th>Warna</th>
                <th>Kertas</th>
                <th>Copy</th>
                <th>Status</th>
                <th>File</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->customer_email }}</td>
                <td>{{ $order->service_type }}</td>
                <td>{{ $order->color }}</td>
                <td>{{ $order->paper_size }}</td>
                <td>{{ $order->copies }}</td>
                <td>{{ $order->status }}</td>
                <td><a href="{{ route('orders.download', $order->id) }}" class="btn btn-sm btn-info">Download</a></td>
                <td>
                    <form method="POST" action="{{ route('orders.updateStatus', $order->id) }}">
                        @csrf
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="pending" @selected($order->status=='pending')>Pending</option>
                            <option value="processing" @selected($order->status=='processing')>Processing</option>
                            <option value="done" @selected($order->status=='done')>Done</option>
                        </select>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
