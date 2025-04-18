@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="text-center card-header">
                        <h3>Mahsulot Qo'shish</h3>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Mahsulot turi -->
                            <div class="form-group">
                                <label for="product_type" class="form-label">Mahsulot turi:</label>
                                <select name="product_type" id="product_type" class="form-control" required>
                                    <option value="Ichimliklar">Yaxna ichimliklar</option>
                                    <option value="Sabzavotlar">Sabzavotlar</option>
                                    <option value="Alkogol">Alkogol mahsulotlari</option>
                                    <option value="Gosht">Go'sht mahsulotlari</option>
                                    <option value="Oziq-ovqat">Oziq-ovqat mahsulotlari</option>
                                </select>
                            </div>

                            <!-- Mahsulot nomi -->
                            <div class="form-group">
                                <label for="name" class="form-label">Mahsulot nomi:</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    placeholder="Mahsulot nomini kiriting" required>
                            </div>

                            <!-- Mahsulot narxi -->
                            <div class="form-group">
                                <label for="price" class="form-label">Narx:</label>
                                <input type="number" name="price" id="price" class="form-control"
                                    placeholder="Narxni kiriting" required>
                            </div>
                            <div class="form-group">
                                <label for="image">Rasm</label>
                                <input type="file" name="image_url" id="image_url" class="form-control"
                                    placeholder="Photo">
                            </div>

                            <!-- Mahsulot tavsifi -->
                            <div class="form-group">
                                <label for="description" class="form-label">Tavsif:</label>
                                <textarea name="description" id="description" class="form-control"
                                    placeholder="Mahsulot haqida qisqacha tavsif kiriting"></textarea>
                            </div>

                            <!-- Mahsulot soni va o'lchov birligi yonma-yon -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stock">Soni:</label>
                                        <input type="number" name="stock" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="unit">O'lchov birligi:</label>
                                        <select name="unit" id="unit" class="form-control" required>
                                            <option value="dona" {{ old('unit') == 'dona' ? 'selected' : '' }}>Dona
                                            </option>
                                            <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kg</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="text-center form-group">
                                <button type="submit" class="mt-3 btn btn-primary btn-lg">Mahsulotni Qo'shish</button>
                            </div>
                        </form>
                        <!-- 🔽 Spinner: Formaning tagida bo'ladi -->
                        <div id="loading-spinner" style="display:none; text-align:center; margin-top:10px;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Yuklanmoqda...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).on('submit', '#create-product-form', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $('#loading-spinner').show(); // Spinner ko‘rsatilsin
            $('#submit-btn').prop('disabled', true); // Submit tugmasini bloklash

            $.ajax({
                url: "{{ route('admin.products.store') }}", // Laravel route helper
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#loading-spinner').hide();
                    $('#submit-btn').prop('disabled', false);
                    alert('Mahsulot muvaffaqiyatli qo‘shildi!');
                    $('#create-product-form')[0].reset(); // Formani tozalash
                },
                error: function(xhr, status, error) {
                    $('#loading-spinner').hide();
                    $('#submit-btn').prop('disabled', false);
                    alert('Xatolik yuz berdi. Iltimos, maʼlumotlarni tekshirib qayta urinib ko‘ring.');
                    console.error(xhr.responseText);
                }
            });
        });
    </script>
@endsection
