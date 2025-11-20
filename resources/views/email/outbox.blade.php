@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-5 rounded shadow">

    <h2 class="text-xl font-semibold mb-4">Outbox</h2>

    @if($outbox->count() == 0)
        <p class="text-gray-600">Belum ada email terkirim.</p>
    @else
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-3 border">To</th>
                    <th class="p-3 border">Subject</th>
                    <th class="p-3 border">Status</th>
                    <th class="p-3 border">Sent At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($outbox as $mail)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border">{{ $mail->to_email }}</td>
                    <td class="p-3 border">{{ $mail->subject ?? '(tanpa subject)' }}</td>
                    <td class="p-3 border">
                        @if($mail->is_sent)
                            <span class="text-green-600 font-medium">Terkirim</span>
                        @else
                            <span class="text-red-600 font-medium">Gagal</span>
                        @endif
                    </td>
                    <td class="p-3 border">
                        {{ $mail->sent_at ? $mail->sent_at->format('d M Y H:i') : '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>
@endsection
