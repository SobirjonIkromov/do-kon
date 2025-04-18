@extends('layouts.app')

@section('content')
    <div class="container-fluid" style="min-height: 100vh; background: #f8f9fa;">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h1 class="my-4 text-center text-primary">Admin Panel</h1>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-4">
                    <!-- Mahsulotlar -->
                    <div class="col-md-6">
                        <div class="border-0 shadow card">
                            <div class="text-center text-white card-header bg-primary">
                                <i class="bi bi-box"></i> Mahsulotlar
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Mahsulotlar jadvalini ko'rish yoki yangi mahsulot qo'shish uchun
                                    kiriting:</p>
                                <a href="{{ route('admin.products.index') }}"
                                    class="mb-2 btn btn-outline-primary btn-block">
                                    <i class="bi bi-box-arrow-in-right"></i> Mahsulotlar
                                </a>
                                <a href="{{ route('admin.products.create') }}"
                                    class="mb-2 btn btn-outline-success btn-block">
                                    <i class="bi bi-plus-circle"></i> Mahsulot qo'shish
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Filiallar -->
                    <div class="col-md-6">
                        <div class="border-0 shadow card">
                            <div class="text-center text-white card-header bg-primary">
                                <i class="bi bi-geo-alt"></i> Filiallar
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Filiallar haqida ma'lumot olish uchun kiriting:</p>
                                <a href="#" class="btn btn-outline-primary btn-block">
                                    <i class="bi bi-geo-alt"></i> Filiallar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
