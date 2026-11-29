@extends('admin.layout')

@section('content')

<style>
.contacts-page {
    padding: 25px;
    background: #f3f9ff;
    min-height: 85vh;
}

.contacts-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.contacts-heading h2 {
    color: #123b75;
    font-weight: 800;
}

.contact-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.contact-stat {
    background: white;
    padding: 23px;
    border-radius: 17px;
    box-shadow: 0 5px 20px #123b750c;
    border-left: 4px solid #08a8ed;
}

.contact-stat h3 {
    color: #079fe8;
    font-size: 27px;
    margin: 0;
    font-weight: 800;
}

.contact-stat p {
    color: #7185a1;
    margin: 5px 0 0;
}

.contacts-card {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 5px 20px #123b750c;
    overflow-x: auto;
}

.contacts-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

.contacts-table th {
    background: #eff8ff;
    color: #164278;
    padding: 15px;
    text-align: left;
}

.contacts-table td {
    padding: 16px 15px;
    border-bottom: 1px solid #edf3f9;
    color: #435c7c;
}

.contacts-table tr:hover td {
    background: #f8fcff;
}

.contact-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.unread {
    color: #0876ce;
    background: #e5f5ff;
}

.read {
    color: #13844f;
    background: #e4fff1;
}

.contact-action {
    display: inline-block;
    text-decoration: none;
    border: none;
    border-radius: 8px;
    padding: 8px 13px;
    background: #078fe8;
    color: white;
    cursor: pointer;
}

.contact-delete {
    background: #fff0f0;
    color: #dc3545;
}

@media(max-width:600px) {
    .contacts-page { padding: 12px; }
    .contacts-card { padding: 12px; }
    .contact-stats { gap: 10px; }
}
</style>

<div class="contacts-page">

    <div class="contacts-heading">
        <div>
            <h2>Contact Messages 💌</h2>
            <p style="color:#7185a1">
                Manage messages sent by your website visitors.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div style="padding:14px;background:#e4fff1;
                    color:#087d47;border-radius:12px;margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="contact-stats">

        <div class="contact-stat">
            <h3>{{ $totalMessages }}</h3>
            <p>Total Messages</p>
        </div>

        <div class="contact-stat">
            <h3>{{ $unreadMessages }}</h3>
            <p>Unread Messages</p>
        </div>

    </div>

    <div class="contacts-card">

        <h3 style="color:#123b75;margin-bottom:20px;">
            Received Messages
        </h3>

        <table class="contacts-table">

            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($contacts as $contact)

                    <tr>
                        <td>{{ $contact->username }}</td>

                        <td>{{ $contact->email }}</td>

                        <td>{{ $contact->subject }}</td>

                        <td>{{ $contact->created_at->format('d M Y') }}</td>

                        <td>
                            @if($contact->is_read)
                                <span class="contact-badge read">
                                    Read
                                </span>
                            @else
                                <span class="contact-badge unread">
                                    New
                                </span>
                            @endif
                        </td>

                        <td>
                            <a class="contact-action"
                               href="{{ route('admin.contacts.show', $contact) }}">
                                View
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.contacts.destroy', $contact) }}"
                                  style="display:inline"
                                  onsubmit="return confirm('Delete this message?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="contact-action contact-delete">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            style="text-align:center;padding:35px;">
                            📭 No messages received yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div style="margin-top:20px;">
            {{ $contacts->links() }}
        </div>

    </div>

</div>

@endsection
