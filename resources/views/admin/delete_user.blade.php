@extends('layouts.layout2')

@section('content')
<style>
    h2::after {
        content: '';
        display: block;
        margin: 10px auto;
        width: 80px;
        height: 4px;
        background: #28a745;
        border-radius: 2px;
    }

    /* Gaya untuk jadual dengan scrolling */
    .table-container {
        max-height: 300px; /* Tinggi maksimum jadual */
        overflow-y: auto; /* Aktifkan tatalan menegak */
        border: 1px solid #ddd; /* Sempadan untuk jadual */
        border-radius: 8px; /* Sudut jadual bulat */
    }

    .table thead {
        background-color: #003366;
        color: white;
        text-align: center;
        position: sticky; /* Header tetap */
        top: 0; /* Kekalkan di atas */
        z-index: 1;
    }

    .table thead th {
        padding: 10px;
        font-size: 16px;
    }

    .table tbody td {
        padding: 8px;
        text-align: center;
    }

    .table tbody tr:hover {
        background-color: #f2f2f2;
    }
</style>
<div class="container" style="max-width: 900px; margin: 50px auto; background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);">
    <h2 style="text-align: center; color: #003366; margin-bottom: 30px; font-size: 28px; font-weight: bold;">
        <i class="fas fa-user-times" style="color: #003366; margin-right: 10px;"></i> Padam Pengguna
    </h2>

    {{-- Paparan mesej kejayaan --}}
    @if (session('message'))
        <div class="alert alert-success" style="padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: bold;">
            {{ session('message') }}
        </div>
    @endif

    {{-- Paparan mesej kesalahan --}}
    @if (session('error'))
        <div class="alert alert-danger" style="padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: bold;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Paparan senarai kesalahan validasi --}}
    @if ($errors->any())
        <div class="alert alert-warning" style="padding: 15px; margin-bottom: 20px; border-radius: 5px;">
            <ul style="margin: 0; padding-left: 20px; list-style-type: disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Borang untuk memadam pengguna --}}
    <form method="POST" action="{{ route('delete.user') }}" style="margin-top: 20px;">
        @csrf
        <div class="form-group" style="margin-bottom: 20px;">
            <label for="no_kad_pengenalan" style="font-weight: bold; color: #003366;">No Kad Pengenalan:</label>
            <input type="text" id="no_kad_pengenalan" name="no_kad_pengenalan" placeholder="Masukkan No Kad Pengenalan"
                style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;" required>
        </div>

        <div class="form-group" style="text-align: center;">
            <button type="submit" onclick="return confirmDelete()" style="background-color: #003366; color: white; font-size: 18px; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; transition: all 0.3s;">
                <i class="fas fa-trash-alt" style="margin-right: 8px;"></i> Padam Pengguna
            </button>
        </div>
        </form>

        <script>
            function confirmDelete() {
                // Paparkan popup pengesahan
                return confirm('Adakah anda pasti mahu memadam pengguna ini? Tindakan ini tidak boleh dikembalikan.');
            }
        </script>


    {{-- Jadual Senarai Pengguna --}}
    <center>
        <h2 style="color: #003366; margin-top: 40px; margin-bottom: 20px; text-align: center; font-size: 24px;">Senarai Pengguna</h2>
        <div class="table-container">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Bil</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No Kad Pengenalan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->no_kad_pengenalan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; font-weight: bold; color: red;">Tiada pengguna yang tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </center>
</div>
@endsection
