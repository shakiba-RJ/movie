@extends("Admin.layouts.master")
@section("content")
    <div class="card">
        <div class="d-flex justify-content-between align-items-center card-header">
            <h5 class="mb-0">گالری</h5>
            <a href="{{ route('gallery.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> افزودن تصویر
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>
                    <th>تصویر</th>
                    <th>عنوان</th>
                    <th>فیلم</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                @forelse($gallery as $item)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/'.$item->image) }}" width="70" height="50" style="object-fit: cover;" alt="">
                        </td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->movie_id }}</td>
                        <td>
                            @if($item->status == 1)
                                <span class="badge bg-label-success">فعال</span>
                            @else
                                <span class="badge bg-label-secondary">غیرفعال</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </button>

                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('gallery.edit', $item->id) }}">
                                        <i class="ti ti-pencil me-1"></i> ویرایش
                                    </a>

                                    <form action="{{ route('gallery.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('آیا از حذف این تصویر مطمئن هستید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="ti ti-trash me-1"></i> حذف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">
                            هیچ تصویری ثبت نشده است.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
