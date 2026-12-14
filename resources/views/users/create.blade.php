@extends('layouts.app')

@section('title', 'Adaugă Utilizator – VOLTA')

@section('content')
<div class="record-editor">
  <header class="page-heading">
    <a href="{{ route('users.index') }}">← Înapoi la utilizatori</a>
    <h1>Adaugă utilizator</h1>
  </header>

  @if($errors->any())
  <div style="background: linear-gradient(135deg, #EF4444 0%, #F87171 100%); color: #FFFFFF; padding: 16px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);">
    <div style="display: flex; align-items: center; margin-bottom: 12px;">
      <i class="fas fa-exclamation-circle" style="margin-right: 8px; font-size: 20px;"></i>
      <strong>Erori de validare:</strong>
    </div>
    <ul style="margin: 0; padding-left: 28px; list-style: disc;">
      @foreach($errors->all() as $error)
      <li style="margin-bottom: 4px;">{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <div class="operator-card">
    <form action="{{ route('users.store') }}" method="POST">
      @csrf

      <div class="record-fields">
        <div>
          <label for="username">
            <i class="fas fa-user" style="margin-right: 6px;"></i>Nume de utilizator *
          </label>
          <input type="text" name="username" id="username" value="{{ old('username') }}" required
                 placeholder="Introdu numele de utilizator">
        </div>

        <div>
          <label for="name">
            <i class="fas fa-id-card" style="margin-right: 6px;"></i>Nume afișat
          </label>
          <input type="text" name="name" id="name" value="{{ old('name') }}"
                 placeholder="Nume afișat">
        </div>
        <div>
          <label for="full_name">
            <i class="fas fa-user-check" style="margin-right: 6px;"></i>Nume complet
          </label>
          <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}"
                 placeholder="Nume complet folosit pentru profil">
        </div>

        <div>
          <label for="email">
            <i class="fas fa-envelope" style="margin-right: 6px;"></i>Email
          </label>
          <input type="email" name="email" id="email" value="{{ old('email') }}"
                 placeholder="exemplu@email.com">
        </div>

        <div>
          <label for="role">
            <i class="fas fa-shield-alt" style="margin-right: 6px;"></i>Rol
          </label>
          <select name="role" id="role">
            <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="dev" {{ old('role') === 'dev' ? 'selected' : '' }}>Dev</option>
            <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>Operator</option>
          </select>
        </div>

        <div id="operator-nume-wrap" style="display: none;">
          <label for="operator_nume">
            <i class="fas fa-user-tag" style="margin-right: 6px;"></i>Nume operator *
          </label>
          <input type="text" name="operator_nume" id="operator_nume" value="{{ old('operator_nume') }}"
                 placeholder="Numele asociat utilizatorului">
          <p style="color: #9CA3AF; font-size: 12px; margin-top: 6px; margin-bottom: 0;">
            <i class="fas fa-info-circle" style="margin-right: 4px;"></i>Trebuie să coincidă cu numele operatorului asociat contului.
          </p>
        </div>

        <div>
          <label for="password">
            <i class="fas fa-lock" style="margin-right: 6px;"></i>Parolă *
          </label>
          <input type="password" name="password" id="password" required
                 placeholder="Minim 6 caractere">
        </div>

        <div>
          <label for="password_confirmation">
            <i class="fas fa-lock" style="margin-right: 6px;"></i>Confirmă parola *
          </label>
          <input type="password" name="password_confirmation" id="password_confirmation" required
                 placeholder="Reintroduceți parola">
        </div>
      </div>

      <div class="record-actions">
        <button type="submit" class="btn">
          <i class="fas fa-save"></i> Salvează Utilizator
        </button>
        <a href="{{ route('users.index') }}" class="btn secondary">
          <i class="fas fa-times"></i> Anulează
        </a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ url('css/operatori.css') }}">
<script>
document.addEventListener('DOMContentLoaded', function() {
  var role = document.getElementById('role');
  var wrap = document.getElementById('operator-nume-wrap');
  if (!role || !wrap) return;
  function toggle() {
    var v = (role.value || '').toLowerCase();
    wrap.style.display = (v === 'operator' || v === 'operatori') ? '' : 'none';
    wrap.querySelector('input').required = (v === 'operator' || v === 'operatori');
  }
  role.addEventListener('change', toggle);
  toggle();
});
</script>
@endpush
