// Script chat konsultasi (YA/TIDAK) – FINAL FIXED VERSION
document.addEventListener('DOMContentLoaded', function () {
    const chatbox = document.getElementById('chatbox');
    const yesBtn = document.getElementById('yesBtn');
    const noBtn = document.getElementById('noBtn');
    const restartBtn = document.getElementById('restartBtn');

    // Tambah pesan dari sistem (chat bot)
    function appendSystem(htmlText) {
        const div = document.createElement('div');
        div.className = 'msg system';
        div.innerHTML = `<div class="bubble system-bubble">${htmlText}</div>`;
        chatbox.appendChild(div);
        chatbox.scrollTop = chatbox.scrollHeight;
    }

    // Tambah pesan user
    function appendUser(text) {
        const div = document.createElement('div');
        div.className = 'msg user';
        div.innerHTML = `<div class="bubble user-bubble">${text}</div>`;
        chatbox.appendChild(div);
        chatbox.scrollTop = chatbox.scrollHeight;
    }

    function showLoader() {
        appendSystem('<div class="loader">Memproses...</div>');
    }

    function clearLoader() {
        const loaders = chatbox.querySelectorAll('.loader');
        loaders.forEach(l => l.remove());
    }

    function setControlsDisabled(disabled = true) {
        yesBtn.disabled = disabled;
        noBtn.disabled = disabled;
        if (disabled) {
            yesBtn.classList.add('disabled');
            noBtn.classList.add('disabled');
        } else {
            yesBtn.classList.remove('disabled');
            noBtn.classList.remove('disabled');
        }
    }

    // Panggil API di backend
    async function api(action, payload = {}) {
        payload.action = action;
        const res = await fetch("api.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        return await res.json();
    }

    // Mulai konsultasi
    async function start() {
        chatbox.innerHTML = "";
        setControlsDisabled(true);
        try {
            showLoader();
            const r = await api("start");
            clearLoader();
            if (r.question) {
                appendSystem(r.question);
                setControlsDisabled(false);
            } else {
                appendSystem("Tidak ada pertanyaan di database.");
            }
        } catch (e) {
            clearLoader();
            appendSystem("Terjadi error: " + e.message);
        }
    }

    // Mengirim jawaban YA/TIDAK
    async function sendAnswer(ans) {
        setControlsDisabled(true);
        appendUser(ans);
        try {
            showLoader();
            const r = await api("answer", { answer: ans });
            clearLoader();
            console.log("RESPON API:", r); // <-- ini untuk debug

            // === HANDLE REDIRECT (WAJIB PALING ATAS) ===
            if (r.redirect) {
                window.location.href = r.redirect;
                return;
            }

            // === NEXT QUESTION ===
            if (r.next_question) {
                appendSystem(r.next_question);
                setControlsDisabled(false);
                return;
            }

            // === RESULT (cadangan) ===
            if (r.result) {
                appendSystem(r.result.summary);
                appendSystem(r.result.details || "");
                restartBtn.disabled = false;
                return;
            }

            // === TIDAK COCOK APAPUN ===
            appendSystem("Server mengembalikan respon tidak terduga.");
            setControlsDisabled(false);

        } catch (err) {
            clearLoader();
            appendSystem("Terjadi error jaringan: " + err.message);
            setControlsDisabled(false);
        }
    }

    // Reset konsultasi (clear session)
    async function resetSession() {
        setControlsDisabled(true);
        try {
            showLoader();
            await api("reset");
            clearLoader();
            start();
        } catch (err) {
            clearLoader();
            appendSystem("Gagal reset: " + err.message);
            setControlsDisabled(false);
        }
    }

    // === EVENT LISTENER TOMBOL ===
    yesBtn.addEventListener("click", function () {
        if (!yesBtn.disabled) sendAnswer("YA");
    });

    noBtn.addEventListener("click", function () {
        if (!noBtn.disabled) sendAnswer("TIDAK");
    });

    restartBtn.addEventListener("click", function () {
        resetSession();
    });

    // === mulai otomatis saat halaman dibuka ===
    start();
});
