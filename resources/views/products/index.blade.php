


@extends('layouts.app') <!-- Or whatever your master layout file is called -->

@section('content')
    <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 10px; margin-bottom: 20px; margin-left: 20px;">
        <h1 style="margin: 0; font-size: 28px; font-weight: bold; color: white; margin-top: 20px;">Products</h1>

        @if (Auth::check())
            <div style="display: flex; align-items: center; gap: 10px; color: white; font-size: 16px;">
                Logged in as: <strong>{{ Auth::user()->name }}</strong>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="background-color: #dc3545; color: white; padding: 8px 14px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
                        Logout
                    </button>
                </form>
            </div>
        @endif

        <a href="{{ route('product.create') }}" style="background-color: #28a745; color: white; padding: 10px 16px; text-decoration: none; border-radius: 5px; font-weight: bold;">
            Create a New Product
        </a>
    </div>

    @if(session()->has('Success'))
        <div class="message">{{ session('Success') }}</div>
    @endif

    <table id="product-table" class="table" style="margin-left:10px; width: 98%; align-items: center; color: white;">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
    </table>
@endsection


@push('styles')
    <style>
        /* Override DataTable text color */
        table.dataTable {
            color: white;
            background-color: #1e1e2f;
        }

        table.dataTable thead th {
            background-color: #333;
            color: #fff;
        }

        table.dataTable tbody td {
            background-color: #1e1e2f;
        }

        table.dataTable tr:hover td {
            background-color: #2a2a3d;
        }

        .dataTables_wrapper {
            color: white;
        }

        /* Style for buttons inside table */
        .btn {
            padding: 4px 8px;
            border: none;
            border-radius: 4px;
            color: white;
            text-decoration: none;
        }

        .btn-primary {
            background-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #a71d2a;
        }

        /* Search and pagination controls */
        .dataTables_filter input,
        .dataTables_length select {
            background-color: #333;
            color: white;
            border: 1px solid #555;
        }

        .dataTables_paginate .paginate_button {
            color: white !important;
        }

        .dataTables_info {
            color: white;
        }
        
    </style>
@endpush

@push('scripts')
    <!-- jQuery + DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet" />
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
    $(function () {
        $('#product-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('product.index') }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'qty', name: 'qty' },
                { data: 'price', name: 'price' },
                { data: 'description', name: 'description' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
    </script>
@endpush

