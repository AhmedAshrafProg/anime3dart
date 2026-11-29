@extends('admin.layouts.app')

@section('content')

<style>
.message-page {
    padding: 25px;
    background: #f3f9ff;
    min-height: 85vh;
}

.message-card {
    background: white;
    max-width: 850px;
    margin: 20px auto;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 8px 30px #123b7510;
}

.message-card h2 {
    color: #123b75;
    font-weight: 800;
    margin-bottom: 25px;
}

.message-field {
    margin-bottom: 22px;
}

.message-field label {
    display: block;
    color: #079fe8;
    font-weight: 800;
    margin-bottom: 8px;
}

.message-field p {
    background: #f4faff;
    padding: 14px;
    border-radius: 10px;
    color: #345476;
    margin: 0;
    overflow-wrap: anywhere;
}

.message-description {
    min-height: 150px;
    white-space: pre-wrap;
}

.message-back {
    display: inline-block;
    padding: 11px 20px;
    background: #078fe8;
    color: white;
    border-radius: 25px;
    text-decoration: none;
    margin-bottom: 15px;
}

@media(max-width:600px) {
    .message-card { padding: 20px; }
    .message-page { padding: 10px; }
}
</style>

<div class="message-page">

    <a href="{{ route('admin.contacts.index') }}"
       class="message-back">
        ← Back to Messages
    </a>

    <div class="message-card">

        <h2>Message Details 💌</h2>

        <div class="message-field">
            <label>Username</label>
            <p>{{ $contact->username }}</p>
        </div>

        <div class="message-field">
            <label>Email Address</label>
            <p>
                <a href="mailto:{{ $contact->email }}">
                    {{ $contact->email }}
                </a>
            </p>
        </div>

        <div class="message-field">
            <label>Subject</label>
            <p>{{ $contact->subject }}</p>
        </div>

        <div class="message-field">
            <label>Message Description</label>
            <p class="message-description">{{ $contact->description }}</p>
        </div>

        <div class="message-field">
            <label>Received At</label>
            <p>{{ $contact->created_at->format('d M Y - h:i A') }}</p>
        </div>

        <a href="mailto:{{ $contact->email }}?subject={{ urlencode('Re: '.$contact->subject) }}"
           class="message-back">
            ✉ Reply via Email
        </a>

    </div>

</div>

@endsection
