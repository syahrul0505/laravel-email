@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow">
    <header class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">User</h1>
        <nav class="space-x-3">
            <a class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded users-add" href="{{ route('users.create') }}">Add Data</a>
        </nav>
    </header>
    <h2 class="text-lg font-medium mb-4">Outbox</h2>

    <table id="user-table" class="w-full table-auto">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">No</th>
                <th class="py-2">Name</th>
                <th class="py-2">Email</th>
                <th class="py-2">Action</th>
            </tr>
        </thead>
    </table>

</div>

<!-- DELETE MODAL -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center">
    <div class="bg-white p-6 rounded shadow-lg w-full max-w-sm">

        <h2 class="text-lg font-bold mb-4">Konfirmasi Hapus</h2>
        <p class="mb-4">Apakah Anda yakin ingin menghapus user ini?</p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-400 text-white rounded">
                    Batal
                </button>

                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">
                    Hapus
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        // getData
        $('#user-table').DataTable({
            processing: true,
            serverSide:true,
            ajax: {
            url: "{{ route('users.get-data') }}",
                error: function(xhr, textStatus, errorThrown) {
                    $('#materials-table').DataTable().clear().draw(); 
                    console.log(xhr.responseText); 
                    alert('There was an error fetching data. Please try again later.'); 
                }
            },
            columns: [
                {
                        "data": 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                },
                {data: 'name', name:'name'},
                {data: 'email', name:'email'},
                {data: 'action', name:'action'},
            ],
            "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-sm-12 col-md-6 d-flex justify-content-md-end justify-content-center mt-md-0 mt-3'f<'toolbar align-self-center'>>>>" +
            "<'table-responsive'tr>" +
            "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
            "oLanguage": {
                "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing page _PAGE_ of _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
            "sLengthMenu": "Results :  _MENU_",
            },
            "stripeClasses": [],
            "lengthMenu": [10, 20, 50],
            "pageLength": 10
        });

    });

    // Modal Delete
    function openModal(id) {
        // Set action sesuai route users.destroy
        document.getElementById('deleteForm').action = "/users/" + id;

        // tampilkan modal
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteModal').classList.add('flex');
    }

    function closeModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.getElementById('deleteModal').classList.remove('flex');
    }

    $(document).on('click', '.materials-delete-table', function () {
        let id = $(this).data('id'); // ambil ID user
        openModal(id);
    });
</script>