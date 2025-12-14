@extends('layouts.app')

@section('content')
  <h1>Articles</h1>

  @if (session('status'))
    <div style="background:#e6ffed;border:1px solid #86efac;padding:.5rem;margin-bottom:1rem;">
      {{ session('status') }}
    </div>
  @endif

     @if(auth()->check() && !auth()->user()->is_admin)
       <a href="{{ route('articles.create') }}"
          class="inline-flex items-center rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
           Ajouter un article
       </a>
     @endif


  <table style="width:100%;border-collapse:collapse;">
    <thead>
      <tr>
        <th style="border-bottom:1px solid #ccc;text-align:left;">Titre</th>
        <th style="border-bottom:1px solid #ccc;text-align:left;">Slug</th>
        <th style="border-bottom:1px solid #ccc;">Actions</th>
      </tr>
    </thead>
    <tbody>
         @forelse ($articles as $article)
    <tr>
        <td class="px-4 py-2">{{ $article->title }}</td>
        <td class="px-4 py-2">{{ $article->slug }}</td>
        <td class="px-4 py-2">
          @if(auth()->check())
            <!-- Bouton Modifier - visible uniquement pour l'auteur -->
            @if(auth()->user()->id === $article->user_id)
              <a href="{{ route('articles.edit', $article) }}" 
                 class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 mr-2">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
              </a>
            @endif

            <!-- Bouton Supprimer - visible pour l'admin ou l'auteur de l'article -->
            @if(auth()->user()->is_admin || auth()->user()->id === $article->user_id)
              <form action="{{ route('articles.destroy', $article) }}" 
                    method="POST" class="inline"
                    onsubmit="return confirm('Confirmer la suppression ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-md hover:bg-red-200">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                  Supprimer
                </button>
              </form>
            @else
              <span class="text-sm text-gray-500">
                Vous ne pouvez pas modifier ou supprimer cet article.
              </span>
            @endif
          @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="3" class="px-4 py-2 text-center">Aucun article trouvé.</td>
    </tr>
@endforelse
    </tbody>
  </table>

  <div style="margin-top:1rem;">
    {{ $articles->links() }}
  </div>
@endsection
