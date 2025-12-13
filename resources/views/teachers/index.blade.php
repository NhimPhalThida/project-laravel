@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Teacher List</h1>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">Create Teacher</a>
    </div>

    @if($teachers->count())
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>TID</th>
                    <th>Full Name</th>
                    <th>Tel</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->tid }}</td>

                        <td>
                            <a href="{{ route('teachers.show', $teacher->tid) }}">
                                {{ $teacher->full_name }}
                            </a>
                        </td>

                        <td>{{ $teacher->tel }}</td>

                        <td>
                            <a href="{{ route('teachers.show', $teacher->tid) }}" class="btn btn-sm btn-info">
                                show
                            </a>
                            <a href="{{ route('teachers.edit', $teacher->tid) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>


                            <form action="{{ route('teachers.destroy', $teacher->tid) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure to delete this teacher?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $teachers->links('pagination::bootstrap-4') }}
    @else
        <p>No teachers found.</p>
    @endif
@endsection
