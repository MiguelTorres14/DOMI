{{-- Modal de IA por tema: chat y cuestionario de 5 preguntas --}}
<style>
    .ai-overlay { position: fixed; inset: 0; background: rgba(15,23,42,.55); display: none; align-items: center; justify-content: center; z-index: 9999; padding: 16px; }
    .ai-overlay.open { display: flex; }
    .ai-modal { background: #fff; border-radius: 16px; width: 100%; max-width: 640px; max-height: 90vh; display: flex; flex-direction: column; box-shadow: 0 20px 50px rgba(0,0,0,.25); overflow: hidden; }
    .ai-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; }
    .ai-head h3 { margin: 0; font-size: 1.05rem; color: #1e293b; }
    .ai-head small { color: #64748b; display: block; font-size: .8rem; margin-top: 2px; }
    .ai-close { background: #f1f5f9; border: none; border-radius: 50%; width: 34px; height: 34px; cursor: pointer; font-size: 18px; color: #475569; }
    .ai-body { padding: 16px 20px; overflow-y: auto; flex: 1; }
    .ai-msg { max-width: 85%; padding: 10px 14px; border-radius: 14px; margin-bottom: 10px; line-height: 1.45; white-space: pre-wrap; word-wrap: break-word; font-size: .93rem; }
    .ai-msg.user { background: #2563eb; color: #fff; margin-left: auto; border-bottom-right-radius: 4px; }
    .ai-msg.assistant { background: #f1f5f9; color: #1e293b; border-bottom-left-radius: 4px; }
    .ai-msg.error { background: #fee2e2; color: #991b1b; }
    .ai-form { display: flex; gap: 8px; padding: 14px 20px; border-top: 1px solid #e2e8f0; }
    .ai-form input { flex: 1; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: .93rem; }
    .ai-btn { background: #2563eb; color: #fff; border: none; border-radius: 10px; padding: 10px 18px; font-weight: 600; cursor: pointer; }
    .ai-btn:disabled { opacity: .5; cursor: not-allowed; }
    .ai-btn.secondary { background: #e2e8f0; color: #334155; }
    .ai-q { border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; margin-bottom: 12px; }
    .ai-q.ok { border-color: #22c55e; background: #f0fdf4; }
    .ai-q.bad { border-color: #ef4444; background: #fef2f2; }
    .ai-q p { margin: 0 0 10px; font-weight: 600; color: #1e293b; }
    .ai-q label { display: block; padding: 8px 10px; border-radius: 8px; cursor: pointer; font-size: .92rem; color: #334155; }
    .ai-q label:hover { background: #f1f5f9; }
    .ai-q input { margin-right: 8px; }
    .ai-result { text-align: center; padding: 14px; background: #eff6ff; border-radius: 12px; margin-bottom: 14px; color: #1e3a8a; font-weight: 600; }
    .ai-note { color: #64748b; text-align: center; padding: 30px 0; }
</style>

<div class="ai-overlay" id="aiOverlay" aria-hidden="true">
    <div class="ai-modal" role="dialog" aria-modal="true">
        <div class="ai-head">
            <div>
                <h3 id="aiTitle"></h3>
                <small id="aiSubtitle"></small>
            </div>
            <button type="button" class="ai-close" id="aiClose" aria-label="Cerrar">&times;</button>
        </div>

        <div class="ai-body" id="aiBody"></div>

        <form class="ai-form" id="aiChatForm" style="display:none;">
            <input type="text" id="aiInput" maxlength="1000" placeholder="Pregunta algo sobre este tema..." autocomplete="off">
            <button type="submit" class="ai-btn" id="aiSend">Enviar</button>
        </form>

        <div class="ai-form" id="aiQuizFooter" style="display:none; justify-content:flex-end;">
            <button type="button" class="ai-btn" id="aiQuizSubmit">Enviar respuestas</button>
        </div>
    </div>
</div>

<script>
(function () {
    const CSRF = '{{ csrf_token() }}';
    const overlay = document.getElementById('aiOverlay');
    const body = document.getElementById('aiBody');
    const title = document.getElementById('aiTitle');
    const subtitle = document.getElementById('aiSubtitle');
    const chatForm = document.getElementById('aiChatForm');
    const chatInput = document.getElementById('aiInput');
    const chatSend = document.getElementById('aiSend');
    const quizFooter = document.getElementById('aiQuizFooter');
    const quizSubmit = document.getElementById('aiQuizSubmit');

    const histories = {};      // historial del chat por tema
    let current = { id: null, name: '', mode: null, pointsEarned: false };

    async function post(url, data) {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(data || {})
        });
        let json = {};
        try { json = await res.json(); } catch (e) {}
        if (!res.ok) {
            const msg = json.message || 'Ocurrió un error. Intenta de nuevo.';
            throw new Error(msg);
        }
        return json;
    }

    function open(mode, id, name) {
        current = { id, name, mode, pointsEarned: false };
        body.innerHTML = '';
        chatForm.style.display = 'none';
        quizFooter.style.display = 'none';
        overlay.classList.add('open');
        overlay.setAttribute('aria-hidden', 'false');
        subtitle.textContent = name;
        mode === 'chat' ? startChat() : startQuiz();
    }

    function close() {
        overlay.classList.remove('open');
        overlay.setAttribute('aria-hidden', 'true');
        if (current.pointsEarned) location.reload(); // refresca los puntos mostrados
    }

    // ---------- CHAT ----------
    function addMsg(role, text) {
        const div = document.createElement('div');
        div.className = 'ai-msg ' + role;
        div.textContent = text;             // textContent: evita inyección de HTML
        body.appendChild(div);
        body.scrollTop = body.scrollHeight;
        return div;
    }

    function startChat() {
        title.textContent = 'Asistente de DOMI';
        chatForm.style.display = 'flex';
        const hist = histories[current.id] = histories[current.id] || [];
        if (hist.length === 0) {
            addMsg('assistant', 'Hola, soy tu asistente para el tema «' + current.name + '». Solo puedo responder dudas de este tema. ¿Qué quieres saber?');
        } else {
            hist.forEach(m => addMsg(m.role, m.content));
        }
        chatInput.focus();
    }

    chatForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const text = chatInput.value.trim();
        if (!text || current.mode !== 'chat') return;

        const topicId = current.id;
        const hist = histories[topicId] = histories[topicId] || [];
        const history = hist.slice(-10);

        addMsg('user', text);
        chatInput.value = '';
        chatSend.disabled = true;
        const typing = addMsg('assistant', 'Escribiendo...');

        try {
            const data = await post('/alumno/tema/' + topicId + '/chat', { message: text, history });
            hist.push({ role: 'user', content: text }, { role: 'assistant', content: data.reply });
            typing.textContent = data.reply;
        } catch (err) {
            typing.className = 'ai-msg error';
            typing.textContent = err.message;
        } finally {
            chatSend.disabled = false;
            chatInput.focus();
        }
    });

    // ---------- CUESTIONARIO ----------
    async function startQuiz() {
        title.textContent = 'Cuestionario con IA';
        body.innerHTML = '<div class="ai-note">Generando tus 5 preguntas...</div>';
        quizFooter.style.display = 'none';

        try {
            const data = await post('/alumno/tema/' + current.id + '/cuestionario');
            renderQuiz(data);
        } catch (err) {
            body.innerHTML = '';
            addMsg('error', err.message);
        }
    }

    function renderQuiz(data) {
        body.innerHTML = '';
        data.questions.forEach(function (q, i) {
            const box = document.createElement('div');
            box.className = 'ai-q';
            box.dataset.index = i;

            const p = document.createElement('p');
            p.textContent = (i + 1) + '. ' + q.question;
            box.appendChild(p);

            q.options.forEach(function (opt, j) {
                const label = document.createElement('label');
                const radio = document.createElement('input');
                radio.type = 'radio';
                radio.name = 'q' + i;
                radio.value = j;
                label.appendChild(radio);
                label.appendChild(document.createTextNode(opt));
                box.appendChild(label);
            });
            body.appendChild(box);
        });

        quizSubmit.disabled = false;
        quizSubmit.textContent = 'Enviar respuestas';
        quizSubmit.onclick = submitQuiz;
        quizFooter.style.display = 'flex';
    }

    async function submitQuiz() {
        const answers = [];
        for (let i = 0; i < 5; i++) {
            const sel = body.querySelector('input[name="q' + i + '"]:checked');
            answers.push(sel ? parseInt(sel.value, 10) : null);
        }

        if (answers.includes(null) && !confirm('Dejaste preguntas sin responder. ¿Enviar de todas formas?')) return;

        quizSubmit.disabled = true;
        quizSubmit.textContent = 'Calificando...';

        try {
            const r = await post('/alumno/tema/' + current.id + '/cuestionario/enviar', { answers });

            body.querySelectorAll('.ai-q').forEach(function (box, i) {
                box.classList.add(r.results[i] ? 'ok' : 'bad');
                box.querySelectorAll('input').forEach(inp => inp.disabled = true);
                const mark = document.createElement('small');
                mark.textContent = r.results[i] ? '✓ Correcta' : '✗ Incorrecta';
                mark.style.fontWeight = '700';
                box.appendChild(mark);
            });

            const summary = document.createElement('div');
            summary.className = 'ai-result';
            summary.textContent = 'Obtuviste ' + r.correct + ' de ' + r.total + ' (' + r.score + '%). '
                + (r.points_awarded > 0 ? 'Ganaste +' + r.points_awarded + ' puntos.' : 'No sumaste puntos nuevos en este intento.');
            body.prepend(summary);
            body.scrollTop = 0;

            current.pointsEarned = r.points_awarded > 0;

            quizSubmit.textContent = 'Generar otro cuestionario';
            quizSubmit.disabled = false;
            quizSubmit.onclick = function () {
                if (current.pointsEarned) { close(); return; } // recarga para ver puntos nuevos
                startQuiz();
            };
            if (current.pointsEarned) quizSubmit.textContent = 'Cerrar';
        } catch (err) {
            quizSubmit.disabled = false;
            quizSubmit.textContent = 'Generar otro cuestionario';
            quizSubmit.onclick = startQuiz;
            body.prepend(Object.assign(document.createElement('div'), { className: 'ai-msg error', textContent: err.message }));
        }
    }

    // ---------- Eventos ----------
    document.addEventListener('click', function (e) {
        const chatBtn = e.target.closest('.js-open-chat');
        const quizBtn = e.target.closest('.js-open-quiz');
        if (chatBtn) { e.preventDefault(); open('chat', chatBtn.dataset.topicId, chatBtn.dataset.topicName); }
        if (quizBtn) { e.preventDefault(); open('quiz', quizBtn.dataset.topicId, quizBtn.dataset.topicName); }
    });
    document.getElementById('aiClose').addEventListener('click', close);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && overlay.classList.contains('open')) close(); });
})();
</script>
