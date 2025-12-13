@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Edit Teacher</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.update', $teacher->tid) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="full_name" class="form-label">Full Name</label>
            <input type="text"
                   name="full_name"
                   id="full_name"
                   value="{{ old('full_name', $teacher->full_name) }}"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label for="tel" class="form-label">Telephone</label>
            <input type="text"
                   name="tel"
                   id="tel"
                   value="{{ old('tel', $teacher->tel) }}"
                   class="form-control"
                   required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
