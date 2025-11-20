@extends('layouts.app')

@section('content')
    <div class="bg-white p-4 rounded shadow max-w-2xl mx-auto">
        <h2 class="text-lg font-medium mb-4">Kirim Email</h2>

        <form action="{{ route('mails.store') }}" method="POST" id="mailForm">
            @csrf

            <div class="mb-3">
                <label class="block text-sm font-medium">To</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border px-3 py-2 rounded required placeholder="recipient@example.com">
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" class="w-full border px-3 py-2 rounded"placeholder="(Optional)">
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Message</label>
                <textarea name="message" id="message" rows="10" class="w-full border px-3 py-2 rounded"required>{{ old('message') }}</textarea>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                    Kirim
                </button>

                <button type="button" id="previewBtn" class="bg-gray-200 px-4 py-2 rounded">
                    Preview
                </button>

                <a href="{{ route('mails.index') }}" class="text-sm text-gray-600 ml-auto">Batal</a>
            </div>
        </form>


        <!-- PREVIEW MODAL -->
        <div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
            <div class="bg-white rounded shadow-xl max-w-3xl w-full overflow-auto">

                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="font-semibold">Preview Email</h3>
                    <button id="closePreview" class="text-gray-600">✕</button>
                </div>

                <div class="p-4">
                    <p class="text-sm text-gray-600">To: <span id="previewTo"></span></p>
                    <p class="text-sm text-gray-600">Subject: <span id="previewSubject"></span></p>

                    <hr class="my-3">

                    <div id="previewBody" class="prose max-w-none whitespace-pre-wrap"></div>
                </div>

                <div class="p-4 border-t flex justify-end">
                    <button id="sendFromPreview" class="bg-blue-600 text-white px-4 py-2 rounded">
                        Kirim
                    </button>

                    <button id="closePreview2" class="ml-2 px-4 py-2 rounded border">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

    </div>

    <script>
        const previewBtn = document.getElementById('previewBtn');
        const previewModal = document.getElementById('previewModal');
        const closePreview = document.getElementById('closePreview');
        const closePreview2 = document.getElementById('closePreview2');
        const sendFromPreview = document.getElementById('sendFromPreview');
        const mailForm = document.getElementById('mailForm');

        function showPreview() {
            const to = document.querySelector('input[name=email]').value.trim();
            const subject = document.querySelector('input[name=subject]').value.trim();
            const message = document.getElementById('message').value.trim();

            if (!to) {
                alert('Masukkan alamat email tujuan sebelum preview.');
                return;
            }

            document.getElementById('previewTo').textContent = to || '(no recipient)';
            document.getElementById('previewSubject').textContent = subject || '(no subject)';
            document.getElementById('previewBody').textContent = message || '';

            previewModal.classList.remove('hidden');
            previewModal.classList.add('flex');
        }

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
