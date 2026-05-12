@extends('layouts.admin')

@section('content')
<div class="glass-card p-4">
    <h5 class="mb-3">Add New Product</h5>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-white">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label text-white">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="" disabled selected>Select category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label text-white">Supplier</label>
                <select name="supplier_id" class="form-select" required>
                    <option value="" disabled selected>Select supplier</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label text-white">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label text-white">Stock</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label text-white">Barcode</label>
                <input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}">
            </div>
            <div class="col-md-12">
                <label class="form-label text-white">Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-logout">Create</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection