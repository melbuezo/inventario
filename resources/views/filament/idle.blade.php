@auth
<dialog id="tele-idle" style="margin:auto;padding:1.5rem;border-radius:1rem;max-width:92vw;background:white;color:#142436">
    <strong>Tu sesión está por vencer</strong>
    <p>Se cerrará en <span id="tele-left"></span> segundos por inactividad.</p>
    <button type="button" id="tele-stay" style="background:#0756ae;color:white;padding:.6rem;border-radius:.4rem">Continuar sesión</button>
    <button type="button" id="tele-exit" style="padding:.6rem">Cerrar sesión</button>
</dialog>
<script>
(() => {
    const dialog = document.getElementById('tele-idle');
    const key = @js('tele-idle-'.hash('sha256',session()->getId()));
    const login = @js(filament()->getLoginUrl());
    const logout = @js(filament()->getLogoutUrl());
    const activity = @js(route('tele.activity'));
    const csrf = @js(csrf_token());
    const limit = 900000;
    let last = Date.now(), sent = last, closing = false, busy = false;
    const read = () => { try { return localStorage.getItem(key); } catch { return null; } };
    const write = value => { try { localStorage.setItem(key, String(value)); } catch {} };
    const post = url => fetch(url, {
        method: 'POST', credentials: 'same-origin', redirect: 'manual',
        headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'},
        signal: AbortSignal.timeout(8000)
    });
    function exit(send = true) {
        if (closing) return;
        closing = true;
        document.documentElement.style.visibility = 'hidden';
        write('closed');
        if (send) post(logout).catch(() => {}).finally(() => location.replace(login));
        else location.replace(login);
    }
    function check() {
        const saved = read();
        if (saved === 'closed') return exit(false);
        if (Number(saved) > last) last = Number(saved);
        const left = Math.ceil((last + limit - Date.now()) / 1000);
        if (left <= 0) return exit();
        if (left <= 60) {
            document.getElementById('tele-left').textContent = left;
            if (!dialog.open) dialog.showModal();
        } else if (dialog.open) dialog.close();
    }
    async function touch(force = false) {
        check();
        if (closing || busy || (dialog.open && !force)) return;
        const now = Date.now();
        if (!force && now - last < 1000) return;
        last = now;
        write(last);
        if (force || now - sent >= 30000) {
            busy = true;
            try {
                const result = await post(activity);
                if (result.status !== 204) return exit();
                sent = now;
            } catch { return exit(); }
            finally { busy = false; }
        }
        check();
    }
    write(last);
    dialog.addEventListener('cancel', event => event.preventDefault());
    document.getElementById('tele-stay').onclick = () => touch(true);
    document.getElementById('tele-exit').onclick = () => exit();
    for (const type of ['keydown','pointerdown','wheel','input','touchstart']) {
        window.addEventListener(type, event => { if (event.isTrusted) touch(); }, {passive:true});
    }
    window.addEventListener('storage', check);
    window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); else check(); });
    document.addEventListener('visibilitychange', check);
    setInterval(check,1000);
})();
</script>
@endauth
