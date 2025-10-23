@extends('layouts.layout')
@section('content')

<div class="container">
    <h3>Edit {{ ucfirst($field) }}</h3>

    <form action="{{ route('pengguna.update', $userProfile->no_kad_pengenalan) }}" method="POST">
        @csrf
        @method('put')
        <input type="hidden" name="field" value="{{ $field }}">

        @if ($field === 'status_perkahwinan')
            <div class="form-group">
                <label for="status_perkahwinan">Status Perkahwinan</label>
                <select name="status_perkahwinan" id="status_perkahwinan" class="form-control" required>

                    <option value="Bujang" {{ $userProfile->status_perkahwinan == 'Bujang' ? 'selected' : '' }}>Bujang</option>
                    <option value="Berkahwin" {{ $userProfile->status_perkahwinan == 'Berkahwin' ? 'selected' : '' }}>Berkahwin</option>
                    <option value="Duda" {{ $userProfile->status_perkahwinan == 'Duda' ? 'selected' : '' }}>Duda</option>
                    <option value="Janda" {{ $userProfile->status_perkahwinan == 'Janda' ? 'selected' : '' }}>Janda</option>

                </select>
            </div>
        @else
            <div class="form-group">
                <label for="{{ $field }}">{{ ucfirst($field) }}</label>
                <input type="text" name="{{ $field }}" value="{{ $userProfile->$field }}" class="form-control" required>
            </div>
        @endif

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

@endsection
