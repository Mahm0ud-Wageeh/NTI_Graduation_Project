@php
    $hasFlash = session('success') || session('error') || $errors->any();
@endphp

@if($hasFlash)
    <div class="flash-stack" style="margin-bottom: 24px; display: flex; flex-direction: column; gap: 10px;">

        @if(session('success'))
            <div class="flash-alert flash-success" style="display: flex; align-items: flex-start; gap: 10px; padding: 14px 16px; border-radius: 14px; background: rgba(34, 197, 94, 0.12); border: 1px solid rgba(34, 197, 94, 0.32); color: #a7f3c4; font-size: 0.95rem; font-weight: 650; line-height: 1.45;">
                <span style="font-size: 1.05rem; line-height: 1.3;">✔</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="flash-alert flash-error" style="display: flex; align-items: flex-start; gap: 10px; padding: 14px 16px; border-radius: 14px; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.32); color: #fca5a5; font-size: 0.95rem; font-weight: 650; line-height: 1.45;">
                <span style="font-size: 1.05rem; line-height: 1.3;">✕</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="flash-alert flash-errors" style="display: flex; align-items: flex-start; gap: 10px; padding: 14px 16px; border-radius: 14px; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.32); color: #fca5a5; font-size: 0.95rem; font-weight: 650; line-height: 1.45;">
                <span style="font-size: 1.05rem; line-height: 1.3;">⚠</span>
                <div>
                    <div style="font-weight: 800; color: #fecaca;">Please fix the following:</div>
                    <ul style="margin: 6px 0 0; padding-left: 18px; font-weight: 550;">
                        @foreach($errors->all() as $error)
                            <li style="margin: 2px 0;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

    </div>
@endif
