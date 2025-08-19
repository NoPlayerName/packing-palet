<div class="page-content">
    <div class="container-fluid">

        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Menu Management</h4>

                    <table id="datatable" class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Icon</th>
                                <th>Route</th>
                                <th>Children</th>

                            </tr>
                        </thead>


                        <tbody>
                            @foreach ($menu as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->icon }}</td>
                                    <td>{{ $item->route_name }}</td>
                                    <td>
                                        @if ($item->children->isEmpty())
                                            N/A
                                        @else
                                            @foreach ($item->children as $child)
                                                {{ $child->name }}
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>

                </div>
            </div>
        </div> <!-- end col -->

    </div>
</div>
