@extends('admin.layouts.app')

@section('title', 'Message Details')
@section('page-name', 'Message Details')

@section('content')
<div class="messages-page">
    <a href="{{ route('admin.messages.index') }}" class="message-back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to inbox
    </a>

    <section class="message-detail-card">
        <div class="message-detail-top">
            <div>
                <div class="messages-kicker">INCOMING COMMUNICATION / #{{ str_pad($message->id, 5, '0', STR_PAD_LEFT) }}</div>
                <h1>{{ $message->subject ?: 'No subject' }}</h1>
                <p>Received {{ $message->created_at->format('F d, Y \a\t h:i A') }}</p>
            </div>
            <span class="message-detail-status {{ $message->is_read ? 'read' : 'unread' }}">
                <span></span>{{ $message->is_read ? 'READ' : 'UNREAD' }}
            </span>
        </div>

        <div class="message-sender-card">
            <div class="message-avatar avatar-new">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</div>
            <div class="message-sender-details">
                <strong>{{ $message->name }}</strong>
                <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
            </div>
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . ($message->subject ?: 'Your message')) }}" class="message-reply-button">
                <i class="fa-solid fa-reply"></i> Reply via email
            </a>
        </div>

        <div class="message-body-label"><i class="fa-solid fa-message"></i> MESSAGE CONTENT</div>
        <div class="message-body-content">{{ $message->message }}</div>

        <div class="message-detail-actions">
            <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                @csrf @method('PATCH')
                <button type="submit" class="message-secondary-button">
                    <i class="fa-solid fa-envelope"></i>
                    Mark as {{ $message->is_read ? 'unread' : 'read' }}
                </button>
            </form>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
                  onsubmit="return confirm('Permanently delete this message?')">
                @csrf @method('DELETE')
                <button type="submit" class="message-danger-button"><i class="fa-regular fa-trash-can"></i> Delete message</button>
            </form>
        </div>
    </section>
</div>
@endsection