<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white shadow-lg rounded-xl p-6 w-full max-w-6xl">
            <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">
                Data Mahasiswa
            </h2>
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-blue-500 text-white">
                        <tr>
                            <th class="py-3 px-4 text-left">NIM</th>
                            <th class="py-3 px-4 text-left">Nama</th>
                            <th class="py-3 px-4 text-left">Tempat Lahir</th>
                            <th class="py-3 px-4 text-left">Tanggal Lahir</th>
                            <th class="py-3 px-4 text-left">Jenis Kelamin</th>
                            <th class="py-3 px-4 text-left">Prodi</th>
                            <th class="py-3 px-4 text-left">Fakultas</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        @foreach($mahasiswa as $mhs)
                        <tr class="border-b hover:bg-gray-100 transition">
                            <td class="py-3 px-4">{{ $mhs['nim'] }}</td>
                            <td class="py-3 px-4">{{ $mhs['nama'] }}</td>
                            <td class="py-3 px-4">{{ $mhs['tempat_lahir'] }}</td>
                            <td class="py-3 px-4">{{ $mhs['tgl_lahir'] }}</td>
                            <td class="py-3 px-4">{{ $mhs['jenis_kelamin'] }}</td>
                            <td class="py-3 px-4">{{ $mhs['prodi'] }}</td>
                            <td class="py-3 px-4">{{ $mhs['fakultas'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>