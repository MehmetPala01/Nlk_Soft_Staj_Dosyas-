<x-layout>
    <h1>Ürün Kayıt</h1>
    <form method="POST" action="{{ route('product') }}">
        @csrf
        <label for="urunName">Ürün Adı</label>
        <input type="text" name="urunName">

        <label for="urunFiyat">Ürün Fiyatı</label>
        <input type="number" name="urunFiyat" step="0.01">

        <label for="urunAdet">Ürün Adet</label>
        <input type="number" name="urunAdet">

        <label for="urunDetay">Ürün Detayı</label>
        <input type="text" name="urunDetay">

        <button type="submit">Ürün Kaydet</button>
    </form>

    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ürün Adı</th>
                <th>Fiyat</th>
                <th>Adet</th>
                <th>Detay</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->urunName }}</td>
                    <td>{{ $product->urunFiyat }}</td>
                    <td>{{ $product->urunAdet }}</td>
                    <td>{{ $product->urunDetay }}</td>
                    <td>
                        <form style="display:inline" method="POST" action="{{ route('product.delete') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $product->id }}">
                            <button type="submit">Sil</button>
                        </form>
                        <a href="{{ route('product.edit', $product->id) }}">
                            <button type="button">Düzenle</button>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Kayıtlı ürün yok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layout>
