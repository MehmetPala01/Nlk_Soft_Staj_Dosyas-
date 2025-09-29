<x-layout>

    <h1>Login</h1>
    <form method="post" action="{{ route('login.process') }}">
        @csrf
        <label for="email" >Email</label>
        <input type= "email" name="email" value="{{ old('email') }}">

        <label for="password">Sifre</label>
        <input type ="password" name="password">

        <div>
            <button type="submit" >Giriş Yap</button>
        </div>

</x-layout>