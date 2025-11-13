@if ($errors->any())
  <div class="bg-red-50 border border-red-200 p-3 rounded mb-4">
    <strong>Veuillez corriger les erreurs suivantes :</strong>
    <ul class="list-disc ml-6">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('articles.store') }}">
  @csrf

  <label for="title">Titre</label>
  <input id="title" name="title" type="text" value="{{ old('title') }}">
  @error('title')
    <div class="text-red-600 text-sm">{{ $message }}</div>
  @enderror

  <label for="slug">Slug</label>
  <input id="slug" name="slug" type="text" value="{{ old('slug') }}">
  @error('slug')
    <div class="text-red-600 text-sm">{{ $message }}</div>
  @enderror

  <label for="content">Contenu</label>
  <textarea id="content" name="content">{{ old('content') }}</textarea>
  @error('content')
    <div class="text-red-600 text-sm">{{ $message }}</div>
  @enderror

  <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded mt-3">
    Enregistrer
  </button>
</form>
