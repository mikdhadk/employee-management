@extends('layout.layout')

@section('title', 'Departments')

@section('content')
    <div class="flex flex-col w-full p-4 gap-4">

        <div class="flex items-center justify-between w-full">
            <h1 class="text-2xl font-bold">Departments</h1>

            <a href="{{ route('department.create') }}" class="px-4 py-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600">
                + Create Department
            </a>
        </div>

        <div class="overflow-x-auto rounded-lg border border-gray-300">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-800 text-xs uppercase text-gray-300">
                    <tr>
                        <th class="px-4 py-3">Department ID</th>
                        <th class="px-4 py-3">Name</th>
                    </tr>
                </thead>


                @foreach ($departments as $department)
                    <tr class="even:bg-gray-50 hover:bg-gray-100">
                        <td class="px-4 py-3">
                            {{ $department->id }}
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ $department->name }}
                        </td>
                    </tr>
                @endforeach



            </table>
        </div>



    </div>
@endsection
