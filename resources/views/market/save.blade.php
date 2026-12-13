@php($isSaved = in_array($listing->id, $savedIds ?? [], true))
@auth
    <form method="post" action="{{ route('listings.save', $listing) }}" @class(['save-float' => $compact])>
        @csrf
        @method($isSaved ? 'DELETE' : 'PUT')
        <button type="submit" @class(['save-icon' => $compact, 'btn btn-outline-gold' => !$compact, 'saved' => $isSaved]) aria-pressed="{{ $isSaved ? 'true' : 'false' }}" aria-label="{{ $isSaved ? 'Bỏ lưu tin' : 'Lưu tin' }}">
            <x-icon name="heart" /> @unless($compact) {{ $isSaved ? 'Đã lưu tin' : 'Lưu tin' }} @endunless
        </button>
    </form>
@else
    <a @class(['save-float save-icon' => $compact, 'btn btn-outline-gold' => !$compact]) href="{{ route('listings.intent', [$listing, 'luu']) }}" aria-label="Đăng nhập để lưu tin"><x-icon name="heart" /> @unless($compact) Lưu tin @endunless</a>
@endauth
