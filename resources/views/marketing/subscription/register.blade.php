@extends('marketing.subscription.layout')

@section('title', 'Formulir Pendaftaran — SIMDES')

@section('content')
    <div class="subscription-heading">
        <div class="subscription-steps" aria-label="Tahapan berlangganan">
            <span class="done"><b>1</b> Pilih paket</span><i></i><span class="current"><b>2</b> Data pendaftaran</span><i></i><span><b>3</b> Pembayaran</span>
        </div>
        <span class="eyebrow">Pendaftaran wilayah</span>
        <h1>Siapkan SIMDES untuk <span>wilayahmu.</span></h1>
        <p>Lengkapi informasi pengelola dan wilayah. Paket serta periode pilihanmu sudah terisi otomatis.</p>
    </div>

    <div class="preview-notice"><i data-lucide="flask-conical"></i><span><strong>Pendaftaran berlangganan SIMULASI.</strong> Informasi wilayah, akun administrator, dan transaksi demo disimpan di database lokal untuk menguji alur. Password disimpan dalam bentuk hash. Pembayaran tidak sungguhan—jangan gunakan password yang dipakai di layanan lain.</span></div>

    <div class="subscription-grid">
        <form class="subscription-form" method="POST" action="{{ route('subscription.register.store') }}">
            @csrf
            <input type="hidden" name="plan" value="{{ $plan['slug'] }}">
            <input type="hidden" name="period" value="{{ $period }}">

            <fieldset class="form-section">
                <legend><span>01</span> Informasi wilayah</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="territory_name">Nama wilayah <em>*</em></label>
                        <input id="territory_name" name="territory_name" value="{{ old('territory_name') }}" placeholder="Contoh: RT 04 / RW 02" required maxlength="150" autocomplete="organization">
                        @error('territory_name')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="territory_type">Jenis wilayah <em>*</em></label>
                        <select id="territory_type" name="territory_type" required>
                            <option value="">Pilih jenis wilayah</option>
                            @foreach (['RT', 'RW', 'Perumahan', 'Desa/Kelurahan'] as $areaType)
                                <option value="{{ $areaType }}" @selected(old('territory_type') === $areaType)>{{ $areaType }}</option>
                            @endforeach
                        </select>
                        @error('territory_type')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="street_address">Jalan / alamat lengkap <em>*</em></label>
                        <input id="street_address" name="street_address" value="{{ old('street_address') }}" placeholder="Nama jalan, nomor rumah, atau alamat wilayah." required maxlength="300" autocomplete="street-address">
                        @error('street_address')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="village">Desa / Kelurahan <em>*</em></label>
                        <input id="village" name="village" value="{{ old('village') }}" placeholder="Nama desa atau kelurahan" required maxlength="150" autocomplete="address-level4">
                        @error('village')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="district">Kecamatan <em>*</em></label>
                        <input id="district" name="district" value="{{ old('district') }}" placeholder="Nama kecamatan" required maxlength="150" autocomplete="address-level3">
                        @error('district')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="regency">Kabupaten / Kota <em>*</em></label>
                        <input id="regency" name="regency" value="{{ old('regency') }}" placeholder="Nama kabupaten atau kota" required maxlength="150" autocomplete="address-level2">
                        @error('regency')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="province">Provinsi <em>*</em></label>
                        <input id="province" name="province" value="{{ old('province') }}" placeholder="Nama provinsi" required maxlength="150" autocomplete="address-level1">
                        @error('province')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field field-wide">
                        <label for="territory_details">Informasi tambahan <span>(Opsional)</span></label>
                        <textarea id="territory_details" name="territory_details" rows="2" placeholder="Contoh: jumlah lingkungan atau catatan lainnya." maxlength="1000">{{ old('territory_details') }}</textarea>
                        @error('territory_details')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field field-wide">
                        <label for="tenant_slug">Alamat subdomain wilayah <em>*</em></label>
                        <div class="input-with-suffix"><input id="tenant_slug" name="tenant_slug" value="{{ old('tenant_slug') }}" placeholder="banjarsariwetanrw2" required minlength="3" maxlength="63" pattern="[a-z0-9](?:[a-z0-9-]*[a-z0-9])?" autocomplete="off"><span>.{{ $tenantDomainSuffix }}</span></div>
                        <small class="field-hint">Gunakan huruf kecil, angka, atau tanda hubung. Alamat lengkap: nama subdomain.{{ $tenantDomainSuffix }}</small>
                        @error('tenant_slug')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend><span>02</span> Informasi pengelola</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="administrator_name">Nama lengkap <em>*</em></label>
                        <input id="administrator_name" name="administrator_name" value="{{ old('administrator_name') }}" placeholder="Nama pengelola wilayah" required maxlength="150" autocomplete="name">
                        @error('administrator_name')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="email">Email <em>*</em></label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required maxlength="255" autocomplete="email">
                        @error('email')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="whatsapp">Nomor WhatsApp <em>*</em></label>
                        <div class="input-with-icon"><i data-lucide="phone"></i><input id="whatsapp" type="tel" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="+62 812 3456 7890" required maxlength="20" autocomplete="tel"></div>
                        @error('whatsapp')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend><span>03</span> Informasi akun</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="username">Username <em>*</em></label>
                        <input id="username" name="username" value="{{ old('username') }}" placeholder="Contoh: admin-rt04" required minlength="3" maxlength="30" pattern="[A-Za-z0-9_-]+" autocomplete="username">
                        @error('username')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="password">Password <em>*</em></label>
                        <div class="password-input"><input id="password" type="password" name="password" placeholder="Masukkan password" required minlength="8" autocomplete="new-password"><button class="password-toggle" type="button" data-password-toggle="password" data-password-label="password" aria-label="Tampilkan password" aria-pressed="false"><i data-lucide="eye" class="password-toggle-eye" aria-hidden="true"></i><i data-lucide="eye-off" class="password-toggle-eye-off" aria-hidden="true"></i></button></div>
                        <small class="field-hint">Minimal 8 karakter.</small>
                        @error('password')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Konfirmasi Password <em>*</em></label>
                        <div class="password-input"><input id="password_confirmation" type="password" name="password_confirmation" placeholder="Masukkan kembali password" required minlength="8" autocomplete="new-password"><button class="password-toggle" type="button" data-password-toggle="password_confirmation" data-password-label="konfirmasi password" aria-label="Tampilkan konfirmasi password" aria-pressed="false"><i data-lucide="eye" class="password-toggle-eye" aria-hidden="true"></i><i data-lucide="eye-off" class="password-toggle-eye-off" aria-hidden="true"></i></button></div>
                        <small class="field-hint">Masukkan kembali password yang sama.</small>
                        @error('password_confirmation')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
            </fieldset>

            <div class="consent-field">
                <label class="consent-label" for="terms_accepted">
                    <input id="terms_accepted" name="terms_accepted" type="checkbox" value="1" required @checked(old('terms_accepted'))>
                    <span>Saya menyetujui Syarat dan Ketentuan serta Kebijakan Privasi SIMDES.</span>
                </label>
                @error('terms_accepted')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-actions">
                <p><i data-lucide="lock-keyhole"></i> Password akan di-hash dan disimpan sebagai kredensial akun administrator SIMDES.</p>
                <button class="button button-primary" type="submit">Lanjut ke ringkasan pembayaran <i data-lucide="arrow-right"></i></button>
            </div>
        </form>

        <div class="subscription-aside">
            @include('marketing.subscription._summary')
            <div class="aside-help"><i data-lucide="life-buoy"></i><span><strong>Perlu informasi?</strong><small>Alur ini masih pratinjau dan belum memproses pendaftaran.</small></span></div>
        </div>
    </div>
@endsection
