@extends('layouts.app')

@section('content')
<style>
    /* Animasi hover untuk kartu menu */
    .menu-card {
        border-radius: 10px;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        cursor: pointer;
    }
    .menu-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        border-color: rgba(0,0,0,0.06) !important;
    }
    .icon-badge {
        background-color: #dcc2a6;
        width: 70px; height: 70px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        transition: transform .25s ease, box-shadow .25s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,.08);
    }
    .menu-card:hover .icon-badge {
        transform: scale(1.08) rotate(2deg);
        box-shadow: 0 8px 18px rgba(0,0,0,.12);
    }
    /* A11y: fokus via keyboard */
    .menu-link:focus-visible .menu-card {
        outline: 3px solid #7a858a;
        outline-offset: 4px;
    }
    /* Breadcrumb card */
    .crumb {
        background-color: #7a858a; color: #fff; border-radius: 10px;
    }
</style>

<div class="container">
    <!-- Breadcrumb / Header -->
    <div class="mb-4">
        <div class="card shadow-sm border-0 p-3 crumb">
            <h6 class="m-0"><i class="bi bi-house-door-fill"></i> <strong>Beranda</strong></h6>
        </div>
    </div>

    <!-- Card Menu Section -->
    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <div class="row text-center g-4">
            <!-- Profil CV -->
            <div class="col-md-4">
                <a href="{{ route('profilcv.index') }}" class="text-decoration-none text-reset menu-link">
                    <div class="card p-4 border-1 shadow-sm h-100 menu-card">
                        <div class="mx-auto mb-3 icon-badge">
                            <i class="bi bi-person-fill" style="font-size: 2rem; color: #2b2b2b;"></i>
                        </div>
                        <h6 class="fw-bold">Profil CV</h6>
                        <p class="text-muted mb-0" style="font-size: .9rem;">Klik untuk menambahkan profil CV</p>
                    </div>
                </a>
            </div>

            <!-- Bank CV -->
            <div class="col-md-4">
                <a href="{{ route('bankcv.index') }}" class="text-decoration-none text-reset menu-link">
                    <div class="card p-4 border-1 shadow-sm h-100 menu-card">
                        <div class="mx-auto mb-3 icon-badge">
                            <i class="bi bi-bank2" style="font-size: 2rem; color: #2b2b2b;"></i>
                        </div>
                        <h6 class="fw-bold">Bank CV</h6>
                        <p class="text-muted mb-0" style="font-size: .9rem;">Klik untuk menambahkan bank CV</p>
                    </div>
                </a>
            </div>

            <!-- Data Customer -->
            <div class="col-md-4">
                <a href="{{ route('datacustomer.index') }}" class="text-decoration-none text-reset menu-link">
                    <div class="card p-4 border-1 shadow-sm h-100 menu-card">
                        <div class="mx-auto mb-3 icon-badge">
                            <i class="bi bi-people-fill" style="font-size: 2rem; color: #2b2b2b;"></i>
                        </div>
                        <h6 class="fw-bold">Data Customer</h6>
                        <p class="text-muted mb-0" style="font-size: .9rem;">Klik untuk menambahkan data customer</p>
                    </div>
                </a>
            </div>

            <!-- Produk Customer -->
            <div class="col-md-4">
                <a href="{{ route('product.index') }}" class="text-decoration-none text-reset menu-link">
                    <div class="card p-4 border-1 shadow-sm h-100 menu-card">
                        <div class="mx-auto mb-3 icon-badge">
                            <i class="bi bi-box-seam" style="font-size: 2rem; color: #2b2b2b;"></i>
                        </div>
                        <h6 class="fw-bold">Produk Customer</h6>
                        <p class="text-muted mb-0" style="font-size: .9rem;">Klik untuk menambahkan produk customer</p>
                    </div>
                </a>
            </div>

            <!-- Data Supplier -->
            <div class="col-md-4">
                <a href="{{ route('supplier.index') }}" class="text-decoration-none text-reset menu-link">
                    <div class="card p-4 border-1 shadow-sm h-100 menu-card">
                        <div class="mx-auto mb-3 icon-badge">
                            <i class="bi bi-truck" style="font-size: 2rem; color: #2b2b2b;"></i>
                        </div>
                        <h6 class="fw-bold">Data Supplier</h6>
                        <p class="text-muted mb-0" style="font-size: .9rem;">Klik untuk menambahkan data supplier</p>
                    </div>
                </a>
            </div>

            <!-- Produk Supplier -->
            <div class="col-md-4">
                <a href="{{ route('produk-supplier.index') }}" class="text-decoration-none text-reset menu-link">
                    <div class="card p-4 border-1 shadow-sm h-100 menu-card">
                        <div class="mx-auto mb-3 icon-badge">
                            <i class="bi bi-nut-fill" style="font-size: 2rem; color: #2b2b2b;"></i>
                        </div>
                        <h6 class="fw-bold">Produk Supplier</h6>
                        <p class="text-muted mb-0" style="font-size: .9rem;">Klik untuk menambahkan produk supplier</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
