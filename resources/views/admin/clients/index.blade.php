@extends('admin.layouts.master')

@section('content')
<div class="container-fluid">
    <div class="table-responsive">
        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-6">
                        <h2>Manage <b>Clients</b></h2>
                    </div>
                    <div class="col-sm-6">
                        <!-- Delete Button -->
                        <!-- <button id="deleteBtn" class="btn btn-danger mx-2" onclick="deleteSelected()">Delete</button> -->
                        <a href="{{ route('clients.exportAll') }}" id="exportAllBtn" class="btn btn-success">Export All Excel</a>
                        <a href="#" id="exportSelectedBtn" class="btn btn-info" onclick="exportSelected()" style="display: none;">Export Selected Excel</a>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="masterCheckbox" class="client-checkbox-all" onclick="toggleAll(this)">
                        </th>
                        <!-- <th>ID</th> -->
                        <th>Name</th>
                        <th>Email</th>
                        <!-- <th>Message</th> -->
                        <th>Phone</th>
                        <th>Date & Time</th>
                        <th>Export</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($clients as $client)
                    <tr>
                        <td>
                            <div class="form-check p-0">
                                <input type="checkbox" class="client-checkbox client-checkbox-all" data-id="{{ $client->id }}" id="clientCheckbox{{ $client->id }}">
                                <label for="clientCheckbox{{ $client->id }}" style="margin-left: 5px; display: none">{{ $client->id }}</label>
                            </div>
                        </td>
                        <!-- <td>{{ $client->id }}</td> -->
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <!-- <td style="width: 25%;">{{ Str::limit($client->message, 50) }}</td> -->
                        <td>{{ $client->phone }}</td>
                        <td>{{ $client->created_at->format('M. d, Y h:i A') }}</td>
                        <td class="text-center">
                            <!-- <a href="#" class="export" data-toggle="modal" data-target="#editEmployeeModal" data-id="{{ $client->id }}">
                                <i class="material-icons" data-toggle="tooltip" title="Export">&#x1F4E4;</i>
                            </a> -->
                            <a href="#" class="export" data-toggle="modal" data-target="#editEmployeeModal" data-id="{{ $client->id }}"
                                data-name="{{ $client->name }}"
                                data-email="{{ $client->email }}"
                                data-phone="{{ $client->phone }}"
                                data-service="{{ $client->service }}"
                                data-subject="{{ $client->subject }}"
                                data-message="{{ $client->message }}" style="display: flex;">
                                <i class="material-icons" data-toggle="tooltip" title="Export">&#x1F4E4;</i>
                                <i class="fa fa-eye p-2" data-toggle="tooltip" title="View"></i>
                            </a>
                        </td>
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
                </tbody>
            </table>

            <!-- Show Modal HTML -->
            <div id="editEmployeeModal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form>
                            <div class="modal-header">						
                                <h4 class="modal-title">Client Details</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                            <div class="modal-body">
                                <!-- Form fields in rows -->
                                <div class="form-row">
                                    <div class="form-group form-group-half">
                                        <label>ID</label>
                                        <input class="form-control" id="modalClientId" readonly>
                                    </div>
                                    <div class="form-group form-group-half">
                                        <label>Name</label>
                                        <input class="form-control" id="modalClientName" readonly>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group form-group-half">
                                        <label>Email</label>
                                        <input class="form-control" id="modalClientEmail" readonly>
                                    </div>
                                    <div class="form-group form-group-half">
                                        <label>Phone</label>
                                        <input class="form-control" id="modalClientPhone" readonly>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group form-group-half">
                                        <label>Service</label>
                                        <input class="form-control" id="modalClientService" readonly>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group form-group-half">
                                        <label>Subject</label>
                                        <textarea class="form-control" id="modalClientSubject" readonly></textarea>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group form-group-half">
                                        <label>Message</label>
                                        <textarea class="form-control" id="modalClientMessage" readonly></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <a href="{{ route('clients.download', $client->id) }}" class="btn btn-secondary btn-sm">Download Client Document</a>
                                <a href="{{ route('clients.exportExcel', $client) }}" class="btn btn-info btn-sm">Export Excel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="clearfix">
                {{ $clients->links() }}
            </div>
        </div>
    </div>
</div>

<script>
    function deleteSelected() {
        const selectedClients = [];
        document.querySelectorAll('.client-checkbox:checked').forEach(checkbox => {
            selectedClients.push(checkbox.getAttribute('data-id'));
        });

        if (selectedClients.length > 0) {
            if (confirm('Are you sure you want to delete selected clients?')) {
                fetch('{{ route('clients.deleteMultiple') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedClients })
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Clients deleted successfully');
                        location.reload();
                    } else {
                        alert('An error occurred while deleting clients');
                    }
                })
                .catch(error => {
                    alert('An unexpected error occurred');
                });
            }
        } else {
            alert('No clients selected!');
        }
    }
    
    function toggleAll(masterCheckbox) {
        const checkboxes = document.querySelectorAll('.client-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = masterCheckbox.checked;
        });
    }

    function deleteSelected() {
        const selectedClients = [];
        document.querySelectorAll('.client-checkbox:checked').forEach(checkbox => {
            selectedClients.push(checkbox.getAttribute('data-id'));
        });

        if (selectedClients.length > 0) {
            if (confirm('Are you sure you want to delete selected clients?')) {
                fetch('{{ route('clients.deleteMultiple') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedClients })
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          alert('Clients deleted successfully');
                          location.reload();
                      } else {
                          alert('An error occurred while deleting clients');
                      }
                  })
                  .catch(error => {
                      alert('An unexpected error occurred');
                  });
            }
        } else {
            alert('No clients selected!');
        }
    }

    function exportSelected() {
        const selectedClients = [];
        document.querySelectorAll('.client-checkbox:checked').forEach(checkbox => {
            selectedClients.push(checkbox.getAttribute('data-id'));
        });

        if (selectedClients.length > 0) {
            // Redirect to the export route with selected IDs as a query parameter
            window.location.href = '{{ route("clients.exportSelected") }}' + '?ids=' + selectedClients.join(',');
        } else {
            alert('No clients selected for export!');
        }
    }

    // Function to toggle between "Export All" and "Export Selected"
    function updateExportButtonVisibility() {
        const checkboxes = document.querySelectorAll('.client-checkbox-all');
        const anyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);

        document.getElementById('exportAllBtn').style.display = anyChecked ? 'none' : 'inline-block';
        document.getElementById('exportSelectedBtn').style.display = anyChecked ? 'inline-block' : 'none';
    }

    // Attach the change event to all checkboxes to update the buttons when their state changes
    document.querySelectorAll('.client-checkbox-all').forEach(checkbox => {
        checkbox.addEventListener('change', updateExportButtonVisibility);
    });

    // Function to export selected clients
    function exportSelected() {
        const selectedClients = [];
        document.querySelectorAll('.client-checkbox-all:checked').forEach(checkbox => {
            selectedClients.push(checkbox.getAttribute('data-id'));
        });

        if (selectedClients.length > 0) {
            window.location.href = '{{ route("clients.exportSelected") }}' + '?ids=' + selectedClients.join(',');
        } else {
            alert('No clients selected for export!');
        }
    }
</script>

@endsection