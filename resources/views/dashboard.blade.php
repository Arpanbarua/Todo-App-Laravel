{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

@include('sweetalert2::index')

<x-header />
{{-- <x-navigation /> --}}

<section id="form">
    <div class="container ">


        <div class="row">
            <div class="first col-lg-6 col-12 mx-auto shadow p-5 mt-4 rounded">
                <h3 class="text-center mt-3 ">To-Do List</h3>


                <form action="{{ route('task.store') }}" method="post" enctype="multipart/form-data">

                    @csrf
                    <div class="row align-items-center justify-content-between">
                        <div class="col-lg-10">
                            <div class="mb-3 mt-3">
                                {{-- <label for="exampleFormControlInput1" class="form-label">Add Task</label> --}}
                                <input type="text" class="form-control" id="exampleFormControlInput1"
                                    placeholder="Add Task" name="name">


                            </div>

                        </div>
                        <div class="col-lg-2 col-12">

                            <button class="btn btn-primary " type="submit">Submit</button>
                        </div>
                    </div>
                    @error('name')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror

                </form>

            </div>
        </div>

    </div>
</section>

<section id="list">
    <div class="container mt-4">
        <div class="row">
            <div class="col-6 mx-auto">

                <div class="row shadow p-3">
                    <div class="col-4">
                        <h6>ID</h6>
                    </div>
                    <div class="col-4">
                        <h6>Task Name</h6>
                    </div>
                    <div class="col-4">
                        <h6>Action</h6>
                    </div>
                </div>

                @forelse ($tasks as $key=>$task)
                    <div class="row shadow p-3">
                        <div class="col-4">
                            {{ ++$key }}
                        </div>
                        <div class="col-4">
                            {{ Str::limit($task->name, 20, '...') }}
                        </div>
                        <div class="col-4">
                            <a href="{{ route('task.edit', $task->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <a href="{{ route('task.delete', $task->id) }}" class="btn btn-danger btn-sm">Delete</a>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-danger mt-3">No data found</div>
                @endforelse

            </div>
        </div>
    </div>
</section>

<x-footer />
