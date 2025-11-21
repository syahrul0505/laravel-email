@extends('layouts.app')
<link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">

@section('content')
<div class="bg-white p-4 rounded shadow max-w-2xl mx-auto">
    <h2 class="text-lg font-medium mb-4">Add User</h2>

    <form action="{{ route('users.update',$user->id) }}" method="POST" id="mailForm">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="block text-sm font-medium">Name</label>
            <input type="text" name="name" value="{{  $user->name ?? old('name') }}" class="w-full border px-3 py-2 rounded" placeholder="Ex: John Doe">
        </div>

        <div class="mb-3">
            <label class="block text-sm font-medium">Email</label>
            <input type="text" name="email" value="{{ $user->email ?? old('email') }}" class="w-full border px-3 py-2 rounded" placeholder="Ex: xxx@gmail.com">
        </div>

        <div class="mb-3">
            <label class="block text-sm font-medium">Old Password</label>
            <input type="password" name="old_password" value="{{  old('password') }}" class="w-full border px-3 py-2 rounded" placeholder="********">
        </div>

        <div class="mb-3">
            <label class="block text-sm font-medium">New Password</label>
            <input type="password" name="new_password" value="{{  old('password') }}" class="w-full border px-3 py-2 rounded" placeholder="********">
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Kirim
            </button>

            <a href="{{ route('mails.index') }}" class="bg-pink-500 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded">Batal</a>
        </div>
    </form>


</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

<script>
    new TomSelect('#select-user', {
        placeholder: "Cari user...",
        allowEmptyOption: true,
        create: false
    });
</script>


<script>
    const previewBtn = document.getElementById('previewBtn');
    const previewModal = document.getElementById('previewModal');
    const closePreview = document.getElementById('closePreview');
    const closePreview2 = document.getElementById('closePreview2');
    const sendFromPreview = document.getElementById('sendFromPreview');
    const mailForm = document.getElementById('mailForm');


    function closeModal() {
        previewModal.classList.add('hidden');
        previewModal.classList.remove('flex');
    }

    previewBtn.addEventListener('click', showPreview);
    closePreview.addEventListener('click', closeModal);
    closePreview2.addEventListener('click', closeModal);

    sendFromPreview.addEventListener('click', () => {
        sendFromPreview.disabled = true; // cegah double submit
        mailForm.submit();
    });

    // klik luar modal untuk close
    previewModal.addEventListener('click', (e) => {
        if (e.target === previewModal) closeModal();
    });

    // tombol ESC close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !previewModal.classList.contains('hidden')) {
            closeModal();
        }
    });
</script>
@endsection
