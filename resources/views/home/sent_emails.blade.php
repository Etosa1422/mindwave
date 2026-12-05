
@include('home.header')
<main class="main-content">
    <div class="content-wrapper">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <p class="text-uppercase small fw-semibold mb-1" style="color: #f97316;">Mindwave communications</p>
                <h1 class="h3 fw-bold mb-1">Sent emails</h1>
                <p class="text-muted mb-0">Review and manage messages sent from this panel.</p>
            </div>

            @if($emails->total() > 0)
                <form method="POST" action="{{ route('sent-emails.clear') }}" onsubmit="return confirm('Clear all sent emails? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash3 me-2"></i>Clear all
                    </button>
                </form>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 px-4 pt-4 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: #fff7ed; color: #f97316;">
                        <i class="bi bi-envelope-paper"></i>
                    </span>
                    <div>
                        <h2 class="h6 fw-bold mb-0">Email history</h2>
                        <small class="text-muted">{{ $emails->total() }} {{ \Illuminate\Support\Str::plural('email', $emails->total()) }}</small>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                @if($emails->count() > 0)
                    <div class="table-responsive mt-3">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-4">Recipient</th>
                                    <th scope="col">Subject</th>
                                    <th scope="col">Message</th>
                                    <th scope="col">Sent</th>
                                    <th scope="col" class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($emails as $email)
                                    <tr>
                                        <td class="ps-4 text-break">{{ $email->to }}</td>
                                        <td class="fw-semibold">{{ $email->subject }}</td>
                                        <td class="text-muted">{{ \Illuminate\Support\Str::limit($email->message, 60) }}</td>
                                        <td class="text-nowrap text-muted">{{ $email->created_at->format('d M Y, H:i') }}</td>
                                        <td class="text-end pe-4">
                                            <form method="POST" action="{{ route('sent-emails.destroy', $email) }}" onsubmit="return confirm('Delete this sent email?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Delete email to {{ $email->to }}">
                                                    <i class="bi bi-trash3 me-sm-1"></i><span class="d-none d-sm-inline">Delete</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center px-4 py-5">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 56px; height: 56px; background: #f1f5f9; color: #64748b;">
                            <i class="bi bi-envelope-open fs-4"></i>
                        </span>
                        <h3 class="h6 fw-bold">No emails sent yet</h3>
                        <p class="text-muted mb-3">Messages you send will appear here.</p>
                        <a href="{{ route('send.email') }}" class="btn btn-sm btn-primary" style="background-color: #1e3a8a; border-color: #1e3a8a;">
                            <i class="bi bi-send me-2"></i>Compose an email
                        </a>
                    </div>
                @endif
            </div>

            @if($emails->hasPages())
                <div class="card-footer bg-white border-0 px-4 py-3">
                    {{ $emails->links() }}
                </div>
            @endif
        </div>
    </div>
</main>
</div>

@include('home.footer')
