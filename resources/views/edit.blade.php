@include('sweetalert2::index')

<x-header />

<section id="form">
    <div class="container ">


        <div class="row">
            <div class="first col-lg-6 col-12 mx-auto shadow p-5 mt-4 rounded">
                <h3 class="text-center mt-3 ">To-Do List</h3>


                <form action="{{ route('task.update', $tasks->id) }}" method="post" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row align-items-center justify-content-between">
                        <div class="col-lg-10">
                            <div class="mb-3 mt-3">
                                {{-- <label for="exampleFormControlInput1" class="form-label">Add Task</label> --}}
                                <input type="text" class="form-control" id="exampleFormControlInput1"
                                    placeholder="Add Task" name="name" value="{{ $tasks->name }}">


                            </div>

                        </div>
                        <div class="col-lg-2 col-12">

                            <button class="btn btn-primary " type="submit">Update</button>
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






<x-footer />