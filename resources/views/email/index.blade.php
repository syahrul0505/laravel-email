@extends('layouts.app')

@section('content')
    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-lg font-medium mb-4">Outbox</h2>

        <table class="w-full table-auto">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">To</th>
                    <th class="py-2">Subject</th>
                    <th class="py-2">Status</th>
                    <th class="py-2">Sent At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($email as $mail)
                    <tr class="border-b">
                        <td class="py-2">{{ $mail->to_email }}</td>
                        <td class="py-2">{{ $mail->subject }}</td>
                        <td class="py-2">{{ $mail->is_sent ? 'Sent' : 'Pending' }}</td>
                        <td class="py-2">{{ $mail->sent_at ? $mail->sent_at->format('Y-m-d H:i') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-center">Tidak ada pesan</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $email->links() }}</div>
    </div>
@endsection