@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="mb-1">Genel Bakış</h1>
                <p class="text-muted mb-0">Hoş geldiniz, GM Paneli'ne bağlandınız! 👋</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="d-inline-flex align-items-center bg-white rounded-pill px-4 py-2" style="box-shadow: var(--shadow-md);">
                    <i class="bi bi-calendar3 text-primary me-2"></i>
                    <span class="text-muted fw-medium">{{ now()->translatedFormat('d F Y, l') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-xl-3 animate-fadeInUp stagger-1">
            <div class="card border-0 h-100 position-relative overflow-hidden hover-lift">
                <div class="card-body p-4 stat-card gradient-primary">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted fw-bold text-xs mb-2">Kayıtlı Hesap</p>
                            <h3 class="fw-bold text-dark mb-0 stat-value">{{ $totalAccounts ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-15 text-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-shield-check me-1"></i>
                            TB_User
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-xl-3 animate-fadeInUp stagger-2">
            <div class="card border-0 h-100 position-relative overflow-hidden hover-lift">
                <div class="card-body p-4 stat-card gradient-warning">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted fw-bold text-xs mb-2">Toplam Karakter</p>
                            <h3 class="fw-bold text-warning mb-0 stat-value">{{ $totalChars ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-15 text-warning">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-sword me-1"></i>
                            _Char
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-xl-3 animate-fadeInUp stagger-3">
            <div class="card border-0 h-100 position-relative overflow-hidden hover-lift">
                <div class="card-body p-4 stat-card gradient-success">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted fw-bold text-xs mb-2">Aktif Oyuncu</p>
                            <h3 class="fw-bold text-success mb-0 stat-value">0</h3>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-15 text-success">
                            <i class="bi bi-activity"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-success bg-opacity-10 text-success">
                            <i class="bi bi-broadcast me-1"></i>
                            Çevrimiçi
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-xl-3 animate-fadeInUp stagger-4">
            <div class="card border-0 h-100 position-relative overflow-hidden hover-lift">
                <div class="card-body p-4 stat-card gradient-info">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted fw-bold text-xs mb-2">Sunucu Durumu</p>
                            <h3 class="fw-bold text-info mb-0 stat-value">Açık</h3>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-15 text-info">
                            <i class="bi bi-hdd-network-fill"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-info bg-opacity-10 text-info">
                            <i class="bi bi-check-circle me-1"></i>
                            Aktif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
