@extends('layouts.site')

@section('content')

<style>
.contact-section {
    padding: 75px 20px;
    background: linear-gradient(135deg, #eaf8ff, #f8fcff);
    min-height: 80vh;
}

.contact-container {
    max-width: 1100px;
    margin: auto;
    display: grid;
    grid-template-columns: 0.85fr 1.15fr;
    gap: 35px;
    align-items: center;
}

.contact-info {
    background: linear-gradient(145deg, #079fe8, #0752b8);
    color: white;
    padding: 45px 35px;
    border-radius: 25px;
    box-shadow: 0 15px 35px #078fe833;
}

.contact-info h2 {
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 15px;
}

.contact-info p {
    line-height: 1.8;
    color: #e4f6ff;
}

.contact-icon {
    font-size: 65px;
    margin-bottom: 20px;
}

.contact-form {
    background: white;
    padding: 40px;
    border-radius: 25px;
    box-shadow: 0 10px 35px #0b477b12;
}

.contact-form h2 {
    color: #123b75;
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 8px;
}

.contact-form .subtitle {
    color: #7185a1;
    margin-bottom: 25px;
}

.contact-form label {
    display: block;
    color: #153c70;
    font-weight: 700;
    margin-bottom: 8px;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #d9eafa;
    background: #f8fcff;
    border-radius: 12px;
    margin-bottom: 20px;
    outline: none;
    transition: .3s;
    color: #123b75;
}

.contact-form input:focus,
.contact-form textarea:focus {
    border-color: #079fe8;
    box-shadow: 0 0 0 3px #079fe81c;
}

.contact-form textarea {
    resize: vertical;
    min-height: 140px;
}

.contact-submit {
    border: none;
    width: 100%;
    padding: 15px;
    border-radius: 30px;
    color: white;
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
    background: linear-gradient(90deg, #05b8ed, #0876dc);
    transition: .3s;
}

.contact-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px #078fe844;
}

.contact-alert {
    padding: 14px;
    border-radius: 12px;
    margin-bottom: 20px;
}

@media(max-width: 768px) {
    .contact-container {
        grid-template-columns: 1fr;
    }

    .contact-form {
        padding: 25px 20px;
    }
}
</style>

<section class="contact-section">
    <div class="contact-container">

        <div class="contact-info">
            <div class="contact-icon">💌</div>

            <h2>Let's Talk!</h2>

            <p>
                Have a question, suggestion, or just want to
                talk about anime art? We'd love to hear from you!
            </p>

            <p style="margin-top:30px;">
                🎨 Anime Art Studio<br><br>
                💙 Creativity starts with a message.
            </p>
        </div>

        <div class="contact-form">

            <h2>Contact Us</h2>

            <p class="subtitle">
                Send us a message and we'll be happy to hear from you.
            </p>

            @if(session('success'))
                <div class="contact-alert"
                     style="background:#e4fff1;color:#087d47;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="contact-alert"
                     style="background:#fff0f0;color:#d32f2f;">
                    <ul style="margin:0;padding-left:20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}"
                  method="POST">

                @csrf

                <label>Username</label>
                <input type="text"
                       name="username"
                       value="{{ old('username') }}"
                       placeholder="Enter your name"
                       maxlength="100"
                       required>

                <label>Email Address</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="example@email.com"
                       maxlength="255"
                       required>

                <label>Subject</label>
                <input type="text"
                       name="subject"
                       value="{{ old('subject') }}"
                       placeholder="What is your message about?"
                       maxlength="255"
                       required>

                <label>Message Description</label>
                <textarea name="description"
                          placeholder="Write your message here..."
                          minlength="10"
                          maxlength="5000"
                          required>{{ old('description') }}</textarea>

                <button type="submit" class="contact-submit">
                    Send Message ✉
                </button>

            </form>
        </div>

    </div>
</section>

@endsection
