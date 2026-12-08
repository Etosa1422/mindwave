@include('home.header')

<main class="main-content">
    <div class="content-wrapper">
        <div class="mb-4">
            <p class="text-uppercase small fw-semibold mb-1" style="color: #f97316;">Mindwave communications</p>
            <h1 class="h3 fw-bold mb-1">Compose an email</h1>
            <p class="text-muted mb-0">Send a branded update to your community.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-lg-5">
                <form action="{{ route('send.email.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="to" class="form-label fw-semibold">Recipient emails</label>
                            <textarea
                                id="to"
                                name="to"
                                rows="3"
                                class="form-control @error('to') is-invalid @enderror"
                                placeholder="name@example.com, another@example.com"
                                required
                            >{{ old('to') }}</textarea>
                            @error('to')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Separate addresses with commas, semicolons, or new lines. Each recipient gets a separate email.</div>
                        </div>

                        <div class="col-12">
                            <label for="cc" class="form-label fw-semibold">CC <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea
                                id="cc"
                                name="cc"
                                rows="2"
                                class="form-control @error('cc') is-invalid @enderror"
                                placeholder="copy@example.com"
                            >{{ old('cc') }}</textarea>
                            @error('cc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Separate addresses with commas, semicolons, or new lines. CC recipients are included on each email.</div>
                        </div>

                        <div class="col-12">
                            <label for="reply_to_email" class="form-label fw-semibold">Reply-to address <span class="text-muted fw-normal">(optional)</span></label>
                            <input
                                id="reply_to_email"
                                type="email"
                                name="reply_to_email"
                                value="{{ old('reply_to_email') }}"
                                class="form-control @error('reply_to_email') is-invalid @enderror"
                                maxlength="254"
                                placeholder="hiring@example.com"
                            >
                            @error('reply_to_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Replies go to this address. The email is sent from your configured address ({{ config('mail.from.address') }}), which must be authorized by your email provider.</div>
                        </div>

                        <div class="col-12">
                            <label for="subject" class="form-label fw-semibold">Subject</label>
                            <input
                                id="subject"
                                type="text"
                                name="subject"
                                value="{{ old('subject') }}"
                                class="form-control @error('subject') is-invalid @enderror"
                                placeholder="Add a clear subject"
                                maxlength="255"
                                required
                            >
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="message" class="form-label fw-semibold">Message</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="8"
                                class="form-control @error('message') is-invalid @enderror"
                                placeholder="Write your message..."
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Your message will be included in the Mindwave email template.</div>
                        </div>

                        <div class="col-12">
                            <label for="attachment" class="form-label fw-semibold">Attachment <span class="text-muted fw-normal">(optional)</span></label>
                            <input
                                id="attachment"
                                type="file"
                                name="attachment"
                                class="form-control @error('attachment') is-invalid @enderror"
                                aria-describedby="attachment-help"
                            >
                            <div id="attachment-help" class="form-text">Attach one file, up to 10 MB.</div>
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4" style="background-color: #1e3a8a; border-color: #1e3a8a;">
                                <i class="bi bi-send me-2"></i>Send email
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
</div>

@include('home.footer')
