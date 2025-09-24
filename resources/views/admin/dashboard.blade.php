@extends('admin.layouts.master')

@section('content')

<!-- Total Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-users fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Clients</p>
                    <h6 class="mb-0">{{ $clientsTotal }}</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-wrench fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Services</p>
                    <h6 class="mb-0">{{ $servicesTotal }}</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-cubes fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Blogs</p>
                    <h6 class="mb-0">{{ $blogsTotal }}</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-book fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Portfolio</p>
                    <h6 class="mb-0">{{ $portfoliosTotal }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Total End -->

<!-- Recent Clients Submissions Start -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Recent Clients Submissions</h6>
            <a href="{{ route('clients.index') }}">Show All</a>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-dark">
                        <th scope="col">ID</th>
                        <th scope="col">Date</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($clients->count() > 0)
                    @foreach ($clients as $client)
                    <tr>
                        <td>#{{ $client->id }}</td>
                        <td>{{ $client->created_at->format('M. d, Y h:i A') }}</td>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone }}</td>
                        <td>
                            <a href="{{ route('clients.edit', $client->id) }}" class="edit" data-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete" data-toggle="tooltip" title="Delete" style="border:none; background:none; color:inherit;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="6" style="text-align: center;">No results found</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $clients->links() }}
        </div>
    </div>
</div>
<!-- Recent Clients Submissions End -->

<!-- Clients Submissions Charts Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            <div class="bg-light text-center rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Clients Submissions Charts</h6>
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex align-items-center">
                        <select name="year" id="year-select" class="form-select me-2" onchange="this.form.submit()">
                            @foreach($years as $year)
                            <option value="{{ $year }}" @if($year==$selectedYear) selected @endif>
                                {{ $year }}
                            </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <canvas id="clients-submissions-charts"></canvas>
                <div class="d-flex justify-content-between mt-4">
                    <button id="prev-year" class="btn btn-primary">Previous Year</button>
                    <button id="next-year" class="btn btn-primary">Next Year</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Clients Submissions Charts End -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Get the context of the chart
    var ctx2 = document.getElementById("clients-submissions-charts").getContext("2d");

    // Pass dynamic data from PHP to JavaScript
    var months = @json($months); // Array of month names only
    var clientsCount = @json($clientsCount); // Array of client counts for each month

    // Chart configuration
    var myChart2 = new Chart(ctx2, {
        type: 'line', // Line chart type
        data: {
            labels: months, // Dynamic labels for the x-axis (Months only)
            datasets: [{
                label: 'Clients Submissions', // Dataset label
                data: clientsCount, // Dynamic data for client submissions
                fill: false, // Do not fill the area under the line
                borderColor: 'rgb(75, 192, 192)', // Line color
                tension: 0.1 // Smooth line
            }]
        },
        options: {
            responsive: true, // Ensure the chart is responsive
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Month' // X-axis title (just "Month", no year)
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Clients' // Y-axis title
                    },
                    beginAtZero: true // Ensure the y-axis starts at 0
                }
            }
        }
    });
</script>

@endsection