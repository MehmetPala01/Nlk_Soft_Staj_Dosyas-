<x-layout>

<h1>Register</h1>

<form method="POST" action="{{ route('register.process') }}">
    @csrf
    
    <label for="name">Name</label>
    <input type="text" name = "name" id="name" >

    @error('name')
        <span role="alert">{{ $message }} </span>
    @enderror

    <label for="email">Email</label>
    <input type="email" name="email">

    @error('email')
        <span role="alert">{{ $message}}  </span>
    @enderror

    <label for="password">Şifre</label>
    <input type="password" name="password">

    @error('password')
        <span role="alert"> {{ $message }}</span>
    @enderror
        
    
    <label for="password_confirmation">Şifre Tekrar</label>
    <input type = "password" name="password_confirmation">

    <div>
        <button type= "sumbit">Register</button>
    </div>
</form>


</x-layout> 