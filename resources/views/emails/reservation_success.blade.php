<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reservasi Berhasil</title>
</head>
<body>
    <h1>Halo, {{ $costumer->nama }}!</h1>
    <p>Terima kasih telah melakukan reservasi di SOLO MOTOR. Reservasi Anda telah berhasil.</p>
    <p>Detail Reservasi:</p>
    <ul>
        <li>NIP: {{ $costumer->nip }}</li>
        @if($costumer->motor)
            <li>Plat Nomor: {{ $costumer->motor->plat_nomor }}</li>
            <li>Tipe Motor: {{ $costumer->motor->tipe_motor }}</li>
            <li>Merek Motor: {{ $costumer->motor->merek_motor }}</li>
            <li>Keluhan: {{ $costumer->motor->keluhan }}</li>
            <li>Tahun Motor: {{ $costumer->motor->tahun_motor }}</li>
        @else
            <li>Motor tidak ditemukan.</li>
        @endif
    </ul>
    <p>Kami akan segera menghubungi Anda untuk proses selanjutnya.</p>
    <p>Salam,<br>Tim SOLO MOTOR</p>
</body>
</html>
