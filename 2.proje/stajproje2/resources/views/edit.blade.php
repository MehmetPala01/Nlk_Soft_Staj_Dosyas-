<x-layout>
    <h1>Ürün Düzenle</h1>
    <form method="POST" action="{{ route('product.update', $product->id) }}">
        @csrf
        @method('PUT')
        <label for="urunName">Ürün Adı</label>
        <input type="text" name="urunName" value="{{ $product->urunName }}" required>

        <label for="urunFiyat">Ürün Fiyatı</label>
        <input type="number" name="urunFiyat" step="0.01" value="{{ $product->urunFiyat }}" required>

        <label for="urunAdet">Ürün Adet</label>
        <input type="number" name="urunAdet" value="{{ $product->urunAdet }}" required>

        <label for="urunDetay">Ürün Detayı</label>
        <input type="text" name="urunDetay" value="{{ $product->urunDetay }}">

        <button type="submit">Güncelle</button>
    </form>
</x-layout>
