@php
    $fieldName = $fieldName ?? 'password';
    $fieldId = $fieldId ?? $fieldName;
    $label = $label ?? 'Password';
    $required = $required ?? false;
    $showSendEmail = $showSendEmail ?? ! isset($staff);
    $inputValue = old($fieldName);
@endphp
<div class="col-md-6 form-group mb-3">
    <label>{{ $label }} @if($required && !isset($staff))<span class="text-danger">*</span>@elseif(isset($staff))<span class="text-muted small">(leave blank to keep)</span>@endif</label>
    <div class="input-group">
        <input type="text"
               name="{{ $fieldName }}"
               id="{{ $fieldId }}"
               class="form-control crm-password-field"
               value="{{ $inputValue }}"
               autocomplete="new-password"
               {{ $required ? 'required minlength=8' : '' }}
               placeholder="{{ isset($staff) ? 'Leave blank to keep current' : 'Leave blank to auto-generate' }}">
        <div class="input-group-append">
            <button type="button" class="btn btn-outline-secondary crm-generate-password" data-target="#{{ $fieldId }}" title="Generate secure password">
                <i class="fas fa-key"></i> Generate
            </button>
            <button type="button" class="btn btn-outline-secondary crm-toggle-password" data-target="#{{ $fieldId }}" title="Show/hide password">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>
    <input type="hidden" name="generate_password" value="0" class="crm-generate-password-flag" data-for="{{ $fieldId }}">
    @if($showSendEmail)
    <div class="form-check mt-2">
        <input type="checkbox" name="send_credentials_email" value="1" class="form-check-input" id="send_credentials_email_{{ $fieldId }}" @checked(old('send_credentials_email', true))>
        <label class="form-check-label" for="send_credentials_email_{{ $fieldId }}">
            Send login details to email
        </label>
    </div>
    @elseif(isset($staff))
    <div class="form-check mt-2">
        <input type="checkbox" name="send_credentials_email" value="1" class="form-check-input" id="send_credentials_email_{{ $fieldId }}" @checked(old('send_credentials_email'))>
        <label class="form-check-label" for="send_credentials_email_{{ $fieldId }}">
            Email new password if you change it above
        </label>
    </div>
    @endif
</div>

@once
<script>
(function () {
    function generatePassword(length) {
        length = length || 12;
        var chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789';
        var out = '';
        if (window.crypto && window.crypto.getRandomValues) {
            var arr = new Uint32Array(length);
            window.crypto.getRandomValues(arr);
            for (var i = 0; i < length; i++) {
                out += chars[arr[i] % chars.length];
            }
        } else {
            for (var j = 0; j < length; j++) {
                out += chars[Math.floor(Math.random() * chars.length)];
            }
        }
        return out;
    }

    document.querySelectorAll('.crm-generate-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var sel = btn.getAttribute('data-target');
            var input = document.querySelector(sel);
            if (!input) return;
            input.type = 'text';
            input.value = generatePassword(12);
            input.dispatchEvent(new Event('input', { bubbles: true }));
            var flag = document.querySelector('.crm-generate-password-flag[data-for="' + input.id + '"]');
            if (flag) flag.value = '1';
        });
    });

    document.querySelectorAll('.crm-toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector(btn.getAttribute('data-target'));
            if (!input) return;
            var icon = btn.querySelector('i');
            if (input.type === 'password' || input.type === 'text') {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                if (icon) {
                    icon.classList.toggle('fa-eye', !show);
                    icon.classList.toggle('fa-eye-slash', show);
                }
            }
        });
    });

    document.querySelectorAll('.crm-password-field').forEach(function (input) {
        input.addEventListener('input', function () {
            var flag = document.querySelector('.crm-generate-password-flag[data-for="' + input.id + '"]');
            if (flag) flag.value = '0';
        });
    });
})();
</script>
@endonce
