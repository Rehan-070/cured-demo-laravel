@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Departments</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('d_new') }}" class="btn btn-primary mb-3">Add Department</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Department Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dep as $department)
                <tr>
                    <td>{{ $department->id }}</td>
                    <td>{{ $department->department }}</td>
                    <td>
                        <!-- Edit redirects to edit page -->
                        <a href="{{ route('department.edit', $department->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <!-- Delete Form -->
                        <form action="{{ route('department.destroy', $department->id) }}"
                              method="POST"
                              style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Are you sure?')"
                                    class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
