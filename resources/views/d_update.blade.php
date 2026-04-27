<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Update</title>
  <meta name="author" content="CodedThemes" />
  <link rel="stylesheet" href="login.css">
  <link href="/dist/output.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  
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

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('department.update', $dep->id) }}" method="POST" class="max-w-sm mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
        @csrf
        @method('PUT')
        <div class="mb-5">
            <label for="department" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Department Name
            </label>
            <input type="text"
                   name="department"
                   id="department"
                   value="{{ $dep->department }}"
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5
                          dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                   placeholder="Ex. Computer"
                   required>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium
                       rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700
                       dark:focus:ring-blue-800">
                Update
            </button>

            <a href="{{ route('d_table') }}"
               class="text-gray-700 bg-gray-200 hover:bg-gray-300 px-5 py-2.5 rounded-lg text-sm">
                Cancel
            </a>
        </div>
    </form>
  </div>
</div>


</body>
</html>