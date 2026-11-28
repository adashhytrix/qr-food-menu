@extends('super-admin.app')
 @section('content')
 <main class="main-content">

<div class="container py-5">

       <h3 class="mb-4">Create Subscription Plan</h3>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

         

            @if($errors->any())
                <div class="alert alert-danger">
                    Please correct the errors below.
                </div>
            @endif

            <form method="POST" action="{{ route('super-admin.plans.store') }}">
                @csrf

                @include('super-admin.plans._form')

            </form>

        </div>
    </div>

</div>
</main>
