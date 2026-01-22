<thead>
    <tr>
        <th>S.No</th>
        <th>Page ID</th>
        <th>Location</th>
        <th>Category</th>
        <th>Name</th>
        <th>Url Slug</th>
        <th>Image</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>
    @if($dynamic_pages)
    @foreach($dynamic_pages as $key => $value)
    <tr>
        <td>{{ $key + 1 }}</td>
        <td>{{ $value->page_id }}</td>
        <td>{{ $value->page_category->name ?? '' }}</td>
        <td>{{ $value->category->name ?? '' }}</td>
        <td>{{ $value->name }}</td>
        <td>{{ $value->url_slug }}</td>
        <td><img src="{{ url('/') }}/public/banner_image/{{ $value->thum_image }}" alt="" style="width: 50px;"></td>
        <td>{{ $value->status }}</td>
        <td>
            <p style="display: flex;">
                <a href="{{ route('admin.pages.edit', $value->id) }}" class="btn btn-primary" style="padding: 4px 12px;margin: 0px 4px;"><i class="ion ion-edit text-white"></i></a>
                @if(Auth::user()->user_type == "super_admin")
                <a href="{{ route('admin.pages.delete', $value->id) }}" class="btn btn-danger" style="padding: 4px 12px;margin: 0px 4px;"><i class="ti-trash text-white"></i></a>
                @endif
            </p>
        </td>
    </tr>
    @endforeach
    @endif
</tbody>