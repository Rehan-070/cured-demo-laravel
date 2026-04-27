@extends('layouts.app')
@section('content')
  <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
          <div class="page-block">
            <div class="page-header-title">
              <h5 class="mb-0 font-medium">Default</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
              <li class="breadcrumb-item"><a href="javascript: void(0)">Dashboard</a></li>
              <li class="breadcrumb-item" aria-current="page">Default</li>
            </ul>
          </div>
        </div>
        <!-- [ breadcrumb ] end -->
   <div class="col-span-12 xl:col-span-8 md:col-span-6">
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md">
    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700">
      <h5 class="text-lg font-semibold text-gray-800 dark:text-white">Recent Users</h5>
    </div>
    <div class="p-4 overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <tbody>
          @foreach($student as $s)
          <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
            <td class="px-4 py-3">
              <img class="rounded-full w-10 h-10" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSN-PtVKvbtxMrTgPnEuV4IbMr49-lFiVr1QQ&s" alt="user-avatar" />
            </td>
            <td class="px-4 py-3">
              <h6 class="text-gray-900 dark:text-white font-medium mb-1">{{ $s->first_name }} {{ $s->last_name }}</h6>
              <p class="text-sm text-gray-500 dark:text-gray-400 m-0">{{ $s->mobile }}</p>
            </td>
            <td class="px-4 py-3">
              <h6 class="text-sm text-gray-400 dark:text-gray-300">
                <i class="fas fa-circle text-success text-[10px] mr-2"></i>
                {{ \Carbon\Carbon::now()->format('d M H:i') }}
              </h6>
            </td>
            <td class="px-4 py-3 flex space-x-2">
                  <form action="{{ route('student.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">Delete</button>
                  </form>
                   <a href="{{ route('student.edit', $s->id) }}" class="bg-green-500 hover:bg-green-600 text-white px-2 py-1 rounded text-xs">Update</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

    
@endsection