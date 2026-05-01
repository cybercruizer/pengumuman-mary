<!DOCTYPE html>
<html>

<head>
    <title>Surat Kelulusan</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding: 40px;
        }

        .kop {
            font-size: 20px;
            font-weight: bold;
        }

        .subkop {
            font-size: 14px;
            margin-top: 5px;
        }

        .line {
            border-top: 2px solid black;
            margin: 20px 0;
        }

        .content {
            text-align: left;
            margin: 0 auto;
            width: 80%;
            line-height: 1.8;
        }

        .status {
            font-size: 28px;
            font-weight: bold;
            margin: 30px 0;
        }

        .lulus {
            color: green;
        }

        .tidak {
            color: red;
        }
    </style>
</head>

<body>
    <div class="kop">SURAT KETERANGAN KELULUSAN<br>SMK NEGERI 1 CONTOH</div>
    <div class="subkop">Tahun Ajaran {{ $student->academicYear->name ?? '-' }}</div>
    <div class="line"></div>

    <div class="content">
        <p>Kepala Sekolah menerangkan dengan sesungguhnya bahwa:</p>
        <table>
            <tr>
                <td width="150">Nama</td>
                <td>: {{ $student->name }}</td>
            </tr>
            <tr>
                <td>NIS</td>
                <td>: {{ $student->nis }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>: {{ $student->schoolClass->nama_kelas ?? '-' }}</td>
            </tr>
            <tr>
                <td>Program Keahlian</td>
                <td>: {{ $student->major->nama_jurusan ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td>: {{ \Carbon\Carbon::parse($student->dob)->format('d-m-Y') }}</td>
            </tr>
        </table>

        <p>Berdasarkan kriteria kelulusan tahun ajaran {{ $student->academicYear->name ?? '-' }}, siswa tersebut
            dinyatakan:</p>
    </div>

    <div class="status {{ $student->status == 'LULUS' ? 'lulus' : 'tidak' }}">
        "{{ $student->status }}"
    </div>

    <div class="content" style="text-align: right; margin-top: 50px;">
        Jakarta, {{ date('d M Y') }}<br><br><br>
        <b>Kepala Sekolah</b>
    </div>
</body>

</html>