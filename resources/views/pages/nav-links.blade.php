@foreach ($links as $name => $label)
@if (Route::has('courtbook.' . $name))
<a
    href="{{ route('courtbook.' . $name) }}"
    class="{{ $name === 'courts' ? 'nav-courts-button' : '' }}"
    @if ($activePage===$name) aria-current="page" @endif>
    {{ __($label) }}
</a>
@endif
@endforeach
