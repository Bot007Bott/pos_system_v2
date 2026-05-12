@extends('layouts.admin')

@section('content')
    <div class="glass-card p-4" style="max-width: 600px;">
        <h5 class="mb-4">Edit Supplier</h5>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.suppliers.update', $supplier) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label text-white">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $supplier->name) }}"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label text-white">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}">
            </div>
            <div class="mb-3">
                <label class="form-label text-white">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $supplier->email) }}">
            </div>
            <div class="mb-3">
                <label class="form-label text-white">Address</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $supplier->address) }}</textarea>
            </div>
            <button type="submit" class="btn btn-logout">Update</button>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
@endsection
