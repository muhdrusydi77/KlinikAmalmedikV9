@extends('layouts.layout')

@section('content')
<div class="container mb-4" style="width: 100%;">
    <div class="card shadow-sm border-0" style="background-color: #F8F9FA; border-radius: 8px;">
        <div class="card-header bg-primary text-white text-center" style="border-radius: 8px 8px 0 0;">
            <h4 class="mb-0" style="font-weight: bold;">Profil Pengguna</h4>
        </div>
        <div class="card-body px-4 py-3">
            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">Nama:</div>
                <div class="col-8 data-box">{{ $userProfile->name }}</div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">No K/P:</div>
                <div class="col-8 data-box">{{ $userProfile->no_kad_pengenalan }}</div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">Umur:</div>
                <div class="col-8 data-box">{{ $userProfile->umur }}</div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">Jantina:</div>
                <div class="col-8 data-box">{{ $userProfile->jantina }}</div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">No Tel:</div>
                <div class="col-8 data-box">{{ $userProfile->no_telefon }}</div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">Alamat:</div>
                <div class="col-8 d-flex">
                    <div class="flex-grow-1 data-box">{{ $userProfile->alamat }}</div>
                    <a href="{{ route('pengguna.edit', ['no_kad_pengenalan' => $userProfile->no_kad_pengenalan, 'field' => 'alamat']) }}"
                       class="btn btn-sm btn-outline-primary ml-2">Edit</a>
                </div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">Status Perkahwinan:</div>
                <div class="col-8 d-flex">
                    <div class="flex-grow-1 data-box">{{ $userProfile->status_perkahwinan }}</div>
                    <a href="{{ route('pengguna.edit', ['no_kad_pengenalan' => $userProfile->no_kad_pengenalan, 'field' => 'status_perkahwinan']) }}"
                       class="btn btn-sm btn-outline-primary ml-2">Edit</a>
                </div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">Warganegara:</div>
                <div class="col-8 data-box">{{ $userProfile->warganegara }}</div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">Bangsa:</div>
                <div class="col-8 data-box">{{ $userProfile->bangsa }}</div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-4 font-weight-bold text-secondary">Email:</div>
                <div class="col-8 data-box">{{ $userProfile->email }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .card-header {
        background-color: #007BFF;
        color: #fff;
        font-size: 1.25rem;
        font-weight: bold;
    }
    .row {
        margin-bottom: 10px;
    }
    .data-box {
        background-color: #f8f9fa;
        border: 1px solid #000; /* Border hitam */
        border-radius: 5px;
        padding: 8px 10px;
        font-size: 14px;
    }
    .btn-outline-primary {
        padding: 4px 10px;
        font-size: 13px;
        transition: background-color 0.3s, color 0.3s;
    }
    .btn-outline-primary:hover {
        background-color: #007BFF;
        color: #fff;
    }
</style>
@endpush
