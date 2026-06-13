(function () {
    'use strict';

    var storageKey = 'pxai-state-v3';

    var getCsrfToken = function () {
        var el = document.querySelector('meta[name="csrf-token"]');
        return el ? el.getAttribute('content') : '';
    };

    var readState = function () {
        try { return JSON.parse(sessionStorage.getItem(storageKey) || '{}'); }
        catch (e) { return {}; }
    };

    var writeState = function (state) {
        try { sessionStorage.setItem(storageKey, JSON.stringify(state)); }
        catch (e) {}
    };

    var timeLabel = function () {
        var d = new Date();
        return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
    };

    /* Mesaj balonu */
    var createMsgNode = function (role, text) {
        var wrap = document.createElement('div');
        wrap.className = 'pxai-msg pxai-msg--' + (role === 'user' ? 'user' : 'ai');

        if (role === 'assistant') {
            var av = document.createElement('div');
            av.className = 'pxai-msg__avatar';
            av.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 7l10 5 10-5-10-5z" stroke="white" stroke-width="2" stroke-linejoin="round"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            wrap.appendChild(av);
        }

        var content = document.createElement('div');
        content.className = 'pxai-msg__content';

        var bubble = document.createElement('div');
        bubble.className = 'pxai-msg__bubble';
        bubble.innerHTML = text.replace(/\n/g, '<br>');
        content.appendChild(bubble);

        var time = document.createElement('div');
        time.className = 'pxai-msg__time';
        time.textContent = timeLabel();
        content.appendChild(time);

        wrap.appendChild(content);
        return wrap;
    };

    /* Urun karti */
    var createProductCard = function (product) {
        var a = document.createElement('a');
        a.className = 'pxai-product-card';
        a.href = product.url;
        a.target = '_self';

        var img = document.createElement('img');
        img.src = product.image_url;
        img.alt = product.name;
        img.loading = 'lazy';
        a.appendChild(img);

        var info = document.createElement('div');

        var name = document.createElement('strong');
        name.textContent = product.name;
        info.appendChild(name);

        var price = document.createElement('span');
        price.textContent = product.price_formatted;
        info.appendChild(price);

        var reason = document.createElement('small');
        reason.textContent = product.reason || product.short_description || '';
        info.appendChild(reason);

        a.appendChild(info);
        return a;
    };

    /* Eylem butonu */
    var createActionLink = function (action) {
        var a = document.createElement('a');
        a.className = 'pxai-action';
        a.href = action.url;
        a.textContent = action.label;
        return a;
    };

    /* Extras (urunler + actionlar) */
    var appendExtras = function (container, payload) {
        if (Array.isArray(payload.products) && payload.products.length > 0) {
            var productsWrap = document.createElement('div');
            productsWrap.className = 'pxai-products';
            payload.products.forEach(function (p) { productsWrap.appendChild(createProductCard(p)); });
            container.appendChild(productsWrap);
        }
        if (Array.isArray(payload.actions) && payload.actions.length > 0) {
            var actionsWrap = document.createElement('div');
            actionsWrap.className = 'pxai-actions';
            payload.actions.forEach(function (a) { actionsWrap.appendChild(createActionLink(a)); });
            container.appendChild(actionsWrap);
        }
    };

    /* Ana init */
    var init = function () {
        var root = document.querySelector('[data-sales-assistant]');
        if (!root) return;

        var endpoint    = root.dataset.endpoint;
        var panel       = root.querySelector('[data-assistant-panel]');
        var teaser      = root.querySelector('[data-assistant-teaser]');
        var teaserClose = root.querySelector('.pxai-teaser__close');
        var toggleBtn   = root.querySelector('[data-assistant-toggle]');
        var closeBtn    = root.querySelector('[data-assistant-close]');
        var iconClosed  = root.querySelector('.pxai-launcher__icon--closed');
        var iconOpen    = root.querySelector('.pxai-launcher__icon--open');
        var form        = root.querySelector('[data-assistant-form]');
        var inputEl     = root.querySelector('[data-assistant-input]');
        var messagesEl  = root.querySelector('[data-assistant-messages]');
        var chipsEl     = root.querySelector('[data-assistant-chips]');
        var submitBtn   = root.querySelector('[data-assistant-submit]');

        var DEFAULT_MSG = {
            role: 'assistant',
            content: root.dataset.welcomeMessage || 'Merhaba! Ben Efsane Kahve\'nin yapay zeka satış danışmanıyım. 👋\n\nDamak zevkinize, demleme yönteminize ya da bütçenize göre en uygun kahveyi birlikte bulalım. Size nasıl yardımcı olabilirim?',
        };

        var saved = readState();
        var state = {
            open: !!saved.open,
            messages: (saved.messages && saved.messages.length > 0) ? saved.messages : [DEFAULT_MSG],
            openedOnce: !!saved.openedOnce,
        };

        var sync    = function () { writeState(state); };
        var scrollBot = function () { messagesEl.scrollTop = messagesEl.scrollHeight; };

        /* Render */
        var renderMessages = function () {
            messagesEl.innerHTML = '';
            state.messages.forEach(function (item) {
                var node = createMsgNode(item.role, item.content);
                messagesEl.appendChild(node);
                if (item.role === 'assistant' && item.payload) {
                    appendExtras(messagesEl, item.payload);
                }
            });
            scrollBot();
        };

        /* Panel ac/kapat */
        var setOpen = function (open) {
            state.open = open;
            panel.hidden = !open;
            teaser.hidden = true;
            iconClosed.hidden = open;
            iconOpen.hidden = !open;
            sync();
            if (open) {
                state.openedOnce = true;
                scrollBot();
                setTimeout(function () { inputEl.focus(); }, 80);
            }
        };

        /* Typing */
        var showTyping = function () {
            var wrap = document.createElement('div');
            wrap.className = 'pxai-typing';
            wrap.setAttribute('data-typing', '1');
            var av = document.createElement('div');
            av.className = 'pxai-msg__avatar';
            av.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 7l10 5 10-5-10-5z" stroke="white" stroke-width="2" stroke-linejoin="round"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            var dots = document.createElement('div');
            dots.className = 'pxai-typing__dots';
            dots.innerHTML = '<span></span><span></span><span></span>';
            wrap.appendChild(av);
            wrap.appendChild(dots);
            messagesEl.appendChild(wrap);
            scrollBot();
        };
        var hideTyping = function () {
            var el = messagesEl.querySelector('[data-typing="1"]');
            if (el) el.remove();
        };

        /* Chipleri guncelle */
        var setChips = function (list) {
            if (!Array.isArray(list) || list.length === 0) return;
            chipsEl.innerHTML = '';
            list.forEach(function (text) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('data-chip-message', text);
                btn.textContent = text;
                chipsEl.appendChild(btn);
            });
        };

        /* Mesaj gonder */
        var sendMessage = function (msg) {
            var text = msg.trim();
            if (!text) return;

            state.messages.push({ role: 'user', content: text });
            renderMessages();
            sync();

            inputEl.value = '';
            inputEl.style.height = '';
            submitBtn.disabled = true;
            showTyping();
            scrollBot();

            var history = state.messages.slice(-8).map(function (m) {
                return { role: m.role, content: m.content };
            });

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message: text, page_url: window.location.href, history: history }),
            })
            .then(function (res) {
                return res.json().then(function (data) {
                    if (!res.ok) throw new Error(data.message || 'Hata');
                    return data;
                });
            })
            .then(function (data) {
                state.messages.push({ role: 'assistant', content: data.message, payload: data });
                if (data.quickReplies) setChips(data.quickReplies);
            })
            .catch(function () {
                state.messages.push({
                    role: 'assistant',
                    content: 'Bağlantı sorunu yaşandı. Lütfen tekrar deneyin.',
                });
            })
            .finally(function () {
                hideTyping();
                renderMessages();
                sync();
                submitBtn.disabled = false;
                inputEl.focus();
            });
        };

        /* Olaylar */
        toggleBtn.addEventListener('click', function () { setOpen(!state.open); });
        closeBtn.addEventListener('click', function () { setOpen(false); });

        teaser.addEventListener('click', function (e) {
            if (teaserClose && (e.target === teaserClose || teaserClose.contains(e.target))) {
                teaser.hidden = true;
            } else {
                setOpen(true);
            }
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            sendMessage(inputEl.value);
        });

        inputEl.addEventListener('input', function () {
            inputEl.style.height = '';
            inputEl.style.height = Math.min(inputEl.scrollHeight, 100) + 'px';
        });

        inputEl.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage(inputEl.value);
            }
        });

        chipsEl.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-chip-message]');
            if (!btn) return;
            setOpen(true);
            sendMessage(btn.getAttribute('data-chip-message'));
        });

        /* Ilk render */
        renderMessages();
        if (state.open) {
            setOpen(true);
        } else {
            panel.hidden = true;
            iconOpen.hidden = true;
            iconClosed.hidden = false;
        }

        /* Teaser gecikmeli goster */
        if (!state.open && !state.openedOnce) {
            setTimeout(function () {
                if (!state.open) teaser.hidden = false;
            }, 3000);
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
