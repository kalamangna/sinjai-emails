<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="<?= site_url('email') ?>" class="btn btn-outline !w-10 !h-10 !p-0 no-underline">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">Buat Akun Tunggal</h1>
    </div>

    <!-- Card Input -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="bg-slate-50 px-6 py-4 border-b border-slate-200">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-tight">Input Data</h3>
        </div>
        <form id="create_single_form" class="p-6 space-y-6">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <div class="mb-1">
                        <label for="name_input" class="block text-sm font-medium text-slate-700 uppercase tracking-tight">Nama Lengkap <span class="text-slate-700 font-normal">(Tanpa Gelar)</span></label>
                    </div>
                    <input type="text" id="name_input" name="name" class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-700 focus:border-slate-700 text-sm font-medium text-slate-800 transition-all placeholder-slate-400 uppercase" required placeholder="BUDI SANTOSO">
                </div>

                <div>
                    <label for="nip_input" class="block text-sm font-medium text-slate-700 mb-1 uppercase tracking-tight">NIP <span class="text-slate-500 font-normal">(Opsional)</span></label>
                    <input type="text" id="nip_input" name="nip" class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-700 focus:border-slate-700 text-sm font-medium text-slate-800 font-mono transition-all placeholder-slate-400" placeholder="198801082022031001" maxlength="18">
                </div>

                <div>
                    <label for="nik_input" class="block text-sm font-medium text-slate-700 mb-1 uppercase tracking-tight">NIK <span class="text-slate-500 font-normal">(Opsional)</span></label>
                    <input type="text" id="nik_input" name="nik" class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-700 focus:border-slate-700 text-sm font-medium text-slate-800 font-mono transition-all placeholder-slate-400" placeholder="730701XXXXXXXXXX" maxlength="16">
                </div>

                <div>
                    <label for="status_asn_input" class="block text-sm font-medium text-slate-700 mb-1 uppercase tracking-tight">Status ASN <span class="text-slate-500 font-normal">(Opsional)</span></label>
                    <select id="status_asn_input" name="jenisFormasi" class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-700 focus:border-slate-700 text-sm font-medium text-slate-800 appearance-none cursor-pointer transition-all">
                        <option value="" selected>Non-ASN</option>
                        <?php foreach ($status_asn_options as $option): ?>
                            <option value="<?= esc($option['id']) ?>"><?= esc($option['nama_status_asn']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="unit_kerja_input" class="block text-sm font-medium text-slate-700 mb-1 uppercase tracking-tight">Unit Kerja</label>
                    <select id="unit_kerja_input" name="unitKerja" class="choices-search block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-700 focus:border-slate-700 text-sm font-medium text-slate-800 appearance-none cursor-pointer transition-all" required>
                        <option value="" disabled selected>Pilih Unit Kerja...</option>
                        <?php foreach ($unit_kerja_options as $unit): ?>
                            <?php 
                            $unitLabel = esc($unit['nama_unit_kerja']);
                            $isDesa = stripos($unit['nama_unit_kerja'], 'DESA ') === 0 || stripos($unit['nama_unit_kerja'], 'KELURAHAN ') === 0;
                            if ($isDesa && !empty($unit['parent_name'])) {
                                $parentLabel = trim(str_ireplace(['KANTOR KECAMATAN ', 'KANTOR '], '', $unit['parent_name']));
                                $unitLabel .= ' (' . esc($parentLabel) . ')';
                            }
                            ?>
                            <option value="<?= esc($unit['nama_unit_kerja']) ?>"><?= $unitLabel ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100">
                <button type="button" id="preview_btn" class="btn btn-solid">
                    <i class="fas fa-eye mr-2 text-white/80" aria-hidden="true"></i> Pratinjau
                </button>
            </div>
        </form>
    </div>

    <!-- Preview Section -->
    <div id="preview_section" class="hidden bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="bg-slate-50 px-6 py-4 border-b border-slate-200">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-tight">Pratinjau</h3>
        </div>
        <div class="overflow-x-auto">
            <table id="results_table" class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-widest">
                    <tr>
                        <th class="px-6 py-3 border-b border-slate-200 w-12">#</th>
                        <th class="px-6 py-3 border-b border-slate-200">NIP</th>
                        <th class="px-6 py-3 border-b border-slate-200">NIK</th>
                        <th class="px-6 py-3 border-b border-slate-200">Nama Lengkap</th>
                        <th class="px-6 py-3 border-b border-slate-200">Email</th>
                        <th class="px-6 py-3 border-b border-slate-200">Password</th>
                        <th class="px-6 py-3 border-b border-slate-200 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <!-- Populated by JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Execution Progress Section -->
    <div id="progress_section" class="hidden bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="text-[10px] font-bold text-slate-700 uppercase tracking-widest">Progres Eksekusi</h3>
            <span id="progress_text" class="text-[10px] font-bold text-slate-800 uppercase">MEMULAI</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-2">
            <div id="progress_bar" class="bg-slate-700 h-full rounded-full transition-all duration-300" style="width: 0%"></div>
        </div>
        <div id="results_log" class="p-4 bg-slate-800 text-white rounded-lg text-[10px] font-mono h-48 overflow-y-auto custom-scrollbar"></div>
    </div>

    <div class="flex justify-end">
        <button type="button" id="submit_btn" class="btn btn-solid btn-lg" disabled>
            <i class="fas fa-cloud-upload-alt mr-2 text-white/80" aria-hidden="true"></i> Buat Akun
        </button>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/utils.js') ?>"></script>
<script>
(function() {
    'use strict';

    const nameInput = document.getElementById('name_input');
    const nikInput = document.getElementById('nik_input');
    const nipInput = document.getElementById('nip_input');
    const statusAsnSelect = document.getElementById('status_asn_input');
    const unitKerjaSelect = document.getElementById('unit_kerja_input');

    const previewBtn = document.getElementById('preview_btn');
    const previewSection = document.getElementById('preview_section');
    const resultsTableBody = document.querySelector('#results_table tbody');

    const submitBtn = document.getElementById('submit_btn');
    const progressSection = document.getElementById('progress_section');
    const progressBar = document.getElementById('progress_bar');
    const progressText = document.getElementById('progress_text');
    const resultsLog = document.getElementById('results_log');

    let userBatch = []; // Wrap single user in an array to match batch logic

    function fetchCsrfToken() {
        if (typeof window.getCsrfToken === 'function') {
            return window.getCsrfToken();
        }
        if (window.CSRF_COOKIE) {
            const match = document.cookie.match(new RegExp('(^|;\\s*)(' + window.CSRF_COOKIE + ')=([^;]*)'));
            if (match && match[3]) {
                return decodeURIComponent(match[3]);
            }
        }
        return window.CSRF_TOKEN || '';
    }

    function getCsrfHeader() {
        return window.CSRF_HEADER || 'X-CSRF-TOKEN';
    }

    function updateCsrf(result) {
        if (result && result.csrf_token) {
            window.CSRF_TOKEN = result.csrf_token;
        }
    }

    previewBtn.addEventListener('click', async function() {
        const name = nameInput.value.trim();
        const nip = nipInput.value.trim();
        const nik = nikInput.value.trim();
        const statusAsn = statusAsnSelect.value;
        const unitKerja = unitKerjaSelect.value;

        if (!name || !unitKerja) {
            showGlobalAlert('Perhatian', 'Nama dan unit kerja wajib diisi.', 'warning');
            return;
        }

        previewBtn.disabled = true;
        previewBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        resultsTableBody.innerHTML = '<tr><td colspan="8" class="px-10 py-12 text-center text-slate-700 font-bold uppercase tracking-widest text-[10px] animate-pulse">Memeriksa ketersediaan email...</td></tr>';

        // Base Draft Config
        const domain = "@sinjaikab.go.id";
        const cleanedName = name.replace(/[,.']/g, "").toUpperCase();
        const originalUsername = cleanedName.toLowerCase().replace(/\s+/g, "").substring(0, 30 - domain.length);
        const password = generatePassword(name, nip);

        // Build candidate emails list
        const candidateEmails = [`${originalUsername}${domain}`];
        const nipPart = getNipPart(nip);
        if (nipPart) candidateEmails.push(`${originalUsername}${nipPart}${domain}`);
        const secondNipPart = getSecondNipPart(nip);
        if (secondNipPart) candidateEmails.push(`${originalUsername}${secondNipPart}${domain}`);
        const nikPart = getNikPart(nik);
        if (nikPart) candidateEmails.push(`${originalUsername}${nikPart}${domain}`);

        for (let r = 0; r < 5; r++) {
            const rand = String(Math.floor(Math.random() * 90) + 10);
            candidateEmails.push(`${originalUsername}${rand}${domain}`);
        }
        const uniqueCandidates = [...new Set(candidateEmails)];

        // Batch check NIK, NIP, and email candidates in a single call
        const payloadData = {
            emails: uniqueCandidates,
            niks: nik ? [nik] : [],
            nips: nip ? [nip] : []
        };
        const formData = new FormData();
        formData.append('payload_file', new Blob([JSON.stringify(payloadData)], { type: 'application/json' }), 'payload.json');
        formData.append('dummy_file', new Blob(['dummy'], { type: 'text/plain' }), 'dummy.txt');

        const csrfToken = fetchCsrfToken();
        const csrfHeader = getCsrfHeader();
        if (csrfToken) {
            formData.append(window.CSRF_TOKEN_NAME || 'csrf_test_name', csrfToken);
        }

        const checkHeaders = {
            "X-Requested-With": "XMLHttpRequest",
        };
        if (csrfToken) {
            checkHeaders[csrfHeader] = csrfToken;
        }

        const checkUrl = '<?= site_url('user/batch_check_availability') ?>';
        let serverResults = { emails: {}, niks: {}, nips: {} };
        try {
            const response = await fetch(checkUrl, {
                method: "POST",
                headers: checkHeaders,
                body: formData
            });
            const res = await response.json();
            updateCsrf(res);
            if (res.results) {
                serverResults = res.results;
            }
        } catch (e) {
            console.error('Pemeriksaan ketersediaan data gagal:', e);
        }

        const isNikInDb = Boolean(nik && serverResults.niks && serverResults.niks[nik]);
        const isNipInDb = Boolean(nip && serverResults.nips && serverResults.nips[nip]);

        // Select the first available candidate email
        let chosenEmail = "";
        let isAvailable = false;
        for (const cand of uniqueCandidates) {
            if (!serverResults.emails || !serverResults.emails[cand]) {
                chosenEmail = cand;
                isAvailable = true;
                break;
            }
        }

        // If all candidates in batch were taken, run fallback single check
        if (!isAvailable) {
            for (let tries = 0; tries < 10; tries++) {
                const rand = String(Math.floor(Math.random() * 90) + 10);
                const randEmail = `${originalUsername}${rand}${domain}`;
                const check = await checkEmailAvailability(randEmail);
                if (check.available) {
                    chosenEmail = randEmail;
                    isAvailable = true;
                    break;
                }
            }
        }

        if (!chosenEmail) {
            chosenEmail = `${originalUsername}${domain}`;
            isAvailable = false;
        }

        if (isNikInDb || isNipInDb) {
            isAvailable = false;
        }

        const chosenUsername = chosenEmail.substring(0, chosenEmail.indexOf(domain));

        userBatch = [{
            name: cleanedName,
            nik: nik,
            nip: nip,
            jenisFormasi: statusAsn,
            unitKerja: unitKerja,
            generatedUsername: chosenUsername,
            email: chosenEmail,
            password: password,
            isAvailable: isAvailable,
            isNikInDb: isNikInDb,
            isNipInDb: isNipInDb,
            status: "pending"
        }];

        renderResults(userBatch);

        previewBtn.disabled = false;
        previewBtn.innerHTML = '<i class="fas fa-eye mr-2 text-white/80" aria-hidden="true"></i> Pratinjau';
        previewSection.classList.remove('hidden');
        previewSection.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        updateSubmitButtonState();
    });

    function updateSubmitButtonState() {
        const canExecute = userBatch.every(u => u.isAvailable && !u.isNipInDb && !u.isNikInDb);
        submitBtn.disabled = !canExecute;
    }

    function renderResults(batch) {
        resultsTableBody.innerHTML = "";
        batch.forEach((user, index) => {
            let statusBadge;
            const badgeBase = "inline-flex items-center gap-1 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border-0 shadow-sm";

            if (user.status === "created") {
                statusBadge = `<span class="${badgeBase} bg-emerald-100 text-emerald-800"><i class="fas fa-check-circle" aria-hidden="true"></i>Dibuat</span>`;
            } else if (user.status === "failed") {
                statusBadge = `<span class="${badgeBase} bg-red-100 text-red-700" title="${user.errorMessage || 'Gagal'}"><i class="fas fa-times-circle" aria-hidden="true"></i>Gagal</span>`;
            } else if (user.isNikInDb || user.isNipInDb) {
                const hints = [];
                if (user.isNikInDb) hints.push('NIK sudah terdaftar di database');
                if (user.isNipInDb) hints.push('NIP sudah terdaftar di database');
                statusBadge = `<span class="${badgeBase} bg-orange-100 text-orange-700" title="${hints.join(' dan ')}"><i class="fas fa-exclamation-triangle" aria-hidden="true"></i>Sudah Ada</span>`;
            } else if (!user.isAvailable) {
                statusBadge = `<span class="${badgeBase} bg-red-100 text-red-700"><i class="fas fa-times" aria-hidden="true"></i>Dipakai</span>`;
            } else {
                statusBadge = `<span class="${badgeBase} bg-sky-100 text-sky-700"><i class="fas fa-check" aria-hidden="true"></i>Tersedia</span>`;
            }

            const nameCellContent = `<span contenteditable="true" class="editable-name focus:outline-none focus:text-slate-700 transition-colors" data-name-index="${index}">${user.name}</span>`;
            const domain = "@sinjaikab.go.id";
            const username = user.email.substring(0, user.email.indexOf(domain));
            const emailCellContent = `<span contenteditable="true" class="editable-username focus:outline-none focus:text-slate-700 transition-colors" data-username-index="${index}">${username}</span><span class="text-slate-200 font-medium">${domain}</span>`;
            const passwordCellContent = `<span contenteditable="true" class="editable-password font-mono focus:outline-none focus:text-slate-700 transition-colors" data-password-index="${index}">${user.password}</span>`;

            const tagBase = "ml-1.5 px-1.5 py-0.5 rounded text-[8px] font-black uppercase";
            let nikDisplay = `<span class="font-mono text-slate-700">${user.nik || "-"}</span>`;
            if (user.isNikInDb) nikDisplay += `<span class="${tagBase} bg-red-50 text-red-600">DB</span>`;

            let nipDisplay = `<span class="font-mono text-slate-700">${user.nip || "-"}</span>`;
            if (user.isNipInDb) nipDisplay += `<span class="${tagBase} bg-red-50 text-red-600">DB</span>`;

            const row = `
                <tr class="hover:bg-slate-50 transition-colors group">
                    <td class="px-6 py-5 whitespace-nowrap text-[10px] font-black text-slate-700 font-mono">#${index + 1}</td>
                    <td class="px-6 py-5 whitespace-nowrap">${nipDisplay}</td>
                    <td class="px-6 py-5 whitespace-nowrap">${nikDisplay}</td>
                    <td class="px-6 py-5 font-black text-slate-800 tracking-tight whitespace-nowrap">${nameCellContent}</td>
                    <td class="px-6 py-5 whitespace-nowrap font-bold text-slate-700 tracking-tight lowercase">${emailCellContent}</td>
                    <td class="px-6 py-5 whitespace-nowrap">${passwordCellContent}</td>
                    <td class="px-6 py-5 text-center whitespace-nowrap">${statusBadge}</td>
                </tr>`;
            resultsTableBody.insertAdjacentHTML("beforeend", row);

            if (user.status === "failed" && user.errorMessage) {
                const errorRow = `<tr class="error-row"><td colspan="8" class="px-6 py-0"><div class="bg-red-50 text-red-600 px-4 py-2 border-x border-red-200 flex items-center"><i class="fas fa-exclamation-circle mr-3 text-xs opacity-50"></i><span class="text-[10px] font-black uppercase tracking-widest">${user.errorMessage}</span></div></td></tr>`;
                resultsTableBody.insertAdjacentHTML("beforeend", errorRow);
            }
        });
        addEditableListeners();
    }

    function addEditableListeners() {
        document.querySelectorAll(".editable-name, .editable-username, .editable-password").forEach((cell) => {
            cell.addEventListener("blur", handleCellEdit);
            cell.addEventListener("keydown", (e) => {
                if (e.key === "Enter") {
                    e.preventDefault();
                    cell.blur();
                }
            });
        });
    }

    async function handleCellEdit(event) {
        const cell = event.target;
        const index = parseInt(cell.dataset.nameIndex || cell.dataset.usernameIndex || cell.dataset.passwordIndex);
        const user = userBatch[index];
        const newContent = cell.textContent.trim();

        if (cell.classList.contains("editable-name")) {
            if (newContent === user.name) return;
            user.name = newContent;
            user.password = generatePassword(newContent, user.nip);
        } else if (cell.classList.contains("editable-username")) {
            const domain = "@sinjaikab.go.id";
            if (newContent + domain === user.email) return;
            user.email = newContent + domain;
            user.generatedUsername = newContent;
        } else if (cell.classList.contains("editable-password")) {
            if (newContent === user.password) return;
            user.password = newContent;
        }

        const check = await checkEmailAvailability(user.email);
        user.isAvailable = Boolean(check.available) && !user.isNikInDb && !user.isNipInDb;
        renderResults(userBatch);
        updateSubmitButtonState();
    }

    submitBtn.addEventListener('click', async function() {
        if (!userBatch.length) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        progressSection.classList.remove('hidden');
        progressSection.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        resultsLog.innerHTML = '';

        const user = userBatch[0];
        progressText.textContent = "100% Memproses 1 dari 1";
        progressBar.style.width = '100%';

        try {
            logResult(user.email, 'INFO', 'Mengirim data ke server...');

            const formData = new FormData();
            formData.append('payload_file', new Blob([JSON.stringify({ ...user, quota: 1024 })], { type: 'application/json' }), 'payload.json');
            formData.append('dummy_file', new Blob(['dummy'], { type: 'text/plain' }), 'dummy.txt');

            const csrfToken = fetchCsrfToken();
            const csrfHeader = getCsrfHeader();
            if (csrfToken) {
                formData.append(window.CSRF_TOKEN_NAME || 'csrf_test_name', csrfToken);
            }

            const requestHeaders = {
                "X-Requested-With": "XMLHttpRequest",
            };
            if (csrfToken) {
                requestHeaders[csrfHeader] = csrfToken;
            }

            const response = await fetch('<?= site_url('email/create_single') ?>', {
                method: 'POST',
                headers: requestHeaders,
                body: formData
            });

            let result;
            try {
                result = await response.json();
            } catch (jsonErr) {
                result = { success: false, message: response.status === 403 ? "Sesi berakhir. Muat ulang halaman ini." : "Respons server tidak valid." };
            }
            updateCsrf(result);

            if (response.ok && result.success) {
                user.status = "created";
                logResult(user.email, 'SUCCESS', 'Akun terbuat. Membuka halaman detail...');
                renderResults(userBatch);
                const createdEmail = result.email || user.email;
                const username = createdEmail.split('@')[0];
                setTimeout(() => {
                    window.location.href = '<?= site_url('email/detail/') ?>' + encodeURIComponent(username);
                }, 800);
            } else {
                const errorMsg = result.message || 'Gagal membuat akun.';
                user.status = "failed";
                user.errorMessage = errorMsg;

                if (errorMsg.toLowerCase().includes('strength') || errorMsg.toLowerCase().includes('weak')) {
                    const altPw = generatePassword(user.name, user.nip, true);
                    if (user.password === altPw) user.password = altPw + '*';
                    else user.password = altPw;
                    logResult(user.email, 'WEAK PW', 'Password berubah. Klik Buat Akun.');
                } else {
                    logResult(user.email, 'FAILURE', errorMsg);
                }
                renderResults(userBatch);
            }
        } catch (error) {
            user.status = "failed";
            user.errorMessage = error.message;
            logResult(user.email, 'FAILURE', error.message);
            renderResults(userBatch);
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-cloud-upload-alt mr-2 text-white/80" aria-hidden="true"></i> Buat Akun';
            updateSubmitButtonState();
        }
    });

    function logResult(email, status, message) {
        const colors = {
            'SUCCESS': 'text-slate-500',
            'FAILURE': 'text-red-500',
            'WEAK PW': 'text-amber-500',
            'INFO': 'text-slate-500'
        };
        const entry = `<div>[<span class="${colors[status] || 'text-white'} font-bold">${status}</span>] ${email}: ${message}</div>`;
        resultsLog.insertAdjacentHTML("beforeend", entry);
        resultsLog.scrollTop = resultsLog.scrollHeight;
    }

    async function checkNikOnServer(nik) {
        if (!nik) return { exists: false };
        try {
            const csrfToken = fetchCsrfToken();
            const headers = {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
            };
            if (csrfToken) {
                headers[getCsrfHeader()] = csrfToken;
            }
            const response = await fetch('<?= site_url('user/check_niknip') ?>', {
                method: "POST",
                headers: headers,
                body: JSON.stringify({ nik: nik }),
            });
            if (!response.ok) {
                return { exists: false, message: "Kendala server saat pemeriksaan NIK." };
            }
            const res = await response.json();
            updateCsrf(res);
            return res;
        } catch (error) {
            console.error("Kendala jaringan saat memeriksa NIK:", error);
            return { exists: false, message: "Kendala jaringan." };
        }
    }

    async function checkNipOnServer(nip) {
        if (!nip) return { exists: false };
        try {
            const csrfToken = fetchCsrfToken();
            const headers = {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
            };
            if (csrfToken) {
                headers[getCsrfHeader()] = csrfToken;
            }
            const response = await fetch('<?= site_url('user/check_niknip') ?>', {
                method: "POST",
                headers: headers,
                body: JSON.stringify({ nip: nip }),
            });
            if (!response.ok) {
                return { exists: false, message: "Kendala server saat pemeriksaan NIP." };
            }
            const res = await response.json();
            updateCsrf(res);
            return res;
        } catch (error) {
            console.error("Kendala jaringan saat memeriksa NIP:", error);
            return { exists: false, message: "Kendala jaringan." };
        }
    }

    async function checkEmailAvailability(email) {
        try {
            const csrfToken = fetchCsrfToken();
            const headers = {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
            };
            if (csrfToken) {
                headers[getCsrfHeader()] = csrfToken;
            }
            const response = await fetch('<?= site_url('user/check_email') ?>', {
                method: "POST",
                headers: headers,
                body: JSON.stringify({ email: email }),
            });
            if (!response.ok) {
                return { available: false, message: "Kendala server saat pemeriksaan ketersediaan email." };
            }
            const res = await response.json();
            updateCsrf(res);
            return res;
        } catch (error) {
            console.error("Kendala jaringan saat memeriksa ketersediaan email:", error);
            return { available: false, message: "Kendala jaringan." };
        }
    }

    function getNipPart(nip) {
        return (typeof nip === "string" && nip.length >= 4) ? nip.substring(2, 4) : "";
    }

    function getSecondNipPart(nip) {
        return (typeof nip === "string" && nip.length >= 8) ? nip.substring(6, 8) : "";
    }

    function getNikPart(nik) {
        return (typeof nik === "string" && nik.length >= 12) ? nik.substring(10, 12) : "";
    }

    function updateDraft() {
        /* Handled by preview logic now */ }
})();
</script>
<?= $this->endSection() ?>