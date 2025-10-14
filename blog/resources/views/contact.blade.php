@extends('layouts.app')

@section('content')
  <div class="card">
    <h2>{{ $title }}</h2>
    <p>N’hésite pas à nous contacter via le formulaire ci-dessous :</p>

    <form action="#" method="POST">
      @csrf
      <div style="margin-bottom:10px;">
        <label for="nom">Nom :</label><br>
        <input type="text" name="nom" id="nom" required style="width:100%;padding:8px;">
      </div>

      <div style="margin-bottom:10px;">
        <label for="email">Email :</label><br>
        <input type="email" name="email" id="email" required style="width:100%;padding:8px;">
      </div>

      <div style="margin-bottom:10px;">
        <label for="message">Message :</label><br>
        <textarea name="message" id="message" rows="4" required style="width:100%;padding:8px;"></textarea>
      </div>

      <button type="submit" style="padding:8px 16px;border:none;background:#007bff;color:white;border-radius:6px;">
        Envoyer
      </button>
    </form>
  </div>
@endsection
