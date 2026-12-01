<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8FAFC">
    <title>Masuk · QAtester</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f6f7fb;color:#202235;font:14px 'DM Sans',sans-serif;display:grid;place-items:center;padding:24px}.login-shell{width:min(100%,980px);min-height:590px;display:grid;grid-template-columns:1fr 1fr;background:#fff;border:1px solid #eeeef4;border-radius:22px;overflow:hidden;box-shadow:0 24px 70px #292a4010}.brand-side{position:relative;overflow:hidden;background:#7164e8;padding:38px;color:white;display:flex;flex-direction:column}.brand{display:flex;align-items:center;gap:10px;font:800 18px Manrope,sans-serif;letter-spacing:-.5px}.brand-mark{width:34px;height:34px;display:grid;place-items:center;background:#ffffff25;border:1px solid #ffffff35;border-radius:11px}.brand-mark svg{width:20px}.brand-side-copy{position:relative;z-index:1;margin-top:auto;margin-bottom:auto;padding:58px 8px 42px}.brand-side-copy .kicker{font-size:10px;letter-spacing:1.6px;text-transform:uppercase;color:#dfdcff;font-weight:700}.brand-side-copy h1{font:800 clamp(27px,3.4vw,38px)/1.2 Manrope,sans-serif;letter-spacing:-1.5px;max-width:350px;margin:15px 0}.brand-side-copy p{max-width:340px;color:#e5e2ff;line-height:1.75;font-size:13px;margin:0}.decor{position:absolute;border:1px solid #ffffff1f;border-radius:50%;width:350px;height:350px;right:-180px;top:68px}.decor:before,.decor:after{content:'';position:absolute;border:1px solid #ffffff19;border-radius:50%;inset:26px}.decor:after{inset:53px}.decor-dot{position:absolute;width:96px;height:96px;border-radius:27px;background:#ffffff12;right:51px;bottom:62px;transform:rotate(18deg)}.brand-footer{font-size:10px;color:#e2dfff}.form-side{padding:58px clamp(28px,6vw,72px);display:flex;flex-direction:column;justify-content:center}.form-inner{width:100%;max-width:345px;margin:0 auto}.form-heading .eyebrow{color:#7164e8;font-size:10px;text-transform:uppercase;font-weight:700;letter-spacing:1.25px}.form-heading h2{font:800 27px Manrope,sans-serif;letter-spacing:-.8px;margin:9px 0 7px}.form-heading p{color:#9295a7;font-size:12px;margin:0 0 28px}.field{margin-bottom:17px}.field label{display:block;font-size:11px;font-weight:700;color:#515367;margin-bottom:7px}.field input{width:100%;height:43px;border:1px solid #e7e7ef;border-radius:9px;padding:0 12px;color:#34364b;font:12px 'DM Sans',sans-serif;outline:none;transition:border-color .15s,box-shadow .15s}.field input:focus{border-color:#8b81ed;box-shadow:0 0 0 3px #7164e817}.field input::placeholder{color:#b2b3bf}.form-options{display:flex;justify-content:space-between;align-items:center;margin:3px 0 21px;font-size:10px;color:#77798b}.remember{display:flex;align-items:center;gap:7px;cursor:pointer}.remember input{accent-color:#7164e8;width:14px;height:14px;margin:0}.submit-btn{height:44px;width:100%;border:0;border-radius:9px;background:#7164e8;color:#fff;font-weight:700;font-size:12px;box-shadow:0 6px 14px #7164e82e;transition:background .15s}.submit-btn:hover{background:#6255db}.error-box{background:#fff1f2;border:1px solid #ffe0e4;color:#bd4757;border-radius:8px;padding:10px 12px;font-size:11px;line-height:1.5;margin:-8px 0 17px}.form-note{font-size:10px;color:#a0a2af;text-align:center;margin-top:22px}.mobile-brand{display:none}
        @media(max-width:700px){body{padding:14px}.login-shell{width:min(100%,430px);min-height:0;grid-template-columns:1fr;border-radius:17px}.brand-side{display:none}.form-side{padding:44px 27px}.mobile-brand{display:flex;align-items:center;gap:9px;font:800 17px Manrope,sans-serif;color:#202235;margin-bottom:38px}.mobile-brand .brand-mark{color:#fff;background:#7164e8;border-color:#7164e8}.form-heading h2{font-size:25px}}
        body{background:#F8FAFC;color:#0F172A}.brand-side,.submit-btn{background:#0F766E}.form-heading .eyebrow{color:#0F766E}.field input:focus{border-color:#0F766E;box-shadow:0 0 0 3px #0F766E17}.remember input{accent-color:#0F766E}.submit-btn:hover{background:#115E59}.mobile-brand .brand-mark{background:#0F766E;border-color:#0F766E}
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="brand-side" aria-label="Tentang QAtester">
            <div class="brand"><span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m8 12 2.5 2.5L16.5 8M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/></svg></span>QAtester</div>
            <div class="decor"></div><div class="decor-dot"></div>
            <div class="brand-side-copy"><div class="kicker">Quality starts here</div><h1>Testing lebih rapi, produk lebih baik.</h1><p>Kelola test case, pantau progres implementasi, dan catat bug dalam satu workspace.</p></div>
            <div class="brand-footer">QA testing workspace · {{ now()->year }}</div>
        </section>
        <section class="form-side">
            <div class="form-inner">
                <div class="mobile-brand"><span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m8 12 2.5 2.5L16.5 8M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/></svg></span>QAtester</div>
                <div class="form-heading"><div class="eyebrow">Selamat datang kembali</div><h2>Masuk ke akunmu</h2><p>Masukkan email dan password untuk melanjutkan.</p></div>
                @if ($errors->any())
                    <div class="error-box" role="alert">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="field"><label for="email">Alamat email</label><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" autocomplete="username" required autofocus maxlength="255" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"></div>
                    <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required></div>
                    <div class="form-options"><label class="remember"><input name="remember" type="checkbox" value="1"><span>Ingat saya</span></label></div>
                    <button class="submit-btn" type="submit">Masuk ke dashboard</button>
                </form>
                <div class="form-note">Butuh akses? Hubungi administrator workspace.</div>
            </div>
        </section>
    </main>
</body>
</html>
