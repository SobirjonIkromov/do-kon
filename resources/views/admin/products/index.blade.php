@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Mahsulotlar ro'yxati</h1>

        <!-- Filtrlash formasi -->
        <div class="mb-4">
            <label for="product_type">Mahsulot turini tanlang:</label>
            <select id="product_type" class="form-select">
                <option value="">Barchasi</option>
                <option value="Gosht">Gosht</option>
                <option value="Sabzavotlar">Sabzavotlar</option>
                <option value="Alkogol">Alkogol</option>
                <option value="Ichimliklar">Ichimliklar</option>
                <option value="Oziq-ovqat">Oziq-ovqat</option>
            </select>
        </div>

        <!-- Qidiruv formasi -->
        <div class="mb-4">
            <label for="query">Qidiruv:</label>
            <input type="text" id="query" class="form-control" placeholder="Mahsulot nomini kiriting...">
        </div>

        <!-- Mahsulotlar ro'yxatini ko'rsatish joyi -->
        <div id="products-list"></div>

        <!-- Tahrirlash formasi (AJAX orqali ko'rsatiladi) -->
        <div id="edit-product-form" class="modal">
            <div class="modal-content">
                <!-- Yopish tugmasi (x) -->
                <span id="close-edit-form" class="close-btn">&times;</span>

                <!-- Kattalashtirish tugmasi -->
                <span id="maximize-edit-form" class="maximize-btn">&#x26F6;</span>

                <h3>Mahsulotni tahrirlash</h3>
                <form id="edit-product">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="product-id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nomi</label>
                        <input type="text" id="name" name="name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="product_type" class="form-label">Turi</label>
                        <select id="product_type_edit" name="product_type" class="form-select">
                            <option value="Gosht">Gosht</option>
                            <option value="Sabzavotlar">Sabzavotlar</option>
                            <option value="Alkogol">Alkogol</option>
                            <option value="Ichimliklar">Ichimliklar</option>
                            <option value="Oziq-ovqat">Oziq-ovqat</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Narxi</label>
                        <input type="number" id="price" name="price" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Miqdori</label>
                        <input type="number" id="stock" name="stock" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="unit" class="form-label">O/'lchov birligi</label>
                        <select id="unit" name="unit" class="form-select">
                            <option value="kg">kg</option>
                            <option value="dona">Dona</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Tavsif</label>
                        <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Yangilash</button>
                    <button type="button" id="cancel-edit" class="btn btn-secondary">Bekor qilish</button>
                </form>
            </div>
        </div>
        <!-- Yangilashni tasdiqlash modal oyna -->
        <div id="confirm-update-modal" class="modal">
            <div class="modal-content">
                <p>Mahsulotni yangilashni tasdiqlaysizmi?</p>
                <div class="modal-footer">
                    <button id="confirm-update" class="btn btn-primary">Tasdiqlash</button>
                    <button id="cancel-update" class="btn btn-secondary">Bekor qilish</button>
                </div>
            </div>
        </div>


        <!-- O'chirish modal oyna -->
        <div id="delete-modal" class="modal">
            <div class="modal-content">
                <p>Ushbu mahsulotni o'chirishni tasdiqlaysizmi?</p>
                <div class="modal-footer">
                    <button id="confirm-delete" class="btn btn-danger">Tasdiqlash</button>
                    <button id="cancel-delete" class="btn btn-secondary">Bekor qilish</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Paginatsiya uchun joy -->
    <div id="pagination" class="mt-4 d-flex justify-content-center align-items-center">
        <!-- Oldingi sahifa tugmasi -->
        <button id="prev-page" class="px-4 mx-2 btn btn-outline-primary rounded-pill" style="display: none;">
            ⬅️ Oldingi
        </button>

        <!-- Sahifa raqamini ko'rsatish -->
        <span id="current-page" class="px-3 py-2 mx-3 text-white badge bg-primary fs-5">
        </span>

        <!-- Keyingi sahifa tugmasi -->
        <button id="next-page" class="px-4 mx-2 btn btn-outline-primary rounded-pill" style="display: none;">
            Keyingi ➡️
        </button>
    </div>
    <!-- Modal dialogi -->
    <div id="imageModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Mahsulot rasm</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="modal-image" src="" alt="Mahsulot rasm" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <!-- Spinner -->

    <style>
        #pagination .btn:hover {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
            transition: all 0.3s ease;
        }

        #pagination .badge {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        #pagination .btn {
            margin: 0 5px;
        }

        #product-image {
            max-width: 100%;
            height: auto;
            display: block;
            margin-top: 10px;
        }


        /* Modalni boshlang'ich holatda yashirish */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);

        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            width: 400px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.4s ease;
        }

        .modal-footer {
            margin-top: 20px;
        }

        #confirm-update-modal .modal-content {
            width: 400px;
            padding: 20px;
        }

        #confirm-update-modal .modal-footer {
            margin-top: 20px;
        }

        #confirm-update-modal .btn {
            cursor: pointer;
            font-size: 16px;
            border: none;
        }

        .btn {
            padding: 5px 5px;
            cursor: pointer;
            font-size: 16px;
            border: none;
        }


        .btn-secondary {
            background-color: #6c757d;
            color: white;
            border: none;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .btn-view-style {
            background-color: #d7d6f4;

            font-weight: 500;
        }





        .btn-view-style:hover {

            color: white;
            transition: all 0.3s ease;
        }

        /* Yopish tugmasi (x) */
        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 30px;
            font-weight: bold;
            color: #8f3333;
            cursor: pointer;
        }

        .close-btn:hover {
            color: #d9534f;
            transition: color 0.3s ease;
        }

        /* Kattalashtirish tugmasi */
        .maximize-btn {
            position: absolute;
            top: 10px;
            right: 40px;
            /* X tugmasidan biroz chaproqqa joylashadi */
            font-size: 30px;
            color: #000;
            cursor: pointer;
        }

        .maximize-btn:hover {
            color: #0d6efd;
            transition: color 0.3s ease;
        }

        /* Kattalashtirilgan holat */
        .maximized {
            width: 80% !important;
            height: 80% !important;
            top: 10%;
            left: 10%;
            transform: none;
            border-radius: 5px;
        }

        /* Modaldagi rasm */
        .modal-body img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let currentPage = 1;

            // Mahsulotlar ro'yxatini yuklash
            function loadProducts() {
                var query = $('#query').val();
                var productType = $('#product_type').val();

                $.ajax({
                    url: '/admin/products/search/ajax',
                    method: 'GET',
                    data: {
                        query: query,
                        product_type: productType,
                        page: currentPage
                    },
                    success: function(response) {
                        var html = '';
                        if (response.data.length > 0) {
                            html += '<table class="table">';
                            html +=
                                '<thead><tr><th>Nomi</th><th>Turi</th><th>Narxi</th><th>Miqdori</th><th>Rasmi</th><th>Amallar</th></tr></thead>';
                            html += '<tbody>';
                            response.data.forEach(function(product) {
                                html += `<tr>
                                            <td>${product.name}</td>
                                            <td>${product.product_type}</td>
                                            <td>${product.price}</td>
                                            <td>${product.stock}</td>
                                            <td><button class="btn btn-sm view-image-btn" data-id="${product.id} title="Rasmni ko'rish">
                                                <i class="pt-1 fa fa-image" style="font-size:25px;"></i>
                                            </button></td>
                                            <td>
                                                <button class="btn btn-sm edit-btn" data-id="${product.id}" title="Ko‘rish">
                                                    <i class="fa fa-eye" style="font-size:24px;"></i>
                                                </button>
                                                <button class="btn btn-sm delete-btn" data-id="${product.id}">
                                                   <i class="material-icons" style="font-size:36px;color:red">delete</i>
                                                </button>
                                            </td>
                                         </tr>`;
                            });
                            html += '</tbody></table>';
                        } else {
                            html = '<p>Mahsulotlar topilmadi.</p>';
                        }

                        $('#products-list').html(html);
                        $('#current-page').text(response.meta.current_page);

                        if (response.meta.current_page > 1) {
                            $('#prev-page').show();
                        } else {
                            $('#prev-page').hide();
                        }

                        if (response.meta.has_more_pages) {
                            $('#next-page').show();
                        } else {
                            $('#next-page').hide();
                        }
                    },
                    error: function() {
                        alert('Xatolik yuz berdi. Iltimos, qaytadan urinib ko\'ring.');
                    }
                });
            }


            // Mahsulot turini o'zgartirganda
            $('#product_type').on('change', function() {
                currentPage = 1;
                loadProducts();
            });

            // Qidiruvni yozganda
            $('#query').on('input', function() {
                currentPage = 1;
                loadProducts();
            });

            // Paginatsiya tugmasi bosilganda
            $('#prev-page').on('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    loadProducts();
                }
            });

            $('#next-page').on('click', function() {
                currentPage++;
                loadProducts();
            });

            // Dastlabki mahsulotlarni yuklash
            loadProducts();

            // Tahrirlash tugmasi bosilganda
            $(document).on('click', '.edit-btn', function() {
                var productId = $(this).data('id');
                $.ajax({
                    url: '/products/' + productId + '/edit',
                    method: 'GET',
                    success: function(product) {
                        $('#product-id').val(product.id);
                        $('#name').val(product.name);
                        $('#product_type_edit').val(product.product_type);
                        $('#price').val(product.price);
                        $('#stock').val(product.stock);
                        $('#description').val(product.description);
                        // Eski rasmni ko'rsatish

                        // Modalni ochishda 'maximized' sinfini olib tashlash
                        $('.modal-content').removeClass('maximized');

                        $('#edit-product-form').show(); // Modalni ochish
                    },
                    error: function() {
                        alert('Mahsulotni tahrirlashda xatolik yuz berdi.');
                    }
                });
            });
            $(document).on('click', '.view-image-btn', function() {
                var productId = $(this).data('id');

                // Mahsulotning rasm URL manzilini olish
                $.ajax({
                    url: '/products/' + productId, // Bu yerda 'productId' to'g'ri qiymatga ega ekanligiga ishonch hosil qiling
                    method: 'GET',
                    success: function(product) {
                        if (product.image_url) {
                            // Rasmni modalga joylashtirish
                            $('#modal-image').attr('src', '/storage/public/image_url/' + product.image_url);
                            $('#imageModal').modal('show'); // Modalni ochish
                        } else {
                            alert('Rasm mavjud emas');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching image:', error); // Konsolga xatolikni chiqarish
                        alert('Rasmni olishda xatolik yuz berdi: ' + error);
                    }
                });

            });

            // Modalni yopish
            $(document).on('click', '.close', function() {
                $('#imageModal').modal('hide'); // Modalni yopish
            });

            // Tahrirlash formasi
            $(document).on('submit', '#edit-product', function(e) {
                e.preventDefault(); // Formaning avtomatik yuborilishini oldini olish

                var productId = $('#product-id').val(); // Mahsulot ID sini olish
                var formData = $(this).serialize(); // Formaning barcha ma'lumotlarini olish

                // AJAX so'rovi yuborish
                $.ajax({
                    url: '/products/' + productId, // Yangilash uchun PUT so'rovi yuboriladi
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // CSRF tokenni yuborish

                    },
                    data: formData, // Formaning ma'lumotlarini yuborish
                    success: function(response) {
                        if (response.success) {
                            $('#edit-product-form').hide(); // Modalni yopish
                            loadProducts(); // Mahsulotlar ro'yxatini yangilash
                        } else {
                            alert('Yangilashda xatolik yuz berdi: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Xatolik:', error); // Xatolikni konsolga chiqarish
                        alert(
                            'Mahsulotni yangilashda xatolik yuz berdi. Iltimos, qaytadan urinib ko\'ring.'
                        );
                    }
                });
            });

            // Bekor qilish tugmasi bosilganda
            $('#cancel-edit').on('click', function() {
                $('#edit-product-form').hide(); // Modalni yopish
            });
            // Yopish tugmasi bosilganda modalni yopish
            $('#close-edit-form').on('click', function() {
                $('#edit-product-form').hide(); // Modalni yopish
            });

            // Kattalashtirish tugmasi bosilganda
            $('#maximize-edit-form').on('click', function() {
                var modalContent = $('.modal-content');

                // Agar modal allaqachon kattalashtirilgan bo'lsa, uni normal holatga qaytarish
                if (modalContent.hasClass('maximized')) {
                    modalContent.removeClass('maximized');
                } else {
                    // Agar modal kattalashtirilmagan bo'lsa, uni kattalashtirish
                    modalContent.addClass('maximized');
                }
            });



            // O'chirish tugmasi bosilganda
            $(document).on('click', '.delete-btn', function() {
                var productId = $(this).data('id');
                $('#delete-modal').show();

                // Tasdiqlash tugmasi
                $('#confirm-delete').on('click', function() {
                    $.ajax({
                        url: '/products/' + productId,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#delete-modal').hide();
                            loadProducts(); // Mahsulotlar ro'yxatini yangilash
                        },
                        error: function() {
                            alert('Mahsulotni o\'chirishda xatolik yuz berdi.');
                        }
                    });
                });

                // Bekor qilish tugmasi
                $('#cancel-delete').on('click', function() {
                    $('#delete-modal').hide();
                });

            });
        });
    </script>
@endsection
