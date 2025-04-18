{{--  @extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Mahsulotni tahrirlash</h1>

        <form id="edit-product-form" action="{{ route('admin.products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- UPDATE metodi uchun -->

            <div class="form-group">
                <label for="name">Mahsulot nomi</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="form-group">
                <label for="unit">O'lchov birligi:</label>
                <select name="unit" id="unit" class="form-control" required>
                    <option value="dona" {{ $product->unit == 'dona' ? 'selected' : '' }}>Dona</option>
                    <option value="kg" {{ $product->unit == 'kg' ? 'selected' : '' }}>Kg</option>
                </select>
            </div>
            <div class="form-group">
                <label for="price">Narxi</label>
                <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>

            <div class="form-group">
                <label for="product_type">Mahsulot turi</label>
                <select name="product_type" id="product_type" class="form-control" required>
                    <option value="Ichimliklar" {{ $product->product_type == 'Ichimliklar' ? 'selected' : '' }}>Ichimliklar</option>
                    <option value="Sabzavotlar" {{ $product->product_type == 'Sabzavotlar' ? 'selected' : '' }}>Sabzavotlar</option>
                    <option value="Alkagol" {{ $product->product_type == 'Alkagol' ? 'selected' : '' }}>Alkagol</option>
                    <option value="Gosht" {{ $product->product_type == 'Gosht' ? 'selected' : '' }}>Gosht</option>
                    <option value="Oziq-ovqat" {{ $product->product_type == 'Oziq-ovqat' ? 'selected' : '' }}>Oziq-ovqat</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Saqlash</button>
        </form>
    </div>
@endsection  --}}
