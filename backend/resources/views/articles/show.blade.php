<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-16">
        @if ($article->thumbnail)
            <img src="{{ $article->thumbnail }}" alt="" class="w-full h-64 object-cover rounded-2xl mb-8">
        @endif

        @if ($article->category)
            <p class="text-[10px] font-bold text-accent uppercase tracking-[0.2em] mb-3">{{ $article->category }}</p>
        @endif

        <h1 class="font-outfit text-3xl font-extrabold text-ui-text mb-3">{{ $article->title }}</h1>
        <p class="text-sm text-ui-muted mb-10 flex items-center gap-3">
            <span>{{ $article->author->name }} · {{ $article->created_at->format('d/m/Y') }}</span>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-ui-muted/80">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.5 12S5.5 5 12 5s9.5 7 9.5 7-3 7-9.5 7-9.5-7-9.5-7z" /><circle cx="12" cy="12" r="3" stroke-width="1.5" /></svg>
                {{ number_format($article->views) }}
            </span>
        </p>

        <div class="prose max-w-none text-ui-text">
            {!! $article->body !!}
        </div>

        @auth
            @if (auth()->id() === $article->author_id || auth()->user()->isAdmin())
                <div class="mt-10 pt-6 border-t border-ui-border flex gap-4">
                    <a href="{{ route('articles.edit', $article->slug) }}" class="text-sm font-bold text-accent">{{ app()->getLocale() === 'fr' ? 'Modifier' : 'Edit' }}</a>
                    <form method="POST" action="{{ route('articles.destroy', $article->id) }}" onsubmit="return confirm('{{ app()->getLocale() === 'fr' ? 'Supprimer cet article ?' : 'Delete this article?' }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-bold text-red-600">{{ app()->getLocale() === 'fr' ? 'Supprimer' : 'Delete' }}</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</x-app-layout>
