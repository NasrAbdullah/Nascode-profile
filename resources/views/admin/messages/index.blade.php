@extends('admin.layouts.app')

@section('title', 'Messages Center')
@section('page-name', 'Messages')

@section('content')
<div class="messages-page">

    @if(session('success'))
        <div class="messages-alert"><i class="fa-solid fa-circle-check"></i>{{ session('success') }}
            <button type="button" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <section class="messages-hero">
        <div class="messages-hero-content">
            <div class="messages-eyebrow"><span></span> NASCODE / COMMUNICATION CENTER</div>
            <h1>Your Inbox<span>.</span></h1>
            <p>Every conversation is an opportunity. Stay connected, manage inquiries, and never miss a message.</p>
            <div class="messages-hero-meta">
                <span><i class="fa-solid fa-shield-halved"></i> Private workspace</span>
                <span><i class="fa-solid fa-bolt"></i> Real-time database</span>
            </div>
        </div>
        <div class="messages-hero-art">
            <div class="messages-art-ring ring-one"></div>
            <div class="messages-art-ring ring-two"></div>
            <div class="messages-art-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
            <span class="messages-art-orbit orbit-one"><i class="fa-solid fa-paper-plane"></i></span>
            <span class="messages-art-orbit orbit-two"><i class="fa-solid fa-at"></i></span>
        </div>
    </section>

    <div class="messages-title-row">
        <div>
            <div class="messages-kicker">OVERVIEW</div>
            <h2>Communication overview</h2>
            <p>A complete view of your incoming conversations.</p>
        </div>
        <div class="messages-inbox-indicator"><span></span> INBOX ACTIVE</div>
    </div>

    <div class="messages-stats">
        <div class="message-stat-card">
            <div class="message-stat-icon"><i class="fa-solid fa-inbox"></i></div>
            <div><span>Total messages</span><strong>{{ number_format($stats['total']) }}</strong><small>All received messages</small></div>
        </div>
        <div class="message-stat-card unread-stat">
            <div class="message-stat-icon"><i class="fa-solid fa-envelope"></i></div>
            <div><span>Unread messages</span><strong>{{ number_format($stats['unread']) }}</strong><small>Waiting for your attention</small></div>
        </div>
        <div class="message-stat-card">
            <div class="message-stat-icon"><i class="fa-solid fa-envelope-open"></i></div>
            <div><span>Read messages</span><strong>{{ number_format($stats['read']) }}</strong><small>Already reviewed</small></div>
        </div>
        <div class="message-stat-card">
            <div class="message-stat-icon"><i class="fa-solid fa-calendar-day"></i></div>
            <div><span>Received today</span><strong>{{ number_format($stats['today']) }}</strong><small>Today's conversations</small></div>
        </div>
    </div>

    <section class="messages-inbox">
        <div class="messages-inbox-heading">
            <div>
                <div class="messages-kicker">YOUR COMMUNICATIONS</div>
                <h2>All conversations <span>{{ $messages->total() }}</span></h2>
            </div>
            <div class="messages-inbox-label"><i class="fa-solid fa-layer-group"></i> MESSAGE ARCHIVE</div>
        </div>

        <form method="GET" action="{{ route('admin.messages.index') }}" class="messages-toolbar">
            <div class="messages-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name, email, subject or message...">
            </div>
            <select name="status">
                <option value="">All messages</option>
                <option value="unread" @selected(request('status') === 'unread')>Unread only</option>
                <option value="read" @selected(request('status') === 'read')>Read only</option>
            </select>
            <button type="submit" class="messages-filter-btn"><i class="fa-solid fa-sliders"></i> Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.messages.index') }}" class="messages-clear-btn">Clear</a>
            @endif
        </form>

        @if($messages->count())
            <div class="messages-list">
                @foreach($messages as $message)
                    <article class="message-row {{ !$message->is_read ? 'message-unread' : '' }}">
                        <a href="{{ route('admin.messages.show', $message) }}" class="message-main-link">
                            <div class="message-avatar {{ !$message->is_read ? 'avatar-new' : '' }}">
                                {{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}
                            </div>
                            <div class="message-content">
                                <div class="message-sender-line">
                                    <h3>{{ $message->name }}</h3>
                                    @if(!$message->is_read)<span class="message-new-badge"><span></span> NEW</span>@endif
                                </div>
                                <div class="message-email">{{ $message->email }}</div>
                                <div class="message-subject">{{ $message->subject ?: 'No subject' }}</div>
                                <p>{{ \Illuminate\Support\Str::limit($message->message, 125) }}</p>
                            </div>
                            <div class="message-date">
                                <span>{{ $message->created_at->format('M d, Y') }}</span>
                                <strong>{{ $message->created_at->format('h:i A') }}</strong>
                                <span class="message-open-link">Open message <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                            </div>
                        </a>
                        <div class="message-row-actions">
                            <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                                @csrf @method('PATCH')
                                <button type="submit" title="{{ $message->is_read ? 'Mark as unread' : 'Mark as read' }}">
                                    <i class="fa-solid {{ $message->is_read ? 'fa-envelope' : 'fa-envelope-open' }}"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
                                  onsubmit="return confirm('Permanently delete this message?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="message-delete-btn" title="Delete message"><i class="fa-regular fa-trash-can"></i></button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="messages-pagination">{{ $messages->links() }}</div>
        @else
            <div class="messages-empty">
                <div class="messages-empty-icon"><i class="fa-solid fa-inbox"></i></div>
                <h3>Your inbox is clear</h3>
                <p>No messages match your current search. New contact form submissions will appear here.</p>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.messages.index') }}" class="messages-filter-btn">View all messages</a>
                @endif
            </div>
        @endif
    </section>
</div>
@endsection