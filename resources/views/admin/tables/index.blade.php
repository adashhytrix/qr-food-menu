@extends('admin.app')
@section('content')
    <style>
        .qr-box {
            min-height: 190px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .qr-box img, .qr-box canvas {
            max-width: 100%;
            height: auto;
        }
    </style>
<div class="container py-5">

    <div class="mb-4">
        <h3>Restaurant Tables</h3>
        <p class="text-muted">{{ $restaurant->name }}</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Add Table Form -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Add New Table</h5>

            <form action="{{ route('admin.tables.store') }}"
                  method="POST"
                  class="row g-3">
                @csrf

                <div class="col-md-5">
                    <input type="text"
                           name="table_number"
                           class="form-control"
                           placeholder="Enter table number (e.g. Table-01)"
                           value="{{ old('table_number') }}"
                           required>

                    @error('table_number')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary">
                        Add Table
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table List -->
    <div class="row g-4">

        @forelse($tables as $table)

            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body text-center">

                        <h5>{{ $table->table_number }}</h5>

                        <span class="badge bg-success">
                            Active
                        </span>

                        <div class="qr-box my-3">
                            <div
                                class="qr-code"
                                id="qr-{{ $table->id }}"
                                data-url="{{ route('menu.table', [
                                    'slug' => $restaurant->slug,
                                    'token' => $table->qr_token
                                ]) }}">
                            </div>
                        </div>

                        <button
                            type="button"
                            class="btn btn-sm btn-primary w-100 mb-2"
                            onclick="downloadQR(
                                'qr-{{ $table->id }}',
                                '{{ $table->table_number }}'
                            )">
                            Download QR
                        </button>

                        <form action="{{ route('admin.tables.destroy', $table) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this table?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger w-100">
                                Delete Table
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    No tables added yet. Add your first table.
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $tables->links() }}
    </div>

</div>

<!-- QR Code JavaScript Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    document.querySelectorAll('.qr-code').forEach(function (element) {

        new QRCode(element, {
            text: element.dataset.url,
            width: 180,
            height: 180,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

    });

    function downloadQR(elementId, tableNumber) {

        const container = document.getElementById(elementId);
        const canvas = container.querySelector('canvas');

        if (!canvas) {
            alert('QR code is not ready. Please try again.');
            return;
        }

        const link = document.createElement('a');

        link.download = 'QR-' + tableNumber + '.png';
        link.href = canvas.toDataURL('image/png');

        link.click();
    }
</script>
@endsection
