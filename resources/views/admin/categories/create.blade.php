@extends('layouts.admin')

@section('content')
    <div class="glass-card p-4" style="max-width: 600px;">
        <h5 class="mb-4">Add Category</h5>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-white">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-white">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="btn btn-logout">Save</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
@endsection
