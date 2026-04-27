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
  <div class="overflow-x-auto rounded-lg shadow-md">
  <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
    <thead class="bg-gray-100 dark:bg-gray-800">
      <tr>
        <th class="px-3 py-2 text-left text-sm font-semibold ">First Name</th>
        <th class="px-3 py-2 text-left text-sm font-semibold ">Last Name</th>
        <th class="px-3 py-2 text-left text-sm font-semibold ">Mobile</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
      @foreach($student as $s)
      <tr class="text-black">
        <td class="px-3 py-2 whitespace-nowrap">{{ $s->first_name }}</td>
        <td class="px-3 py-2 whitespace-nowrap">{{ $s->last_name }}</td>
        <td class="px-3 py-2 whitespace-nowrap">{{ $s->mobile }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

@endsection