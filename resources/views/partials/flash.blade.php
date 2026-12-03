@if(session('success') || $errors->has('status'))
    <div class="toast-container" aria-label="Notifikasi">
        @if(session('success'))
            <div class="toast toast-success" role="status" aria-live="polite" data-toast data-auto-dismiss>
                <span class="toast-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg>
                </span>
                <div class="toast-content">
                    <strong>Berhasil</strong>
                    <p>{{ session('success') }}</p>
                </div>
                <button class="toast-close" type="button" data-dismiss-toast aria-label="Tutup notifikasi">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg>
                </button>
                <span class="toast-progress" aria-hidden="true"></span>
            </div>
        @endif

        @if($errors->has('status'))
            <div class="toast toast-error" role="alert" aria-live="assertive" data-toast>
                <span class="toast-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 9v4m0 4h.01"/><circle cx="12" cy="12" r="10"/></svg>
                </span>
                <div class="toast-content">
                    <strong>Perlu diperiksa</strong>
                    <p>{{ $errors->first('status') }}</p>
                </div>
                <button class="toast-close" type="button" data-dismiss-toast aria-label="Tutup notifikasi">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
    </div>
@endif
