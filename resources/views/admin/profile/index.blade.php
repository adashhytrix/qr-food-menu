
@extends('admin.app')

@section('content')

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Restaurant Profile</h3>
            <p class="text-muted mb-0">
                Manage your admin and restaurant information
            </p>
        </div>
    </div>

    <div class="row g-4">

        <!-- Admin Details -->
        <div class="col-12 col-lg-5">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 p-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="profile-icon bg-primary-subtle text-primary">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">Admin Details</h5>
                            <small class="text-muted">Account information</small>
                        </div>
                    </div>
                </div>

                <div class="card-body px-4 pb-4">

                    <div class="text-center mb-4">
                        <div class="admin-avatar mx-auto">
                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                        </div>

                        <h5 class="fw-bold mt-3 mb-1">
                            {{ $admin->name }}
                        </h5>

                        <span class="badge bg-success-subtle text-success">
                            Restaurant Admin
                        </span>
                    </div>

                    <hr>

                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <small class="text-muted">Owner Name</small>
                            <h6 class="mb-0">{{ $admin->name }}</h6>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted">Email Address</small>
                            <h6 class="mb-0">{{ $admin->email }}</h6>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div>
                            <small class="text-muted">Phone Number</small>
                            <h6 class="mb-0">
                                {{ $restaurant->phone ?: 'Not available' }}
                            </h6>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <!-- Restaurant Details -->
        <div class="col-12 col-lg-7">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 p-4">
                    <div class="d-flex align-items-center gap-3">

                        <div class="profile-icon bg-warning-subtle text-warning">
                            <i class="bi bi-shop"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">Restaurant Details</h5>
                            <small class="text-muted">Business information</small>
                        </div>

                    </div>
                </div>

                <div class="card-body px-4 pb-4">

                    <div class="restaurant-heading mb-4">
                        <div class="restaurant-avatar">
                            <i class="bi bi-shop"></i>
                        </div>

                        <div>
                            <h4 class="fw-bold mb-1">
                                {{ $restaurant->name }}
                            </h4>

                            <span class="badge bg-success-subtle text-success">
                                Active Restaurant
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="row g-4">

                        <div class="col-12 col-sm-6">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Address</small>
                                    <h6 class="mb-0">
                                        {{ $restaurant->address ?: 'Not available' }}
                                    </h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="bi bi-buildings"></i>
                                </div>
                                <div>
                                    <small class="text-muted">City</small>
                                    <h6 class="mb-0">
                                        {{ $restaurant->city ?: 'Not available' }}
                                    </h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="bi bi-map"></i>
                                </div>
                                <div>
                                    <small class="text-muted">State</small>
                                    <h6 class="mb-0">
                                        {{ $restaurant->state ?: 'Not available' }}
                                    </h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="bi bi-mailbox"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Zip Code</small>
                                    <h6 class="mb-0">
                                        {{ $restaurant->zip_code ?: 'Not available' }}
                                    </h6>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>


<style>
    .profile-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 23px;
    }

    .admin-avatar {
        width: 85px;
        height: 85px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #0d6efd;
        color: #fff;
        font-size: 35px;
        font-weight: 700;
    }

    .restaurant-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .restaurant-avatar {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff3cd;
        color: #d39e00;
        border-radius: 14px;
        font-size: 30px;
    }

    .detail-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 22px;
        min-width: 0;
    }

    .detail-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #495057;
        border-radius: 9px;
        font-size: 17px;
    }

    .detail-item h6 {
        overflow-wrap: anywhere;
        margin-top: 5px;
    }

    .card {
        border-radius: 14px;
    }

    @media(max-width: 576px) {
        .card-header,
        .card-body {
            padding: 18px !important;
        }
    }
</style>

@endsection
