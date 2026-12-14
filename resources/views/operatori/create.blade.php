@extends('layouts.app')

@section('title', 'Adaugă Operator – VOLTA')

@section('content')
<div class="record-editor">
  <header class="page-heading">
    <a href="{{ route('operatori') }}">← Înapoi la operatori</a>
    <h1>Adaugă operator</h1>
  </header>

  @if($errors->any())
  <div style="background: #F87171; color: #fff; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
    <ul style="margin: 0; padding-left: 20px;">
      @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <div class="operator-card">
    <form action="{{ route('operatori.store') }}" method="POST">
      @csrf

      <div class="record-fields">
        <div>
          <label for="nume">Nume și prenume *</label>
          <input type="text" name="nume" id="nume" value="{{ old('nume') }}" required
                 placeholder="Ex: Ion Popescu">
        </div>

        <div>
          <label for="data_angajare">Data angajării *</label>
          <input type="date" name="data_angajare" id="data_angajare" value="{{ old('data_angajare') }}" required>
        </div>
      </div>

      <div class="record-actions">
        <button type="submit" class="btn">
          Salvează Operator
        </button>
        <a href="{{ route('operatori') }}" class="btn secondary">
          Anulează
        </a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ url('css/operatori.css') }}">
@endpush

