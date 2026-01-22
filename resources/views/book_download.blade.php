
<table>

    <thead>
        <tr>
            <th>S.No</th>
            <th>Book ID</th>
            <th>Location</th>
            <th>Category</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Status</th>
        </tr>
    </thead>
   
    <tbody>
    @foreach($invoices as $key => $invoice)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $invoice->page_id ?? '' }}</td>
            <td>{{ $invoice->page_category->name ?? '' }}</td>
            <td>{{ $invoice->category->name ?? '' }}</td>
            <td>{{ $invoice->name ?? '' }}</td>
            <td>{{ $invoice->url_slug ?? '' }}</td>
            <td>{{ $invoice->status ?? '' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>