<div class="language-switch" role="group" aria-label="{{ __('Language') }}">
    @foreach (['en' => 'English', 'ms' => 'Bahasa Melayu'] as $code => $name)
        <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}" lang="{{ $code }}" hreflang="{{ $code }}"
           aria-label="{{ $name }}" title="{{ $name }}" @if(app()->isLocale($code)) aria-current="true" @endif>{{ $code === 'en' ? 'EN' : 'BM' }}</a>
    @endforeach
</div>
