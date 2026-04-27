@extends('layouts.app')

@section('content')
<div class="pc-container">
  <div class="pc-content">
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0 font-medium">Edit Department</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('d_table') }}">Departments</a></li>
          <li class="breadcrumb-item" aria-current="page">Edit</li>
        </ul>
      </div>
    </div>
    <!-- [ breadcrumb ] end -->

<div class="container text-black">
    
    <h2>All Departments <input class="m-2 bg-blue-300 p-2 rounded-2xl" type="button" value="Refresh" onclick="location.reload();"></h2>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>F Name</th>
                <th>L Name</th>
                <th>Mob</th>
                <th>dep</th>
                <th>Up/de</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sd as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->first_name }}</td>
                    <td>{{ $s->last_name }}</td>
                    <td>{{ $s->mobile }}</td>
                    <td>{{ $s->dep }}</td>
                    <td>
                        <form action="{{ route('sd_destroy', $s->id) }}"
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
