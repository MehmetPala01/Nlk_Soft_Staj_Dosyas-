<x-layout>

<h1>Hoş Geldiniz</h1>

<div>
    @auth
        Merhaba {{ Auth::user()->name }}.
        <h4>Başarıyla Giriş Yaptınız</h4>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Çıkış Yap</a>

        <form id="logout-form"
            action="{{ route('logout') }}"
            method="POST"
            style="display= none;">
            @csrf
        </form>
        <a href="{{ route('product') }}">Ürünler</a>
    @else
    <a href="{{ route('register') }}">Kayıt Ol</a>
    <a href="{{ route('login') }}">Giriş Yap</a>
    @endauth
</div>

</x-layout>