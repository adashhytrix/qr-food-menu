@extends('super-admin.app')
 @section('content')
 <main class="main-content">


<div class="container py-5">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h3 class="mb-4">Edit Plan: {{ $plan->name }}</h3>

            @if($errors->any())
                <div class="alert alert-danger">
                    Please correct the errors below.
                </div>
            @endif

            <form method="POST"
                  action="{{ route('super-admin.plans.update', $plan) }}">
                @csrf
                @method('PUT')

                @include('super-admin.plans._form')

            </form>

        </div>
    </div>
</div>
</main>
