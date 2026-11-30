document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // ==========================================================
    // 1. NOTIFICATIONS FLYOUT + MARK READ KE DATABASE
    // ==========================================================
    const notifPopup = document.getElementById('notifPopupPanel');
    const notifBackdrop = document.getElementById('notifBackdrop');
    const closeNotifBtn = document.getElementById('closeNotifBtn');

    if (notifPopup && notifBackdrop) {
        document.querySelectorAll('.open-notif-trigger').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                notifPopup.classList.remove('-translate-x-full', 'invisible');
                notifBackdrop.classList.remove('hidden');

                document.querySelectorAll('.notif-dot').forEach(dot => dot.remove());

                fetch('/notifications/read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                }).catch(() => {});
            });
        });

        const closeNotif = () => {
            notifPopup.classList.add('-translate-x-full', 'invisible');
            notifBackdrop.classList.add('hidden');
        };

        closeNotifBtn?.addEventListener('click', closeNotif);
        notifBackdrop.addEventListener('click', closeNotif);
    }

    // ==========================================================
    // 2. AJAX LIKE BUTTON DI HOME FEED
    // ==========================================================
    document.querySelectorAll('.like-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const url = this.dataset.url;
            if (!url) return;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json();
                const icon = this.querySelector('i');
                const postCard = this.closest('.post-card');
                const countSpan = postCard?.querySelector('.likes-number');

                if (data.liked) {
                    icon.classList.replace('fa-regular', 'fa-solid');
                    icon.classList.add('text-unpam-blue');
                } else {
                    icon.classList.replace('fa-solid', 'fa-regular');
                    icon.classList.remove('text-unpam-blue');
                }

                if (countSpan) countSpan.textContent = data.count;
            } catch (err) {
                console.error('Gagal memproses like:', err);
            }
        });
    });

    // ==========================================================
    // 3. BOTTOM-SHEET COMMENT DRAWER (POP-UP DARI BAWAH KE ATAS)
    // ==========================================================
    const commentSheetBackdrop = document.getElementById('commentSheetBackdrop');
    const commentSheetPanel = document.getElementById('commentSheetPanel');
    const closeCommentSheetBtn = document.getElementById('closeCommentSheetBtn');
    const sheetCommentsList = document.getElementById('sheetCommentsList');
    const sheetCommentsCount = document.getElementById('sheetCommentsCount');
    const sheetCommentForm = document.getElementById('sheetCommentForm');
    const sheetCommentInput = document.getElementById('sheetCommentInput');
    const sheetCommentSubmitBtn = document.getElementById('sheetCommentSubmitBtn');
    let activeSheetCommentUrl = '';
    let activeTriggerContainer = null;

    const openCommentSheet = async (postUrl, triggerEl) => {
        if (!commentSheetPanel || !commentSheetBackdrop || !postUrl) return;
        activeTriggerContainer = triggerEl.closest('article, section');

        // Tampilkan backdrop & animasikan panel naik dari bawah ke atas
        commentSheetBackdrop.classList.remove('hidden');
        requestAnimationFrame(() => {
            commentSheetBackdrop.classList.remove('opacity-0');
            commentSheetPanel.classList.remove('translate-y-full');
        });

        sheetCommentsList.innerHTML = '<div class="text-center text-slate-400 py-10">Memuat komentar...</div>';
        sheetCommentsCount.textContent = '';

        try {
            const res = await fetch(postUrl, { headers: { 'Accept': 'application/json' } });
            const post = await res.json();

            activeSheetCommentUrl = post.comment_url;
            sheetCommentsCount.textContent = `(${post.comments.length})`;

            // Caption pemilik postingan di bagian atas sheet
            const captionBox = document.getElementById('sheetPostCaptionBox');
            if (post.caption) {
                document.getElementById('sheetOwnerAvatar').src = post.user.avatar_url;
                const ownerLink = document.getElementById('sheetOwnerUsername');
                ownerLink.textContent = post.user.username;
                ownerLink.href = post.user.profile_url;
                document.getElementById('sheetOwnerCaption').textContent = post.caption;
                captionBox.classList.remove('hidden');
            } else {
                captionBox.classList.add('hidden');
            }

            // Render semua komentar
            if (post.comments.length === 0) {
                sheetCommentsList.innerHTML = `
                    <div class="text-center py-12 text-slate-400">
                        <p class="font-semibold text-slate-200 text-sm mb-1">Belum ada komentar</p>
                        <p class="text-xs">Mulai percakapan dengan menulis komentar di bawah.</p>
                    </div>`;
            } else {
                sheetCommentsList.innerHTML = post.comments.map(c => renderCommentItem(c)).join('');
            }
        } catch (err) {
            sheetCommentsList.innerHTML = '<div class="text-center text-red-400 py-8">Gagal memuat komentar.</div>';
        }
    };

    const closeCommentSheet = () => {
        if (!commentSheetPanel || !commentSheetBackdrop) return;
        commentSheetPanel.classList.add('translate-y-full');
        commentSheetBackdrop.classList.add('opacity-0');
        setTimeout(() => {
            commentSheetBackdrop.classList.add('hidden');
        }, 300);
    };

    document.querySelectorAll('.open-comment-sheet').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            openCommentSheet(btn.dataset.postUrl, btn);
        });
    });

    closeCommentSheetBtn?.addEventListener('click', closeCommentSheet);
    commentSheetBackdrop?.addEventListener('click', closeCommentSheet);

    sheetCommentForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = sheetCommentInput.value.trim();
        if (!body || !activeSheetCommentUrl) return;

        sheetCommentSubmitBtn.disabled = true;
        sheetCommentSubmitBtn.textContent = '...';

        try {
            const res = await fetch(activeSheetCommentUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ body }),
            });
            const data = await res.json();

            // Hapus placeholder "Belum ada komentar" jika ada
            if (sheetCommentsList.querySelector('.text-center')) {
                sheetCommentsList.innerHTML = '';
            }

            sheetCommentsList.insertAdjacentHTML('afterbegin', renderCommentItem(data));
            sheetCommentInput.value = '';

            // Update counter di header sheet & kartu postingan/reel
            const currentTotal = sheetCommentsList.children.length;
            sheetCommentsCount.textContent = `(${currentTotal})`;

            const cardCountEl = activeTriggerContainer?.querySelector('.comments-count-label');
            if (cardCountEl) cardCountEl.textContent = currentTotal;
        } catch (err) {
            console.error('Gagal mengirim komentar:', err);
        } finally {
            sheetCommentSubmitBtn.disabled = false;
            sheetCommentSubmitBtn.textContent = 'Kirim';
        }
    });

    function renderCommentItem(c) {
        const avatar = c.avatar_url || `https://ui-avatars.com/api/?name=${encodeURIComponent(c.username)}&background=008DDA&color=fff`;
        return `
            <div class="flex items-start gap-2.5">
                <img src="${avatar}" alt="${escapeHtml(c.username)}" class="w-7 h-7 rounded-full object-cover shrink-0 mt-0.5">
                <div class="flex-1 bg-navy-search/70 border border-navy-border/60 rounded-2xl px-3 py-2">
                    <div class="font-bold text-white text-[11px]">${escapeHtml(c.username)}</div>
                    <p class="text-slate-200 text-xs mt-0.5 break-words">${escapeHtml(c.body)}</p>
                </div>
            </div>
        `;
    }

    // ==========================================================
    // 4. MODAL DETAIL POST (UNTUK PROFILE & EXPLORE)
    // ==========================================================
    const detailModal = document.getElementById('postDetailModal');
    const closeDetailBtn = document.getElementById('closePostDetailBtn');
    const detailLikeBtn = document.getElementById('detailLikeBtn');
    const detailCommentForm = document.getElementById('detailCommentForm');
    let activeCommentUrl = '';

    document.querySelectorAll('.open-post-detail').forEach(card => {
        card.addEventListener('click', async (e) => {
            e.preventDefault();
            const url = card.dataset.postUrl;
            if (!url || !detailModal) return;

            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const post = await res.json();

                const detailImg = document.getElementById('detailPostImg');
                const detailVideo = document.getElementById('detailPostVideo');

                if (post.media_type === 'video' && detailVideo) {
                    detailImg?.classList.add('hidden');
                    detailVideo.src = post.image;
                    detailVideo.classList.remove('hidden');
                } else {
                    if (detailVideo) {
                        detailVideo.pause();
                        detailVideo.classList.add('hidden');
                    }
                    if (detailImg) {
                        detailImg.src = post.image;
                        detailImg.classList.remove('hidden');
                    }
                }

                document.getElementById('detailUserAvatar').src = post.user.avatar_url;

                const unameEl = document.getElementById('detailUsername');
                unameEl.textContent = post.user.username;
                unameEl.href = post.user.profile_url;

                document.getElementById('detailUserProdi').textContent = post.user.prodi;
                document.getElementById('detailCaption').textContent = post.caption || '';
                document.getElementById('detailLikesCount').textContent = post.likes_count;
                document.getElementById('detailTime').textContent = post.created_at;

                const likeIcon = detailLikeBtn.querySelector('i');
                likeIcon.className = post.liked ? 'fa-solid fa-heart text-unpam-blue' : 'fa-regular fa-heart';
                detailLikeBtn.dataset.url = post.like_url;
                activeCommentUrl = post.comment_url;

                const commentsList = document.getElementById('detailCommentsList');
                commentsList.innerHTML = post.comments.map(c =>
                    `<div><strong class="text-white mr-1.5">${escapeHtml(c.username)}</strong><span class="text-slate-300">${escapeHtml(c.body)}</span></div>`
                ).join('');

                detailModal.classList.remove('hidden');
                detailModal.classList.add('flex');
            } catch (err) {
                console.error('Gagal memuat detail postingan:', err);
            }
        });
    });

    const closeDetailModal = () => {
        if (!detailModal) return;
        const detailVideo = document.getElementById('detailPostVideo');
        if (detailVideo) detailVideo.pause();
        detailModal.classList.add('hidden');
        detailModal.classList.remove('flex');
    };

    closeDetailBtn?.addEventListener('click', closeDetailModal);
    detailModal?.addEventListener('click', (e) => {
        if (e.target === detailModal) closeDetailModal();
    });

    detailLikeBtn?.addEventListener('click', async () => {
        const url = detailLikeBtn.dataset.url;
        if (!url) return;

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });
            const data = await res.json();
            detailLikeBtn.querySelector('i').className = data.liked
                ? 'fa-solid fa-heart text-unpam-blue'
                : 'fa-regular fa-heart';
            document.getElementById('detailLikesCount').textContent = data.count;
        } catch (err) {
            console.error('Gagal memproses like detail:', err);
        }
    });

    detailCommentForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const input = document.getElementById('detailCommentInput');
        const body = input.value.trim();
        if (!body || !activeCommentUrl) return;

        try {
            const res = await fetch(activeCommentUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ body }),
            });
            const data = await res.json();
            const list = document.getElementById('detailCommentsList');
            list.insertAdjacentHTML(
                'afterbegin',
                `<div><strong class="text-white mr-1.5">${escapeHtml(data.username)}</strong><span class="text-slate-300">${escapeHtml(data.body)}</span></div>`
            );
            input.value = '';
        } catch (err) {
            console.error('Gagal mengirim komentar:', err);
        }
    });

    // ==========================================================
    // 5. TWO-STEP CREATE POST MODAL + PROGRESS UPLOAD (0% - 100%)
    // ==========================================================
    const uploadModal = document.getElementById('uploadModal');
    const closeUploadBtn = document.getElementById('closeUploadBtn');
    const modalBoxCreate = document.getElementById('modalBoxCreate');
    const modalBackBtn = document.getElementById('modalBackBtn');
    const createStep1 = document.getElementById('createStep1');
    const createStep2 = document.getElementById('createStep2');
    const triggerSelectFile = document.getElementById('triggerSelectFile');
    const imageInput = document.getElementById('imageInput');
    const editorPreviewImg = document.getElementById('editorPreviewImg');
    const editorPreviewVideo = document.getElementById('editorPreviewVideo');
    const captionInput = document.getElementById('captionInput');
    const charCounter = document.getElementById('charCounter');
    const submitPostBtn = document.getElementById('submitPostBtn');

    const resetCreateModal = () => {
        if (!modalBoxCreate) return;
        modalBoxCreate.classList.remove('md:max-w-[840px]');
        modalBoxCreate.classList.add('max-w-[460px]');
        createStep1.classList.remove('hidden');
        createStep2.classList.add('hidden');
        createStep2.classList.remove('flex');
        modalBackBtn.classList.add('invisible');
        submitPostBtn.classList.add('invisible');
        submitPostBtn.textContent = 'Share';
        submitPostBtn.disabled = false;
        imageInput.value = '';
        if (editorPreviewImg) {
            editorPreviewImg.src = '';
            editorPreviewImg.classList.add('hidden');
        }
        if (editorPreviewVideo) {
            editorPreviewVideo.pause();
            editorPreviewVideo.src = '';
            editorPreviewVideo.classList.add('hidden');
        }
        captionInput.value = '';
        if (charCounter) charCounter.textContent = '0/2,200';
    };

    document.querySelectorAll('.open-upload-trigger').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            resetCreateModal();
            uploadModal.classList.remove('hidden');
            uploadModal.classList.add('flex');
        });
    });

    const closeModal = () => {
        uploadModal.classList.add('hidden');
        uploadModal.classList.remove('flex');
        resetCreateModal();
    };

    closeUploadBtn?.addEventListener('click', closeModal);
    modalBackBtn?.addEventListener('click', resetCreateModal);
    triggerSelectFile?.addEventListener('click', () => imageInput.click());

    // Kompres otomatis foto > 1.5MB agar hemat kuota saat upload
    const compressImageFile = (file) => new Promise((resolve) => {
        if (!file.type.startsWith('image/') || file.size <= 1.5 * 1024 * 1024) {
            return resolve(file);
        }
        const img = new Image();
        const url = URL.createObjectURL(file);
        img.onload = () => {
            URL.revokeObjectURL(url);
            const maxDim = 1440;
            let { width, height } = img;
            if (width > maxDim || height > maxDim) {
                if (width > height) {
                    height = Math.round((height * maxDim) / width);
                    width = maxDim;
                } else {
                    width = Math.round((width * maxDim) / height);
                    height = maxDim;
                }
            }
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            canvas.getContext('2d').drawImage(img, 0, 0, width, height);
            canvas.toBlob((blob) => {
                if (!blob) return resolve(file);
                resolve(new File([blob], file.name.replace(/\.\w+$/, '.jpg'), { type: 'image/jpeg' }));
            }, 'image/jpeg', 0.82);
        };
        img.onerror = () => resolve(file);
        img.src = url;
    });

    imageInput?.addEventListener('change', async (e) => {
        const rawFile = e.target.files[0];
        if (!rawFile) return;

        const isVideo = rawFile.type.startsWith('video/');

        if (isVideo) {
            const videoUrl = URL.createObjectURL(rawFile);
            if (editorPreviewImg) editorPreviewImg.classList.add('hidden');
            if (editorPreviewVideo) {
                editorPreviewVideo.src = videoUrl;
                editorPreviewVideo.classList.remove('hidden');
            }
        } else {
            const processedFile = await compressImageFile(rawFile);
            if (processedFile !== rawFile) {
                const dt = new DataTransfer();
                dt.items.add(processedFile);
                imageInput.files = dt.files;
            }
            if (editorPreviewVideo) editorPreviewVideo.classList.add('hidden');
            if (editorPreviewImg) {
                editorPreviewImg.src = URL.createObjectURL(processedFile);
                editorPreviewImg.classList.remove('hidden');
            }
        }

        modalBoxCreate.classList.remove('max-w-[460px]');
        modalBoxCreate.classList.add('md:max-w-[840px]');
        createStep1.classList.add('hidden');
        createStep2.classList.remove('hidden');
        createStep2.classList.add('flex');
        modalBackBtn.classList.remove('invisible');
        submitPostBtn.classList.remove('invisible');
    });

    modalBoxCreate?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!submitPostBtn) return;

        const formData = new FormData(modalBoxCreate);
        const xhr = new XMLHttpRequest();

        submitPostBtn.disabled = true;
        submitPostBtn.textContent = '0%';

        xhr.upload.addEventListener('progress', (evt) => {
            if (evt.lengthComputable) {
                const percent = Math.round((evt.loaded / evt.total) * 100);
                submitPostBtn.textContent = percent < 100 ? `Uploading ${percent}%` : 'Menyimpan...';
            }
        });

        xhr.addEventListener('load', () => {
            if (xhr.status >= 200 && xhr.status < 400) {
                window.location.reload();
            } else {
                alert('Gagal mengunggah file. Periksa format file atau koneksi internet.');
                submitPostBtn.disabled = false;
                submitPostBtn.textContent = 'Share';
            }
        });

        xhr.addEventListener('error', () => {
            alert('Koneksi terputus saat mengunggah.');
            submitPostBtn.disabled = false;
            submitPostBtn.textContent = 'Share';
        });

        xhr.open('POST', modalBoxCreate.action);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.send(formData);
    });

    captionInput?.addEventListener('input', () => {
        charCounter.textContent = `${captionInput.value.length.toLocaleString()}/2,200`;
    });

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }
});