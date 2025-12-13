@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Teacher Detail</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>TID:</strong> {{ $teacher->tid }}</p>
            <p><strong>Full Name:</strong> {{ $teacher->full_name }}</p>
            <p><strong>Telephone:</strong> {{ $teacher->tel }}</p>
        </div>
    </div>

    <a href="{{ route('teachers.index') }}" class="btn btn-secondary mt-3">Back</a>
    <a href="{{ route('teachers.edit', $teacher->tid) }}" class="btn btn-warning mt-3">Edit</a>

    <form action="{{ route('teachers.destroy', $teacher->tid) }}"
          method="POST"
          class="d-inline mt-3"
          onsubmit="return confirm('Are you sure to delete this teacher?');">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger mt-3">Delete</button>
    </form>
@endsection
