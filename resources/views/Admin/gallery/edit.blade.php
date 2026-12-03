@extends("Admin.layouts.master")
@section("content")
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">ویرایش تصویر گالری</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">عنوان</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $gallery->title) }}">
                        @error('title')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">فیلم</label>
                        <select name="movie_id" class="form-select">
                            @foreach($movies as $movie)
                                <option value="{{ $movie->id }}"
                                    {{ old('movie_id', $gallery->movie_id) == $movie->id ? 'selected' : '' }}>
                                    {{ $movie->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('movie_id')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">تصویر فعلی</label>
                        <img src="{{ asset('storage/'.$gallery->image) }}" width="100" class="mb-2" alt="">
                        <input type="file" name="image" class="form-control">
                        @error('image')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">وضعیت</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $gallery->status) == 1 ? 'selected' : '' }}>فعال</option>
                            <option value="0" {{ old('status', $gallery->status) == 0 ? 'selected' : '' }}>غیرفعال</option>
                        </select>
                        @error('status')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">ویرایش</button>
                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">بازگشت</a>
            </form>
        </div>
    </div>
@endsection
