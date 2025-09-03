<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Posts - Create</title>
</head>
<body>
    <div class="row">
        <div class="col-12">
                  <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Create a Post</h5>
                      <small class="text-muted float-end">Post Creation Page</small>
                    </div>
                    <div class="card-body">
                      <form action="{{ route('posts.store') }}" method="POST">
                        @method('POST') @csrf
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Title</label>
                          <input type="text" class="form-control" id="basic-default-fullname" name="title" placeholder="Title of the post" value="{{ old('title') }}">
                          @error('title')
                              <p class="text-danger"> {{ $message }}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-message">Content</label>
                          <textarea id="basic-default-message" class="form-control" name="content" placeholder="Post Content">{{ old('content') }}</textarea>
                          @error('content')
                              <p class="text-danger"> {{ $message }}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                        <label for="defaultSelect" class="form-label">Category</label>
                        <select id="defaultSelect" class="form-select" name="category">
                          <option selected disabled value="disabled">Choose Category</option>
                          {{-- if a category is selected -> change selected, if selected is old -> put it in current--}}
                          @foreach ($categories as $category)
                   
                          @if(old('category') && old('category') == $category->id)
                          <option selected value="{{ old('category') }}">{{ $category->name }} - Current</option>
                          @endif
                              <option value="{{ $category->id }}">{{ $category->name }}</option>
                          @endforeach
                        </select>
                        @error('category')
                              <p class="text-danger"> {{ $message }}</p>
                          @enderror
                      </div>
                        <button type="submit" class="btn btn-primary">Send</button>
                      </form>
                    </div>
                  </div>
                  @session("success")
                    <p class="text-center text-success"> {{ session('success') }}</p>
                  @endsession
                </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>