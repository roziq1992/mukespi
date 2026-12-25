(function () {
    'use strict';

    function ready(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    }

    ready(function () {
        function root() {
            return document.getElementById('pegawaiBerkasSection');
        }

        function hideModal(id) {
            if (window.jQuery && window.jQuery('#' + id).length) {
                window.jQuery('#' + id).modal('hide');
            }
        }

        function showError(id, message) {
            var el = document.getElementById(id);
            if (!el) return;
            el.textContent = message || 'Terjadi kesalahan. Silakan coba lagi.';
            el.style.display = 'block';
        }

        function clearError(id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.textContent = '';
            el.style.display = 'none';
        }

        function setButtonLoading(btn, loading, loadingText) {
            if (!btn) return;
            if (loading) {
                if (!btn.dataset.originalHtml) {
                    btn.dataset.originalHtml = btn.innerHTML;
                }
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + loadingText;
            } else {
                btn.disabled = false;
                if (btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                }
            }
        }

        function config() {
            var r = root();
            if (!r) return {};
            return {
                uploadUrl: r.getAttribute('data-upload-url') || '',
                linkUrl: r.getAttribute('data-link-url') || '',
                hapusUrl: r.getAttribute('data-hapus-url') || '',
                csrfName: r.getAttribute('data-csrf-name') || '',
                csrfHash: r.getAttribute('data-csrf-hash') || ''
            };
        }

        function replacePanel(html) {
            var r = root();
            if (!r || !html) return;
            r.outerHTML = html.trim();
        }

        function postFormData(url, formData, onSuccess, onError) {
            var cfg = config();
            if (!url) {
                onError('Alamat server tidak tersedia.');
                return;
            }
            if (cfg.csrfName && cfg.csrfHash) {
                formData.append(cfg.csrfName, cfg.csrfHash);
            }

            fetch(url, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(function (response) {
                    return response.text().then(function (text) {
                        var data = null;
                        try {
                            data = JSON.parse(text);
                        } catch (e) {
                            data = null;
                        }
                        return { response: response, data: data };
                    });
                })
                .then(function (result) {
                    if (!result.data || result.data.status !== 'success') {
                        var message = result.data && result.data.message
                            ? result.data.message
                            : 'Terjadi kesalahan pada server. Silakan coba lagi.';
                        onError(message);
                        return;
                    }
                    onSuccess(result.data);
                })
                .catch(function () {
                    onError('Tidak dapat terhubung ke server. Periksa koneksi Anda lalu coba lagi.');
                });
        }

        document.addEventListener('click', function (e) {
            if (!e.target || !e.target.closest) return;

            var uploadBtn = e.target.closest('.js-berkas-upload');
            if (uploadBtn) {
                var uploadForm = document.getElementById('formUploadBerkas');
                if (uploadForm) uploadForm.reset();
                var uploadJenis = document.getElementById('berkasUploadJenisId');
                var uploadNama = document.getElementById('berkasUploadJenisNama');
                if (uploadJenis) uploadJenis.value = uploadBtn.getAttribute('data-jenis-id') || '';
                if (uploadNama) uploadNama.textContent = uploadBtn.getAttribute('data-jenis-nama') || '';
                clearError('berkasUploadError');
                setButtonLoading(document.getElementById('berkasUploadSubmit'), false);
                return;
            }

            var linkBtn = e.target.closest('.js-berkas-link');
            if (linkBtn) {
                var linkForm = document.getElementById('formLinkBerkas');
                if (linkForm) linkForm.reset();
                var linkJenis = document.getElementById('berkasLinkJenisId');
                var linkNama = document.getElementById('berkasLinkJenisNama');
                var linkUrl = document.getElementById('berkasLinkUrl');
                if (linkJenis) linkJenis.value = linkBtn.getAttribute('data-jenis-id') || '';
                if (linkNama) linkNama.textContent = linkBtn.getAttribute('data-jenis-nama') || '';
                if (linkUrl) linkUrl.value = linkBtn.getAttribute('data-current-url') || '';
                clearError('berkasLinkError');
                setButtonLoading(document.getElementById('berkasLinkSubmit'), false);
                return;
            }

            var deleteBtn = e.target.closest('.js-berkas-hapus');
            if (deleteBtn) {
                var deleteForm = document.getElementById('formHapusBerkas');
                if (deleteForm) deleteForm.reset();
                var deleteId = document.getElementById('berkasHapusId');
                var deleteNama = document.getElementById('berkasHapusNama');
                if (deleteId) deleteId.value = deleteBtn.getAttribute('data-berkas-id') || '';
                if (deleteNama) deleteNama.textContent = deleteBtn.getAttribute('data-berkas-nama') || '';
                clearError('berkasHapusError');
                setButtonLoading(document.getElementById('berkasHapusSubmit'), false);
            }
        });

        document.addEventListener('submit', function (e) {
            var form = e.target;

            if (form.id === 'formUploadBerkas') {
                e.preventDefault();
                clearError('berkasUploadError');

                var fileInput = document.getElementById('berkasUploadFile');
                var submitBtn = document.getElementById('berkasUploadSubmit');
                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    showError('berkasUploadError', 'Pilih file PDF yang akan diunggah.');
                    return;
                }

                var file = fileInput.files[0];
                var lowerName = (file.name || '').toLowerCase();
                if (lowerName.slice(-4) !== '.pdf') {
                    showError('berkasUploadError', 'Ekstensi file harus .pdf.');
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    showError('berkasUploadError', 'Ukuran file melebihi batas maksimal 5 MB.');
                    return;
                }

                var uploadData = new FormData(form);
                setButtonLoading(submitBtn, true, 'Mengunggah...');
                postFormData(
                    config().uploadUrl,
                    uploadData,
                    function (data) {
                        setButtonLoading(submitBtn, false);
                        hideModal('berkasUploadModal');
                        replacePanel(data.html);
                    },
                    function (message) {
                        setButtonLoading(submitBtn, false);
                        showError('berkasUploadError', message);
                    }
                );
                return;
            }

            if (form.id === 'formLinkBerkas') {
                e.preventDefault();
                clearError('berkasLinkError');

                var urlInput = document.getElementById('berkasLinkUrl');
                if (!urlInput || !urlInput.value.trim()) {
                    showError('berkasLinkError', 'Masukkan tautan Google Drive atau Google Docs.');
                    return;
                }

                var linkData = new FormData(form);
                var linkSubmit = document.getElementById('berkasLinkSubmit');
                setButtonLoading(linkSubmit, true, 'Menyimpan...');
                postFormData(
                    config().linkUrl,
                    linkData,
                    function (data) {
                        setButtonLoading(linkSubmit, false);
                        hideModal('berkasLinkModal');
                        replacePanel(data.html);
                    },
                    function (message) {
                        setButtonLoading(linkSubmit, false);
                        showError('berkasLinkError', message);
                    }
                );
                return;
            }

            if (form.id === 'formHapusBerkas') {
                e.preventDefault();
                clearError('berkasHapusError');

                var deleteData = new FormData(form);
                var deleteSubmit = document.getElementById('berkasHapusSubmit');
                setButtonLoading(deleteSubmit, true, 'Menghapus...');
                postFormData(
                    config().hapusUrl,
                    deleteData,
                    function (data) {
                        setButtonLoading(deleteSubmit, false);
                        hideModal('berkasHapusModal');
                        replacePanel(data.html);
                    },
                    function (message) {
                        setButtonLoading(deleteSubmit, false);
                        showError('berkasHapusError', message);
                    }
                );
            }
        });
    });
})();
