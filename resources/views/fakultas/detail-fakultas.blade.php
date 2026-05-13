<x-layout>
    <h1>Detail Fakultas</h1>
    <table class="table">
        <tbody>
            <tr>
                <td> Nama Fakultas </td>
                <td>:</td>
                <td>{{$fakultas ->nama_fakultas}}</td>
            </tr>
            <tr>
                <td>Nama Dekan </td>
                <td>:</td>
                <td>{{$fakultas->nama_dekan}}</td>
            </tr>
    nama Dekan:{{  $fakultas->nama_dekan ?? '-' }}
    nama fakultas :{{ $fakultas->nama_fakultas ?? '-' }}
        </tbody>
    </table>
</x-layout>
