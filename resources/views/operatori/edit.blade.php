@extends('layouts.app')

@section('title', 'Editează Operator – VOLTA')

@section('content')
<div class="record-editor">
  <header class="page-heading">
    <a href="{{ route('operatori') }}">← Înapoi la operatori</a>
    <h1>Editează operator</h1>
    <p>{{ $operator->nume }}</p>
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
    <form action="{{ route('operatori.update', $operator->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="record-fields">
        <div>
          <label for="nume">Nume *</label>
          <input type="text" name="nume" id="nume" value="{{ old('nume', $operator->nume) }}" required>
        </div>

        <div>
          <label for="email">Email</label>
          <input type="email" name="email" id="email" value="{{ old('email', $operator->email) }}">
        </div>

        <div>
          <label for="telefon">Telefon</label>
          <input type="text" name="telefon" id="telefon" value="{{ old('telefon', $operator->telefon) }}">
        </div>

        <div>
          <label for="data_angajare">Data angajării</label>
          <input type="date" name="data_angajare" id="data_angajare" value="{{ old('data_angajare', $operator->data_angajare ? $operator->data_angajare->format('Y-m-d') : '') }}">
        </div>

        <div>
          <label for="departament">Departament</label>
          <input type="text" name="departament" id="departament" value="{{ old('departament', $operator->departament) }}">
        </div>

        <div>
          <label for="functie">Funcție</label>
          <input type="text" name="functie" id="functie" value="{{ old('functie', $operator->functie) }}">
        </div>
      </div>

      <div style="margin-bottom: 20px;">
        <label for="adresa">Adresă</label>
        <textarea id="adresa" name="adresa" rows="3">{{ old('adresa', $operator->adresa) }}</textarea>
      </div>

      <div style="margin-bottom: 20px;">
        <label style="display: flex; align-items: center; color: var(--text-primary); cursor: pointer;">
          <input type="checkbox" name="activ" value="1" {{ old('activ', $operator->activ) ? 'checked' : '' }}
                 style="margin-right: 10px; width: 20px; height: 20px;">
          <span>Operator Activ</span>
        </label>
      </div>

      <div class="record-actions">
        <button type="submit" class="btn">
          Actualizează Operator
        </button>
        <a href="{{ route('operatori.show', $operator->id) }}" class="btn secondary">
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

