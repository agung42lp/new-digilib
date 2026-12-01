<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 30px; border: 2px solid #0a7f8c; border-radius: 12px; }
        h4 { color: #0a7f8c; text-align: center; }
        table { width: 100%; margin-top: 20px; }
        td { padding: 6px 0; }
        td:first-child { color: #666; width: 40%; }
        td:last-child { font-weight: bold; }
        .status { background: #0a7f8c; color: #fff; padding: 6px 16px; border-radius: 20px; display: inline-block; margin-top: 10px; }
        .footer { text-align: center; margin-top: 20px; color: #999; font-size: .8rem; }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>
    
    <h4>Bukti Peminjaman Buku</h4>
    <h6 style="text-align:center;color:#666">Perpustakaan Digital</h6>
    <hr>
    <table>
        <tr><td>Nama Peminjam</td><td>{{ $borrowing->user->name }}</td></tr>
        <tr><td>Judul Buku</td><td>{{ $borrowing->book->title }}</td></tr>
        <tr><td>Penulis</td><td>{{ $borrowing->book->author }}</td></tr>
        <tr><td>Penerbit</td><td>{{ $borrowing->book->publisher }}</td></tr>
        <tr><td>Tanggal Pinjam</td><td>{{ $borrowing->borrow_date->translatedFormat('d M Y') }}</td></tr>
        <tr><td>Tanggal Kembali</td><td>{{ $borrowing->return_date->translatedFormat('d M Y') }}</td></tr>
        <tr><td>Kondisi Buku</td><td>{{ str_replace('_',' ', ucfirst($borrowing->condition)) }}</td></tr>
    </table>
    <div style="text-align:center;margin-top:16px">
        <span class="status">{{ $borrowing->status_label }}</span>
    </div>
    <div class="footer">Dicetak: {{ now()->translatedFormat('d M Y H:i') }}</div>
    <div style="text-align:center;margin-top:16px">
        <button class="btn-print" onclick="window.print()" style="background:#0a7f8c;color:#fff;border:none;padding:8px 24px;border-radius:6px;cursor:pointer">Cetak</button>
    </div>
</body>
</html>
