<h1>Referensi Buku Akademik</h1>

<p>Total data: {{ $totalBuku }}</p>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun Terbit</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($daftarBuku as $buku)
            <tr>
                <td>{{ $buku['title'] ?? '-' }}</td>
                <td>{{ isset($buku['author_name']) ? implode(', ', $buku['author_name']) : '-' }}</td>
                <td>{{ $buku['first_publish_year'] ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>