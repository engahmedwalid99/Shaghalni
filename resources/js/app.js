import Alpine from 'alpinejs';

window.Alpine = Alpine;

function csrfToken() {
    const el = document.querySelector('meta[name="csrf-token"]');
    return el ? el.getAttribute('content') || '' : '';
}

async function compressImageStripExif(file, maxSide = 1600, quality = 0.82) {
    if (!file || !file.type || !file.type.startsWith('image/')) {
        return file;
    }

    return new Promise((resolve) => {
        const img = new Image();
        const objectUrl = URL.createObjectURL(file);

        img.onload = () => {
            URL.revokeObjectURL(objectUrl);
            const scale = Math.min(1, maxSide / Math.max(img.width || 1, img.height || 1));
            const width = Math.max(1, Math.round(img.width * scale));
            const height = Math.max(1, Math.round(img.height * scale));
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            if (!ctx) {
                resolve(file);
                return;
            }
            ctx.drawImage(img, 0, 0, width, height);
            const outType = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
            canvas.toBlob(
                (blob) => {
                    if (!blob) {
                        resolve(file);
                        return;
                    }
                    const ext = outType === 'image/png' ? 'png' : 'jpg';
                    const name = file.name.replace(/\.[^.]+$/, '') + '.' + ext;
                    resolve(new File([blob], name, { type: outType }));
                },
                outType,
                quality,
            );
        };

        img.onerror = () => {
            URL.revokeObjectURL(objectUrl);
            resolve(file);
        };

        img.src = objectUrl;
    });
}

window.ShagalniMedia = {
    async uploadDirect(file, purpose) {
        const processed = file.type && file.type.startsWith('image/')
            ? await compressImageStripExif(file)
            : file;

        const presignRes = await fetch('/media/presign', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify({
                purpose,
                filename: processed.name,
                mime: processed.type || 'application/octet-stream',
                size: processed.size,
            }),
        });

        if (!presignRes.ok) {
            const err = await presignRes.json().catch(() => ({}));
            throw new Error(err.message || 'تعذّر تجهيز رابط الرفع.');
        }

        const data = await presignRes.json();
        const putHeaders = Object.assign({}, data.upload.headers || {});
        if (!data.upload.direct) {
            putHeaders['X-CSRF-TOKEN'] = csrfToken();
        }

        const putRes = await fetch(data.upload.url, {
            method: data.upload.method || 'PUT',
            headers: putHeaders,
            body: processed,
        });

        if (!putRes.ok) {
            throw new Error('تعذّر رفع الملف إلى وحدة التخزين.');
        }

        const confirmRes = await fetch(`/media/${data.asset_id}/confirm`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
        });

        if (!confirmRes.ok) {
            throw new Error('تعذّر تأكيد اكتمال الرفع.');
        }

        return data.asset_id;
    },
};

window.shagalniChat = (config) => ({
    conversationId: config.conversationId,
    currentUserId: config.currentUserId,
    storeUrl: config.storeUrl,
    historyUrl: config.historyUrl,
    readUrl: config.readUrl,
    messages: config.initialMessages || [],
    hasMore: !!config.hasMore,
    draft: '',
    sending: false,
    loadingOlder: false,
    uploadingAttachment: false,
    errorText: '',
    typingUser: '',
    typingTimer: null,
    echoChannel: null,

    async init() {
        this.scrollToBottom();
        this.connectRealtime();
    },

    async connectRealtime() {
        const metaKey = document.querySelector('meta[name="reverb-key"]')?.getAttribute('content');
        if (!metaKey) {
            return;
        }

        try {
            const [{ default: Echo }, { default: Pusher }] = await Promise.all([
                import('laravel-echo'),
                import('pusher-js'),
            ]);
            window.Pusher = Pusher;
            const host = document.querySelector('meta[name="reverb-host"]')?.getAttribute('content') || window.location.hostname;
            const port = Number(document.querySelector('meta[name="reverb-port"]')?.getAttribute('content') || 8080);
            const scheme = document.querySelector('meta[name="reverb-scheme"]')?.getAttribute('content') || 'http';

            const echo = new Echo({
                broadcaster: 'reverb',
                key: metaKey,
                wsHost: host,
                wsPort: port,
                wssPort: port,
                forceTLS: scheme === 'https',
                enabledTransports: ['ws', 'wss'],
            });

            this.echoChannel = echo.private(`conversation.${this.conversationId}`);
            this.echoChannel
                .listen('.message.sent', (payload) => {
                    this.appendUnique(payload);
                    if (payload.sender_id && payload.sender_id !== this.currentUserId) {
                        this.markRead();
                    }
                })
                .listen('.message.read', (payload) => {
                    if (payload.reader_id !== this.currentUserId) {
                        this.messages = this.messages.map((m) =>
                            m.sender_id === this.currentUserId && m.id <= payload.last_read_message_id
                                ? { ...m, read_at: payload.read_at }
                                : m,
                        );
                    }
                })
                .listen('.deal.updated', () => {
                    window.location.reload();
                })
                .listenForWhisper('typing', (e) => {
                    if (e.userId !== this.currentUserId) {
                        this.typingUser = e.name || 'الطرف الآخر';
                        clearTimeout(this.typingTimer);
                        this.typingTimer = setTimeout(() => {
                            this.typingUser = '';
                        }, 2600);
                    }
                });

            echo.connector.pusher.connection.bind('connected', () => {
                this.catchUpMissed();
            });
        } catch (_err) {
        }
    },

    notifyTyping() {
        if (this.echoChannel) {
            this.echoChannel.whisper('typing', {
                userId: this.currentUserId,
                name: config.currentUserName,
            });
        }
    },

    appendUnique(msg) {
        if (this.messages.some((m) => m.id === msg.id)) {
            return;
        }
        this.messages.push(msg);
        this.$nextTick(() => this.scrollToBottom());
    },

    async send(attachmentId = null) {
        const body = this.draft.trim();
        if (!body && !attachmentId) {
            return;
        }
        this.sending = true;
        this.errorText = '';

        try {
            const res = await fetch(this.storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: JSON.stringify({ body: body || null, attachment_id: attachmentId }),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                this.errorText = data.errors?.body?.[0] || data.message || 'تعذّر إرسال الرسالة.';
                return;
            }
            if (data.message) {
                this.appendUnique(data.message);
            }
            this.draft = '';
        } catch (_err) {
            this.errorText = 'حدث خطأ في الاتصال. حاول مجددًا.';
        } finally {
            this.sending = false;
        }
    },

    async uploadAttachment(event) {
        const file = event.target.files?.[0];
        if (!file) {
            return;
        }
        this.uploadingAttachment = true;
        this.errorText = '';
        try {
            const assetId = await window.ShagalniMedia.uploadDirect(file, 'chat_attachment');
            await this.send(assetId);
        } catch (err) {
            this.errorText = err.message || 'تعذّر رفع المرفق.';
        } finally {
            this.uploadingAttachment = false;
            event.target.value = '';
        }
    },

    async loadOlder() {
        if (this.loadingOlder || !this.hasMore || this.messages.length === 0) {
            return;
        }
        this.loadingOlder = true;
        const firstId = this.messages[0].id;
        try {
            const res = await fetch(`${this.historyUrl}?before=${firstId}`, {
                headers: { 'Accept': 'application/json' },
            });
            if (res.ok) {
                const data = await res.json();
                this.hasMore = !!data.has_more;
                const existingIds = new Set(this.messages.map((m) => m.id));
                const older = (data.messages || []).filter((m) => !existingIds.has(m.id));
                this.messages = older.concat(this.messages);
            }
        } finally {
            this.loadingOlder = false;
        }
    },

    async catchUpMissed() {
        if (this.messages.length === 0) {
            return;
        }
        const lastId = this.messages[this.messages.length - 1].id;
        const res = await fetch(`${this.historyUrl}?after=${lastId}`, {
            headers: { 'Accept': 'application/json' },
        });
        if (res.ok) {
            const data = await res.json();
            (data.messages || []).forEach((m) => this.appendUnique(m));
        }
    },

    async markRead() {
        await fetch(this.readUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
        }).catch(() => {});
    },

    scrollToBottom() {
        const box = this.$refs.scrollBox;
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    },

    formatTime(iso) {
        if (!iso) {
            return '';
        }
        try {
            return new Date(iso).toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' });
        } catch (_err) {
            return '';
        }
    },
});

Alpine.start();
