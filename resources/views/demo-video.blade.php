<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SaniaTrace - Video Demo Lengkap Role Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen antialiased selection:bg-blue-600 selection:text-white p-3 sm:p-6 flex flex-col items-center justify-center">

    <div class="w-full max-w-5xl space-y-4">
        
        <!-- Video Header & Quick Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-900/90 p-4 rounded-2xl border border-slate-800 shadow-xl">
            <div class="flex items-center gap-3">
                <a href="{{ url('/dashboard') }}" class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition" title="Kembali ke Dashboard">
                    &larr;
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-red-500/20 text-red-400 border border-red-500/30 text-[10px] font-bold tracking-wider uppercase">
                            <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                            Official Video Demo Player
                        </span>
                        <span class="text-xs text-slate-400 font-mono">1080p HD &bull; Voiceover &bull; 10 Menu</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-heading font-extrabold text-white mt-0.5">
                        Demo Lengkap Seluruh Fitur Role Administrator
                    </h1>
                </div>
            </div>

            <!-- Download & Native Recording Actions -->
            <div class="flex items-center gap-2 flex-wrap">
                <button type="button"
                        id="btn-record-download"
                        onclick="toggleRecordDownload()"
                        class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition flex items-center gap-2 shadow-lg shadow-emerald-900/30">
                    <span id="record-icon">⏺</span>
                    <span id="record-text">Rekam & Unduh Video (.webm)</span>
                </button>

                <button type="button"
                        onclick="toggleVoice()"
                        id="voice-toggle-btn"
                        class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-semibold transition flex items-center gap-1.5"
                        title="Aktifkan / Matikan Suara Narator Bahasa Indonesia">
                    <span id="voice-icon">🔊</span>
                    <span id="voice-text">Suara: ON</span>
                </button>
            </div>
        </div>

        <!-- Video Player Frame Container (16:9 Aspect Ratio) -->
        <div class="relative w-full rounded-2xl overflow-hidden border-2 border-slate-800 shadow-2xl bg-black group" style="box-shadow: 0 25px 50px -12px rgba(11, 31, 68, 0.75);">
            <!-- Canvas Video Display (1280x720) -->
            <canvas id="videoCanvas" width="1280" height="720" class="w-full h-auto block bg-slate-950 cursor-pointer" onclick="togglePlay()"></canvas>

            <!-- Big Center Play Button Overlay (when paused) -->
            <div id="big-play-overlay" onclick="togglePlay()" class="absolute inset-0 flex items-center justify-center bg-black/40 backdrop-blur-xs cursor-pointer transition-opacity">
                <div class="w-20 h-20 rounded-full bg-blue-600/90 text-white flex items-center justify-center pl-1 text-3xl shadow-2xl hover:scale-110 transition-all border border-white/20">
                    ▶
                </div>
            </div>

            <!-- Recording Badge Indicator (Top Right of Canvas) -->
            <div id="recording-badge" class="hidden absolute top-4 right-4 z-30 px-3 py-1.5 rounded-xl bg-red-600/90 backdrop-blur-md text-white font-bold text-xs flex items-center gap-2 shadow-lg animate-pulse border border-white/20">
                <span class="w-2.5 h-2.5 rounded-full bg-white"></span>
                <span>MEREKAM VIDEO KE FILE...</span>
            </div>

            <!-- Subtitles Banner (Bottom Overlay of Canvas) -->
            <div class="absolute bottom-16 left-4 right-4 z-20 pointer-events-none flex justify-center">
                <div id="subtitles-box" class="px-5 py-2.5 rounded-xl bg-slate-950/85 backdrop-blur-md text-slate-100 text-xs sm:text-sm font-medium border border-white/15 shadow-2xl text-center max-w-2xl leading-relaxed">
                    Selamat datang di demonstrasi lengkap sistem logistik SaniaTrace.
                </div>
            </div>

            <!-- Video Player Controls Bar (Bottom) -->
            <div class="absolute bottom-0 left-0 right-0 z-30 bg-gradient-to-t from-black/95 via-black/80 to-transparent p-3 pt-6 flex flex-col gap-2">
                <!-- Timeline Scrubber -->
                <div class="relative flex items-center group/scrubber cursor-pointer" onclick="seekVideo(event)">
                    <div class="w-full h-1.5 bg-slate-700/80 rounded-full overflow-hidden">
                        <div id="video-progress" class="h-full bg-blue-500 w-0 transition-all duration-100"></div>
                    </div>
                </div>

                <!-- Controls Buttons Row -->
                <div class="flex items-center justify-between text-xs text-slate-300">
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="togglePlay()" id="btn-play-pause" class="text-white hover:text-blue-400 font-bold transition text-base">
                            ▶
                        </button>
                        <button type="button" onclick="restartVideo()" class="text-slate-400 hover:text-white transition" title="Ulangi dari Awal">
                            ⏮
                        </button>
                        <span id="time-display" class="font-mono text-[11px] text-slate-400">00:00 / 02:30</span>
                        <span class="w-px h-3 bg-slate-700 mx-1"></span>
                        <span id="current-scene-label" class="font-semibold text-blue-400 truncate max-w-[240px] sm:max-w-md">1. Dashboard & KPI SLA</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Speed Selector -->
                        <button type="button" onclick="changeSpeed()" id="speed-btn" class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 hover:text-white text-[11px] font-mono font-bold border border-slate-700">
                            1.0x
                        </button>
                        <!-- Fullscreen -->
                        <button type="button" onclick="toggleFullscreen()" class="p-1 text-slate-400 hover:text-white transition" title="Layar Penuh">
                            ⛶
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chapter Marks Navigation (10 Menus) -->
        <div class="bg-slate-900/90 p-4 rounded-2xl border border-slate-800 space-y-2.5">
            <div class="flex items-center justify-between text-xs">
                <span class="font-bold text-white uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                    <span>📑</span>
                    <span>Daftar Bab & Menu Video (Klik untuk Lompat ke Menu):</span>
                </span>
                <span class="text-slate-400 text-[11px]">Total 10 Menu Lengkap</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-1.5 text-xs font-semibold">
                <button onclick="jumpToScene(0)" id="chapter-0" class="chapter-btn p-2 rounded-xl bg-blue-600 text-white text-left transition truncate">1. Dashboard</button>
                <button onclick="jumpToScene(1)" id="chapter-1" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">2. Shipments</button>
                <button onclick="jumpToScene(2)" id="chapter-2" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">3. Global Map</button>
                <button onclick="jumpToScene(3)" id="chapter-3" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">4. Reports</button>
                <button onclick="jumpToScene(4)" id="chapter-4" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">5. Notifications</button>
                <button onclick="jumpToScene(5)" id="chapter-5" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">6. Carriers</button>
                <button onclick="jumpToScene(6)" id="chapter-6" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">7. Locations / Hubs</button>
                <button onclick="jumpToScene(7)" id="chapter-7" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">8. Warehouses</button>
                <button onclick="jumpToScene(8)" id="chapter-8" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">9. Users</button>
                <button onclick="jumpToScene(9)" id="chapter-9" class="chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate">10. Audit Logs</button>
            </div>
        </div>

        <!-- Windows Native Screen Recording Guide Callout -->
        <div class="p-4 rounded-2xl bg-gradient-to-r from-blue-950/60 to-slate-900 border border-blue-800/40 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-slate-300">
            <div class="space-y-1">
                <span class="font-bold text-white flex items-center gap-1.5">
                    <span class="text-base">💡</span>
                    <span>Ingin Merekam Suara Anda Sendiri Sambil Demo?</span>
                </span>
                <p class="text-slate-400 leading-relaxed text-[11px]">
                    Tekan tombol shortcut bawaan Windows: <strong class="text-white font-mono bg-slate-800 px-1.5 py-0.5 rounded border border-slate-700">Win + Alt + R</strong> pada keyboard Anda. Windows akan langsung merekam layar beserta mikrofon Anda ke file MP4 resolusi tinggi tanpa perlu install aplikasi apapun!
                </p>
            </div>
            <a href="{{ url('/global-map') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition shadow-sm shrink-0">
                Buka Peta Asli &rarr;
            </a>
        </div>

    </div>

    <!-- Video Rendering & Animation Engine -->
    <script>
        const canvas = document.getElementById('videoCanvas');
        const ctx = canvas.getContext('2d');

        // Scene Definitions (10 Menu Lengkap Berbahasa Indonesia)
        const scenes = [
            {
                id: 'dashboard',
                menuIndex: 0,
                menuTitle: 'Dashboard (Beranda Utama)',
                duration: 15,
                subtitle: "Menu 1: Dashboard. Menampilkan 6 kartu ringkasan kargo (Total: 21 pengiriman, 17 sedang berjalan, 3 terlambat, 4 tertahan kendala), diagram status, dan peringatan keterlambatan batas waktu 12 jam.",
                narration: "Menu pertama adalah Dashboard atau Beranda Utama. Di sini Administrator memantau kondisi pengiriman barang di seluruh dunia secara langsung, melihat grafik perjalanan barang, dan menerima peringatan otomatis bila ada barang yang terlambat lebih dari 12 jam.",
                render: renderDashboardScene
            },
            {
                id: 'shipments',
                menuIndex: 1,
                menuTitle: 'Shipments (Daftar Pengiriman Barang)',
                duration: 16,
                subtitle: "Menu 2: Pengiriman Barang. Mengelola seluruh muatan di jalur Laut, Udara, dan Darat. Terdapat tombol Tambah Pengiriman Baru serta hak khusus Admin untuk mengoreksi data barang yang sudah tiba.",
                narration: "Menu kedua adalah Daftar Pengiriman Barang. Administrator dapat menambah, mengubah, dan menghapus data pengiriman. Hak istimewa Admin adalah dapat membuka dan mengoreksi data barang yang sudah sampai di tujuan jika diperlukan perbaikan data resmi.",
                render: renderShipmentsScene
            },
            {
                id: 'global-map',
                menuIndex: 2,
                menuTitle: 'Global Map (Peta Pelacakan Dunia)',
                duration: 18,
                subtitle: "Menu 3: Peta Dunia. Memetakan 21 armada kapal, pesawat, dan truk di peta satelit bumi resolusi tinggi, garis rute perjalanan, serta pencarian instan untuk terbang langsung ke posisi kargo.",
                narration: "Menu ketiga adalah Peta Pelacakan Dunia. Peta satelit ini menampilkan posisi kapal, pesawat, dan truk kontainer. Fitur pencarian memudahkan kita mengetik nomor resi atau nama kota untuk langsung terbang menuju titik koordinat armada tersebut.",
                render: renderGlobalMapScene
            },
            {
                id: 'reports',
                menuIndex: 3,
                menuTitle: 'Reports (Laporan Kinerja & Ketepatan Waktu)',
                duration: 14,
                subtitle: "Menu 4: Laporan. Evaluasi ketepatan waktu setiap maskapai pengangkut (Garuda, Samudera, Maersk, KALOG), penyaringan tanggal, tombol cetak laporan resmi, dan tombol unduh data Excel.",
                narration: "Menu keempat adalah Laporan. Di sini pimpinan dapat mengevaluasi perusahaan pengangkut mana yang paling tepat waktu dan mana yang sering terlambat, lengkap dengan tombol cetak dokumen dan unduh file Excel.",
                render: renderReportsScene
            },
            {
                id: 'notifications',
                menuIndex: 4,
                menuTitle: 'Notifications (Pemberitahuan & Peringatan)',
                duration: 12,
                subtitle: "Menu 5: Pemberitahuan. Pusat pesan darurat yang memberitahukan secara langsung saat barang tertahan bea cukai pelabuhan atau saat barang berhasil sampai di tujuan.",
                narration: "Menu kelima adalah Pemberitahuan. Sistem otomatis mengirimkan pesan peringatan saat ada kargo yang tertahan pemeriksaan bea cukai atau saat barang telah sukses diterima pelanggan.",
                render: renderNotificationsScene
            },
            {
                id: 'carriers',
                menuIndex: 5,
                menuTitle: 'Carriers (Perusahaan Pengangkut / Maskapai)',
                duration: 13,
                subtitle: "Menu 6: Perusahaan Pengangkut. Mengelola data rekanan resmi maskapai kapal laut, kargo udara, dan kereta logistik (Garuda Indonesia, Samudera, Maersk, KALOG) beserta status operasionalnya.",
                narration: "Menu keenam adalah Data Perusahaan Pengangkut. Administrator mengelola mitra resmi pengangkutan seperti Garuda Indonesia, Samudera Shipping, dan Kereta Logistik KALOG.",
                render: renderCarriersScene
            },
            {
                id: 'locations',
                menuIndex: 6,
                menuTitle: 'Locations / Hubs (Pelabuhan, Bandara, Terminal)',
                duration: 14,
                subtitle: "Menu 7: Pelabuhan & Terminal. Menyimpan data pelabuhan laut Tanjung Priok dan Rotterdam, bandara Soekarno-Hatta dan Frankfurt, lengkap dengan titik koordinat garis lintang dan bujur.",
                narration: "Menu ketujuh adalah Data Pelabuhan dan Bandara. Menyimpan kode resmi dunia dan koordinat GPS pelabuhan laut serta bandara udara yang menjadi titik awal dan akhir rute kargo di peta.",
                render: renderLocationsScene
            },
            {
                id: 'warehouses',
                menuIndex: 7,
                menuTitle: 'Warehouses (Gudang & Kawasan Berikat)',
                duration: 12,
                subtitle: "Menu 8: Gudang Logistik. Mengelola titik transit pergudangan dan kawasan berikat penimbunan barang sementara seperti Cikarang Dry Port.",
                narration: "Menu kedelapan adalah Gudang Logistik. Mengelola fasilitas gudang transit dan kawasan berikat darat sebelum kargo dimuat ke dalam kapal laut atau pesawat kargo.",
                render: renderWarehousesScene
            },
            {
                id: 'users',
                menuIndex: 8,
                menuTitle: 'Users (Pengguna & Pembagian Peran)',
                duration: 13,
                subtitle: "Menu 9: Pengguna Sistem. Pengelolaan akun dan hak akses: Administrator (hak penuh), Operator (input harian), dan Pelanggan (hanya bisa melihat kargonya sendiri).",
                narration: "Menu kesembilan adalah Manajemen Pengguna. Administrator membagi hak akses ke tiga tingkatan: Admin berkuasa penuh, Operator bertugas memasukkan data harian, dan Pelanggan hanya bisa melihat barang miliknya sendiri.",
                render: renderUsersScene
            },
            {
                id: 'audit-logs',
                menuIndex: 9,
                menuTitle: 'Audit Logs (Buku Catatan Keamanan Sistem)',
                duration: 15,
                subtitle: "Menu 10: Catatan Riwayat Keamanan. Rekaman otomatis yang mencatat tanggal, jam, nama pengguna, aksi perubahan data, nilai sebelum dan sesudah diedit, serta alamat IP perangkat.",
                narration: "Menu kesepuluh adalah Catatan Keamanan Audit. Menu ini membuktikan sistem aman dan transparan karena setiap perubahan data, identitas pengubah, dan alamat IP komputer tercatat secara permanen tanpa bisa dihapus.",
                render: renderAuditLogsScene
            }
        ];

        // Total duration calculation
        const totalDuration = scenes.reduce((acc, s) => acc + s.duration, 0);

        let currentSceneIndex = 0;
        let isPlaying = false;
        let playbackSpeed = 1.0;
        let voiceEnabled = true;
        let sceneTime = 0; // seconds inside current scene
        let lastFrameTimestamp = null;
        let animFrameId = null;

        // Media Recording state
        let mediaRecorder = null;
        let recordedChunks = [];
        let isRecording = false;

        // Virtual Mouse Cursor Position & Click Ripple
        let cursorX = 140;
        let cursorY = 160;
        let targetCursorX = 140;
        let targetCursorY = 160;
        let clickRippleRadius = 0;
        let clickRippleOpacity = 0;

        // --- Video Player Controls ---

        function togglePlay() {
            isPlaying = !isPlaying;
            document.getElementById('btn-play-pause').innerText = isPlaying ? '⏸' : '▶';
            document.getElementById('big-play-overlay').style.display = isPlaying ? 'none' : 'flex';

            if (isPlaying) {
                lastFrameTimestamp = performance.now();
                speakNarration(scenes[currentSceneIndex].narration);
                animate(lastFrameTimestamp);
            } else {
                if (window.speechSynthesis) window.speechSynthesis.cancel();
            }
        }

        function restartVideo() {
            jumpToScene(0);
        }

        function jumpToScene(index) {
            currentSceneIndex = index;
            sceneTime = 0;
            updateChapterButtons();
            const scene = scenes[currentSceneIndex];
            document.getElementById('current-scene-label').innerText = `${scene.menuIndex + 1}. ${scene.menuTitle}`;
            document.getElementById('subtitles-box').innerText = scene.subtitle;

            // Move cursor to sidebar menu position
            targetCursorX = 110;
            targetCursorY = 120 + (scene.menuIndex * 38);
            triggerClickEffect(targetCursorX, targetCursorY);

            if (isPlaying) {
                speakNarration(scene.narration);
            }
        }

        function updateChapterButtons() {
            document.querySelectorAll('.chapter-btn').forEach((btn, i) => {
                if (i === currentSceneIndex) {
                    btn.className = 'chapter-btn p-2 rounded-xl bg-blue-600 text-white text-left transition truncate shadow-md';
                } else {
                    btn.className = 'chapter-btn p-2 rounded-xl bg-slate-800 text-slate-400 hover:bg-slate-700 text-left transition truncate';
                }
            });
        }

        function changeSpeed() {
            if (playbackSpeed === 1.0) playbackSpeed = 1.25;
            else if (playbackSpeed === 1.25) playbackSpeed = 1.5;
            else playbackSpeed = 1.0;
            document.getElementById('speed-btn').innerText = playbackSpeed.toFixed(2) + 'x';
        }

        function toggleVoice() {
            voiceEnabled = !voiceEnabled;
            const icon = document.getElementById('voice-icon');
            const text = document.getElementById('voice-text');
            if (voiceEnabled) {
                icon.innerText = '🔊';
                text.innerText = 'Suara: ON';
                if (isPlaying) speakNarration(scenes[currentSceneIndex].narration);
            } else {
                icon.innerText = '🔇';
                text.innerText = 'Suara: OFF';
                if (window.speechSynthesis) window.speechSynthesis.cancel();
            }
        }

        function speakNarration(text) {
            if (!voiceEnabled || !window.speechSynthesis) return;
            window.speechSynthesis.cancel();
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID';
            utterance.rate = 1.0 * playbackSpeed;
            window.speechSynthesis.speak(utterance);
        }

        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                canvas.parentElement.requestFullscreen().catch(err => {});
            } else {
                document.exitFullscreen();
            }
        }

        function triggerClickEffect(x, y) {
            clickRippleRadius = 5;
            clickRippleOpacity = 1.0;
        }

        // --- Media Recording (.webm export) ---

        function toggleRecordDownload() {
            if (isRecording) {
                stopRecording();
            } else {
                startRecording();
            }
        }

        function startRecording() {
            try {
                const stream = canvas.captureStream(30); // 30 FPS
                recordedChunks = [];
                mediaRecorder = new MediaRecorder(stream, { mimeType: 'video/webm; codecs=vp9' });

                mediaRecorder.ondataavailable = (e) => {
                    if (e.data.size > 0) recordedChunks.push(e.data);
                };

                mediaRecorder.onstop = () => {
                    const blob = new Blob(recordedChunks, { type: 'video/webm' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = 'SaniaTrace_Video_Demo_Admin_Lengkap.webm';
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(() => {
                        document.body.removeChild(a);
                        window.URL.revokeObjectURL(url);
                    }, 100);
                };

                mediaRecorder.start();
                isRecording = true;
                document.getElementById('recording-badge').classList.remove('hidden');
                document.getElementById('record-text').innerText = '⏹ Selesai & Simpan Video';
                document.getElementById('btn-record-download').className = 'px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-500 text-white font-bold text-xs transition flex items-center gap-2 shadow-lg animate-pulse';

                // Start from scene 0 and play automatically
                jumpToScene(0);
                if (!isPlaying) togglePlay();
            } catch (err) {
                alert('Perekaman browser didukung pada Chrome/Edge modern. Anda juga dapat menggunakan tombol Win + Alt + R untuk merekam langsung ke MP4!');
            }
        }

        function stopRecording() {
            if (mediaRecorder && isRecording) {
                mediaRecorder.stop();
                isRecording = false;
                document.getElementById('recording-badge').classList.add('hidden');
                document.getElementById('record-text').innerText = 'Rekam & Unduh Video (.webm)';
                document.getElementById('btn-record-download').className = 'px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition flex items-center gap-2 shadow-lg shadow-emerald-900/30';
            }
        }

        // --- Main Animation Loop ---

        function animate(now) {
            if (!isPlaying) return;

            const delta = (now - lastFrameTimestamp) / 1000;
            lastFrameTimestamp = now;

            sceneTime += delta * playbackSpeed;
            const currentScene = scenes[currentSceneIndex];

            // Smooth cursor movement towards target
            cursorX += (targetCursorX - cursorX) * 0.1;
            cursorY += (targetCursorY - cursorY) * 0.1;

            if (clickRippleOpacity > 0) {
                clickRippleRadius += 1.5;
                clickRippleOpacity -= 0.04;
            }

            // Check if scene duration is finished
            if (sceneTime >= currentScene.duration) {
                if (currentSceneIndex < scenes.length - 1) {
                    jumpToScene(currentSceneIndex + 1);
                } else {
                    // Finished entire video
                    if (isRecording) stopRecording();
                    togglePlay();
                    return;
                }
            }

            // Update Progress Bar & Timestamp
            let elapsedTotal = 0;
            for (let i = 0; i < currentSceneIndex; i++) {
                elapsedTotal += scenes[i].duration;
            }
            elapsedTotal += sceneTime;
            const pct = (elapsedTotal / totalDuration) * 100;
            document.getElementById('video-progress').style.width = pct + '%';

            const curMin = String(Math.floor(elapsedTotal / 60)).padStart(2, '0');
            const curSec = String(Math.floor(elapsedTotal % 60)).padStart(2, '0');
            const totMin = String(Math.floor(totalDuration / 60)).padStart(2, '0');
            const totSec = String(Math.floor(totalDuration % 60)).padStart(2, '0');
            document.getElementById('time-display').innerText = `${curMin}:${curSec} / ${totMin}:${totSec}`;

            // Render Current Scene onto 1280x720 Canvas
            renderBaseFrame(currentScene);
            currentScene.render(sceneTime);
            renderCursor();

            animFrameId = requestAnimationFrame(animate);
        }

        // --- Canvas Drawing Routines (High-Fidelity 1280x720) ---

        function renderBaseFrame(scene) {
            // Background
            ctx.fillStyle = '#081325';
            ctx.fillRect(0, 0, 1280, 720);

            // Left Sidebar (Width: 260px)
            ctx.fillStyle = '#0B1F44';
            ctx.fillRect(0, 0, 260, 720);

            // Sidebar Right Border
            ctx.strokeStyle = '#1e3a6d';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(260, 0);
            ctx.lineTo(260, 720);
            ctx.stroke();

            // Brand Logo
            ctx.fillStyle = '#2563EB';
            ctx.beginPath();
            ctx.arc(38, 42, 16, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 15px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('ST', 28, 48);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 18px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('SaniaTrace', 65, 42);

            ctx.fillStyle = '#94A3B8';
            ctx.font = 'bold 9px Inter, sans-serif';
            ctx.fillText('SISTEM LOGISTIK MULTIMODA', 65, 54);

            // Menu Section 1 Header
            ctx.fillStyle = '#64748B';
            ctx.font = 'bold 10px Inter, sans-serif';
            ctx.fillText('MENU UTAMA OPERASIONAL', 20, 95);

            // 10 Menu Items Array
            const menuItems = [
                { title: 'Dashboard', icon: '📊' },
                { title: 'Shipments', icon: '📦' },
                { title: 'Global Map', icon: '🌐' },
                { title: 'Reports', icon: '📈' },
                { title: 'Notifications', icon: '🔔' },
                { title: 'Carriers', icon: '🚢' },
                { title: 'Locations / Hubs', icon: '⚓' },
                { title: 'Warehouses', icon: '🏬' },
                { title: 'Users', icon: '👥' },
                { title: 'Audit Logs', icon: '🛡️' }
            ];

            menuItems.forEach((item, idx) => {
                let y = 120 + (idx * 38);
                if (idx === 5) {
                    // Menu Section 2 Header
                    ctx.fillStyle = '#64748B';
                    ctx.font = 'bold 10px Inter, sans-serif';
                    ctx.fillText('ADMINISTRASI & MASTER DATA', 20, y - 10);
                    y += 12;
                }

                const isCurrent = scene.menuIndex === idx;

                if (isCurrent) {
                    // Active Pill Background
                    ctx.fillStyle = '#FFFFFF';
                    roundRect(ctx, 16, y - 16, 228, 30, 8, true, false);

                    ctx.fillStyle = '#0B1F44';
                    ctx.font = 'bold 12px Inter, sans-serif';
                    ctx.fillText(`${item.icon}  ${item.title}`, 28, y + 4);
                } else {
                    ctx.fillStyle = '#94A3B8';
                    ctx.font = '500 12px Inter, sans-serif';
                    ctx.fillText(`${item.icon}  ${item.title}`, 28, y + 4);
                }
            });

            // Sidebar Bottom User Profile Box
            ctx.fillStyle = '#06132b';
            ctx.fillRect(0, 645, 260, 75);
            ctx.strokeStyle = '#1e3a6d';
            ctx.strokeRect(0, 645, 260, 1);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('SaniaTrace System Admin', 20, 672);

            ctx.fillStyle = '#64748B';
            ctx.font = '10px monospace';
            ctx.fillText('admin@saniatrace.test', 20, 688);

            ctx.fillStyle = '#2563EB';
            roundRect(ctx, 185, 665, 55, 18, 4, true, false);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 9px monospace';
            ctx.fillText('ADMIN', 196, 678);

            // Right Main Header Bar (260 to 1280)
            ctx.fillStyle = '#0E1E38';
            ctx.fillRect(260, 0, 1020, 65);
            ctx.strokeStyle = '#1e3a6d';
            ctx.beginPath();
            ctx.moveTo(260, 65);
            ctx.lineTo(1280, 65);
            ctx.stroke();

            // Header Title
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 18px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(scene.menuTitle, 290, 40);

            // Top Status Indicators
            ctx.fillStyle = '#10B981';
            ctx.beginPath();
            ctx.arc(840, 36, 4, 0, Math.PI*2);
            ctx.fill();

            ctx.fillStyle = '#CBD5E1';
            ctx.font = '11px Inter, sans-serif';
            ctx.fillText('Koridor: Asia Tenggara → Eropa  |  Batas Toleransi Keterlambatan: 12 Jam', 852, 40);
        }

        // --- Individual Scene Renderers ---

        function renderDashboardScene(t) {
            // 4 KPI Summary Cards
            const cards = [
                { label: 'TOTAL VOLUME', val: '21', sub: 'Consignments', col: '#FFFFFF', bg: '#13284c' },
                { label: 'IN TRANSIT', val: '17', sub: 'Moving (SLA OK)', col: '#38BDF8', bg: '#13284c' },
                { label: 'DELAYED (+SLA)', val: '3', sub: 'Behind ETA (>12h)', col: '#F59E0B', bg: '#2b2111' },
                { label: 'EXCEPTIONS', val: '4', sub: 'Active Customs Hold', col: '#EF4444', bg: '#2b1315' }
            ];

            cards.forEach((c, i) => {
                const x = 290 + (i * 240);
                ctx.fillStyle = c.bg;
                roundRect(ctx, x, 85, 225, 95, 12, true, false);

                ctx.fillStyle = '#94A3B8';
                ctx.font = 'bold 10px Inter, sans-serif';
                ctx.fillText(c.label, x + 16, 112);

                ctx.fillStyle = c.col;
                ctx.font = 'bold 28px monospace';
                ctx.fillText(c.val, x + 16, 148);

                ctx.fillStyle = '#CBD5E1';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(c.sub, x + 16, 168);
            });

            // SLA Delay Alert Banner
            ctx.fillStyle = '#78350F';
            roundRect(ctx, 290, 195, 945, 42, 8, true, false);
            ctx.fillStyle = '#FDE68A';
            ctx.font = 'bold 12px Inter, sans-serif';
            ctx.fillText('⚠️  PERINGATAN SLA OTOMATIS: CT-2026-0001 (Kapal Samudera) mengalami deviasi +14.5 jam melewati batas toleransi 12 jam!', 310, 221);

            // Multimodal Tabs
            const modes = [
                { label: '⚓ Laut / Ocean Freight: 13 Kargo Aktif', bg: '#1E1B4B' },
                { label: '✈️ Udara / Air Freight: 4 Kargo Aktif', bg: '#082F49' },
                { label: '🚛 Darat / Land & Rail: 4 Kargo Aktif', bg: '#451A03' }
            ];
            modes.forEach((m, i) => {
                const x = 290 + (i * 320);
                ctx.fillStyle = m.bg;
                roundRect(ctx, x, 250, 305, 55, 10, true, false);
                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 12px Inter, sans-serif';
                ctx.fillText(m.label, x + 20, 282);
            });

            // Simulated Charts (Donut + Bar)
            ctx.fillStyle = '#0F213E';
            roundRect(ctx, 290, 320, 440, 230, 12, true, false);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 13px Inter, sans-serif';
            ctx.fillText('Fleet Status Distribution (Lifecycle Breakdown)', 310, 345);

            // Donut Chart Drawing
            const cx = 510, cy = 445;
            ctx.lineWidth = 26;
            ctx.strokeStyle = '#2563EB'; // In transit
            ctx.beginPath(); ctx.arc(cx, cy, 60, 0, Math.PI * 1.4); ctx.stroke();
            ctx.strokeStyle = '#10B981'; // Delivered
            ctx.beginPath(); ctx.arc(cx, cy, 60, Math.PI * 1.4, Math.PI * 1.7); ctx.stroke();
            ctx.strokeStyle = '#F59E0B'; // Delayed
            ctx.beginPath(); ctx.arc(cx, cy, 60, Math.PI * 1.7, Math.PI * 2); ctx.stroke();

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 18px monospace';
            ctx.fillText('85.7%', cx - 22, cy + 6);

            // Volume by Carrier Bar Chart
            ctx.fillStyle = '#0F213E';
            roundRect(ctx, 750, 320, 485, 230, 12, true, false);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 13px Inter, sans-serif';
            ctx.fillText('Volume by Carrier (Carrier Allocation)', 770, 345);

            const carriers = [
                { name: 'Samudera', val: 7, col: '#38BDF8' },
                { name: 'Maersk', val: 6, col: '#10B981' },
                { name: 'Garuda Air', val: 4, col: '#F59E0B' },
                { name: 'KALOG Rail', val: 4, col: '#818CF8' }
            ];
            carriers.forEach((cr, i) => {
                const y = 375 + (i * 38);
                ctx.fillStyle = '#94A3B8';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(cr.name, 770, y + 14);

                ctx.fillStyle = cr.col;
                roundRect(ctx, 860, y, cr.val * 38, 18, 4, true, false);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 11px monospace';
                ctx.fillText(`${cr.val} kargo`, 870 + (cr.val * 38), y + 14);
            });
        }

        function renderShipmentsScene(t) {
            // Action bar
            ctx.fillStyle = '#2563EB';
            roundRect(ctx, 1060, 85, 175, 34, 8, true, false);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 12px Inter, sans-serif';
            ctx.fillText('+ Create Consignment', 1080, 107);

            // Filter Tabs
            const tabs = ['Semua Moda (21)', '⚓ Laut (13)', '✈️ Udara (4)', '🚛 Darat (4)'];
            tabs.forEach((tab, i) => {
                const x = 290 + (i * 140);
                ctx.fillStyle = i === 0 ? '#FFFFFF' : '#13284c';
                roundRect(ctx, x, 85, 130, 34, 8, true, false);
                ctx.fillStyle = i === 0 ? '#0B1F44' : '#94A3B8';
                ctx.font = 'bold 11px Inter, sans-serif';
                ctx.fillText(tab, x + 14, 107);
            });

            // Table Header
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 135, 945, 38, 8, true, false);
            ctx.fillStyle = '#94A3B8';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('B/L NUMBER', 310, 158);
            ctx.fillText('MODA & ARMADA', 460, 158);
            ctx.fillText('KORIDOR RUTE', 670, 158);
            ctx.fillText('STATUS KELAYAKAN', 860, 158);
            ctx.fillText('AKSI ADMIN', 1070, 158);

            // Table Rows
            const rows = [
                { num: 'CT-2026-0001', mode: '⚓ Kapal Samudera', route: 'IDTPP (JKT) → NLRTM (Rotterdam)', status: 'CUSTOMS HOLD', stCol: '#EF4444', act: 'Edit | Delete' },
                { num: 'CT-2026-0007', mode: '✈️ Pesawat Garuda', route: 'CGK (JKT) → FRA (Frankfurt)', status: 'IN_TRANSIT (FL360)', stCol: '#38BDF8', act: 'Edit | Delete' },
                { num: 'CT-2026-0020', mode: '🚛 Kereta KALOG', route: 'IDTPP (Tj Priok) → IDBDG (Bandung)', status: 'IN_TRANSIT', stCol: '#38BDF8', act: 'Edit | Delete' },
                { num: 'CT-2026-0003', mode: '⚓ Kapal Maersk', route: 'IDTPP (JKT) → DEHAM (Hamburg)', status: 'DELIVERED', stCol: '#10B981', act: 'ADMIN OVERRIDE' }
            ];

            rows.forEach((r, i) => {
                const y = 185 + (i * 55);
                ctx.fillStyle = i % 2 === 0 ? '#0D1B36' : '#0B172E';
                roundRect(ctx, 290, y, 945, 48, 6, true, false);

                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 12px monospace';
                ctx.fillText(r.num, 310, y + 28);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(r.mode, 460, y + 28);
                ctx.fillText(r.route, 670, y + 28);

                ctx.fillStyle = r.stCol;
                ctx.font = 'bold 10px monospace';
                roundRect(ctx, 855, y + 14, 140, 22, 4, false, true);
                ctx.fillText(r.status, 865, y + 29);

                if (r.act === 'ADMIN OVERRIDE') {
                    ctx.fillStyle = '#D97706';
                    roundRect(ctx, 1050, y + 12, 145, 24, 6, true, false);
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = 'bold 10px Inter, sans-serif';
                    ctx.fillText('⚡ Admin Override', 1065, y + 28);
                } else {
                    ctx.fillStyle = '#94A3B8';
                    ctx.font = '11px Inter, sans-serif';
                    ctx.fillText(r.act, 1070, y + 28);
                }
            });

            // Spotlight callout on Admin Override
            ctx.strokeStyle = '#F59E0B';
            ctx.lineWidth = 2;
            ctx.strokeRect(1045, 345, 155, 36);
            ctx.fillStyle = '#F59E0B';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('☝️ Wewenang Eksklusif Admin: Revisi Kargo Tiba', 750, 420);
        }

        function renderGlobalMapScene(t) {
            // Search Bar Mockup
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 80, 945, 42, 10, true, false);
            ctx.fillStyle = '#38BDF8';
            ctx.font = 'bold 14px Inter, sans-serif';
            ctx.fillText('🔍  Cari armada: CT-2026-0007 (Pesawat Garuda Cargo)', 310, 106);

            ctx.fillStyle = '#2563EB';
            roundRect(ctx, 1140, 86, 80, 30, 6, true, false);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('Ctrl + K', 1155, 105);

            // Satellite Map Canvas Simulator
            ctx.fillStyle = '#061a33';
            roundRect(ctx, 290, 135, 945, 430, 14, true, false);

            // Earth Landmass simulation
            ctx.fillStyle = '#1e382b';
            // Asia
            ctx.beginPath(); ctx.ellipse(820, 280, 220, 110, 0, 0, Math.PI*2); ctx.fill();
            // Europe
            ctx.beginPath(); ctx.ellipse(450, 230, 90, 60, 0, 0, Math.PI*2); ctx.fill();
            // Africa
            ctx.beginPath(); ctx.ellipse(520, 360, 90, 100, 0, 0, Math.PI*2); ctx.fill();

            // Flight Trajectory Line (Jakarta -> Arabian Sea -> Frankfurt)
            ctx.strokeStyle = '#10B981'; // Completed transit (Solid)
            ctx.lineWidth = 4;
            ctx.beginPath();
            ctx.moveTo(920, 380); // Jakarta
            ctx.lineTo(680, 290); // Arabian Sea
            ctx.stroke();

            ctx.strokeStyle = '#38BDF8'; // Pending transit (Dashed)
            ctx.lineWidth = 3;
            ctx.setLineDash([8, 8]);
            ctx.beginPath();
            ctx.moveTo(680, 290);
            ctx.lineTo(460, 220); // Frankfurt
            ctx.stroke();
            ctx.setLineDash([]); // Reset dash

            // Animated Vessel Pin (Garuda Airplane at Arabian Sea)
            const planeY = 290 + Math.sin(t * 3) * 4;
            ctx.fillStyle = '#2563EB';
            ctx.beginPath(); ctx.arc(680, planeY, 18, 0, Math.PI*2); ctx.fill();
            ctx.strokeStyle = '#FFFFFF'; ctx.lineWidth = 3; ctx.stroke();

            ctx.fillStyle = '#FFFFFF';
            ctx.font = '14px Inter, sans-serif';
            ctx.fillText('✈️', 672, planeY + 5);

            // Marker Pill
            ctx.fillStyle = '#0B1F44';
            roundRect(ctx, 620, planeY + 24, 120, 22, 6, true, true);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 10px Inter, sans-serif';
            ctx.fillText('Pesawat Garuda', 635, planeY + 38);

            // Interactive Auto-Locate Popup
            ctx.fillStyle = '#FFFFFF';
            roundRect(ctx, 720, 160, 260, 140, 12, true, false);
            ctx.fillStyle = '#0B1F44';
            ctx.font = 'bold 13px monospace';
            ctx.fillText('CT-2026-0007', 735, 185);

            ctx.fillStyle = '#2563EB';
            ctx.font = 'bold 10px monospace';
            ctx.fillText('IN_TRANSIT (FL360)', 865, 185);

            ctx.fillStyle = '#475569';
            ctx.font = '11px Inter, sans-serif';
            ctx.fillText('Carrier: Garuda Indonesia Cargo (GIAC)', 735, 208);
            ctx.fillText('Rute: CGK-CARGO → FRA-CARGO', 735, 226);

            ctx.fillStyle = '#0284C7';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('📍 Air Corridor Arabian Sea', 735, 250);

            ctx.fillStyle = '#2563EB';
            roundRect(ctx, 735, 264, 230, 26, 6, true, false);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('View Shipment Details →', 785, 281);
        }

        function renderReportsScene(t) {
            // Date Filter Card
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 85, 945, 60, 10, true, false);

            ctx.fillStyle = '#94A3B8';
            ctx.font = 'bold 10px Inter, sans-serif';
            ctx.fillText('DATE FROM: 2026-11-01', 315, 120);
            ctx.fillText('DATE TO: 2026-11-30', 520, 120);

            ctx.fillStyle = '#FFFFFF';
            roundRect(ctx, 740, 98, 110, 32, 6, true, false);
            ctx.fillStyle = '#0B1F44';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('🖨️ Print Report', 750, 118);

            ctx.fillStyle = '#2563EB';
            roundRect(ctx, 870, 98, 120, 32, 6, true, false);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('📥 Export CSV', 890, 118);

            // Carrier Benchmark Table
            ctx.fillStyle = '#0F213E';
            roundRect(ctx, 290, 160, 945, 380, 12, true, false);

            ctx.fillStyle = '#94A3B8';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('CARRIER NAME & CODE', 315, 190);
            ctx.fillText('CONSIGNMENTS', 520, 190);
            ctx.fillText('MET SLA', 680, 190);
            ctx.fillText('DELAYED', 810, 190);
            ctx.fillText('SLA COMPLIANCE RATE', 960, 190);

            const rpt = [
                { name: 'Samudera Shipping Line (SAMU)', vol: 7, met: 5, del: 2, rate: '71.4%', col: '#F59E0B' },
                { name: 'Maersk Line Indonesia (MAEU)', vol: 6, met: 6, del: 0, rate: '100.0%', col: '#10B981' },
                { name: 'Garuda Indonesia Cargo (GIAC)', vol: 4, met: 4, del: 0, rate: '100.0%', col: '#10B981' },
                { name: 'Kereta Api Logistik (KALOG)', vol: 4, met: 3, del: 1, rate: '75.0%', col: '#F59E0B' }
            ];

            rpt.forEach((r, i) => {
                const y = 210 + (i * 50);
                ctx.fillStyle = i % 2 === 0 ? '#13284c' : '#0B172E';
                roundRect(ctx, 305, y, 915, 42, 6, true, false);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 12px Inter, sans-serif';
                ctx.fillText(r.name, 320, y + 26);
                ctx.font = '12px monospace';
                ctx.fillText(String(r.vol), 540, y + 26);
                ctx.fillText(String(r.met), 700, y + 26);
                ctx.fillText(String(r.del), 830, y + 26);

                ctx.fillStyle = r.col;
                ctx.font = 'bold 13px monospace';
                ctx.fillText(r.rate, 980, y + 26);
            });
        }

        function renderNotificationsScene(t) {
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 85, 945, 480, 12, true, false);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 14px Inter, sans-serif';
            ctx.fillText('System Notifications & Alerts Center', 315, 115);

            const notifs = [
                { title: '🚨 Customs Exception Hold Dispatched', msg: 'Kargo CT-2026-0001 ditahan oleh pihak karantina Bea Cukai Tanjung Priok.', time: '10 menit lalu', unread: true },
                { title: '⚠️ SLA Delay Warning Threshold Exceeded', msg: 'Kargo CT-2026-0002 terdeteksi mengalami deviasi keterlambatan 14.5 jam.', time: '1 jam lalu', unread: true },
                { title: '✅ Delivery Confirmation', msg: 'Kargo CT-2026-0003 sukses dibongkar di Port of Hamburg (DEHAM).', time: '3 jam lalu', unread: false }
            ];

            notifs.forEach((n, i) => {
                const y = 140 + (i * 85);
                ctx.fillStyle = n.unread ? '#1e3863' : '#0e1d35';
                roundRect(ctx, 315, y, 895, 75, 8, true, false);

                if (n.unread) {
                    ctx.fillStyle = '#38BDF8';
                    ctx.beginPath(); ctx.arc(335, y + 25, 4, 0, Math.PI*2); ctx.fill();
                }

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 13px Inter, sans-serif';
                ctx.fillText(n.title, 350, y + 28);

                ctx.fillStyle = '#94A3B8';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(n.msg, 350, y + 48);

                ctx.fillStyle = '#64748B';
                ctx.font = '10px monospace';
                ctx.fillText(n.time, 350, y + 64);
            });
        }

        function renderCarriersScene(t) {
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 85, 945, 480, 12, true, false);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 14px Inter, sans-serif';
            ctx.fillText('Freight Carriers Master Data (Armada Rekanan)', 315, 115);

            ctx.fillStyle = '#2563EB';
            roundRect(ctx, 1080, 95, 135, 30, 6, true, false);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText('+ New Carrier', 1105, 115);

            const carriersList = [
                { name: 'Samudera Shipping Line', code: 'SAMU', email: 'ops@samudera.test', status: 'ACTIVE', count: 7 },
                { name: 'Garuda Indonesia Cargo', code: 'GIAC', email: 'cargo@garuda.test', status: 'ACTIVE', count: 4 },
                { name: 'Maersk Line Indonesia', code: 'MAEU', email: 'support@maersk.test', status: 'ACTIVE', count: 6 },
                { name: 'Kereta Api Logistik (KALOG)', code: 'KALOG', email: 'dispatcher@kalog.test', status: 'ACTIVE', count: 4 }
            ];

            carriersList.forEach((c, i) => {
                const y = 145 + (i * 60);
                ctx.fillStyle = i % 2 === 0 ? '#13284c' : '#0B172E';
                roundRect(ctx, 315, y, 895, 50, 6, true, false);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 12px Inter, sans-serif';
                ctx.fillText(c.name, 335, y + 30);

                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 11px monospace';
                ctx.fillText(`SCAC: ${c.code}`, 560, y + 30);

                ctx.fillStyle = '#94A3B8';
                ctx.font = '11px monospace';
                ctx.fillText(c.email, 700, y + 30);

                ctx.fillStyle = '#10B981';
                ctx.font = 'bold 10px monospace';
                ctx.fillText(c.status, 920, y + 30);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(`${c.count} kargo`, 1050, y + 30);
            });
        }

        function renderLocationsScene(t) {
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 85, 945, 480, 12, true, false);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 14px Inter, sans-serif';
            ctx.fillText('Logistics Hubs & Ports (Titik Pelabuhan & Bandara)', 315, 115);

            const locs = [
                { name: 'Tanjung Priok Container Port', code: 'IDTPP', type: 'PORT', coord: '-6.1018°, 106.8833°', country: 'Indonesia' },
                { name: 'Port of Rotterdam', code: 'NLRTM', type: 'PORT', coord: '51.9540°, 4.1300°', country: 'Netherlands' },
                { name: 'Soekarno-Hatta Cargo Terminal', code: 'CGK-CARGO', type: 'AIRPORT', coord: '-6.1256°, 106.6559°', country: 'Indonesia' },
                { name: 'Gedebage Railway Dry Port', code: 'IDBDG', type: 'RAIL_HUB', coord: '-6.9482°, 107.6892°', country: 'Indonesia' }
            ];

            locs.forEach((l, i) => {
                const y = 145 + (i * 60);
                ctx.fillStyle = i % 2 === 0 ? '#13284c' : '#0B172E';
                roundRect(ctx, 315, y, 895, 50, 6, true, false);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 12px Inter, sans-serif';
                ctx.fillText(l.name, 335, y + 30);

                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 11px monospace';
                ctx.fillText(l.code, 620, y + 30);

                ctx.fillStyle = '#F59E0B';
                ctx.font = 'bold 10px monospace';
                ctx.fillText(l.type, 740, y + 30);

                ctx.fillStyle = '#94A3B8';
                ctx.font = '11px monospace';
                ctx.fillText(l.coord, 860, y + 30);

                ctx.fillStyle = '#CBD5E1';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(l.country, 1070, y + 30);
            });
        }

        function renderWarehousesScene(t) {
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 85, 945, 480, 12, true, false);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 14px Inter, sans-serif';
            ctx.fillText('Warehouses (Gudang Logistik & Kawasan Berikat)', 315, 115);

            const wh = [
                { name: 'Cikarang Inland Dry Port Warehouse', code: 'IDCKG', cap: '25,000 TEU', temp: 'Dry / Ambient', status: 'OPERATIONAL' },
                { name: 'Marunda Cold Storage Logistics Center', code: 'IDMRD-CS', cap: '10,000 Ton', temp: '-20°C Reefer', status: 'OPERATIONAL' },
                { name: 'Duisburg Intermodal Logistics Hub', code: 'DEDUI', cap: '40,000 TEU', temp: 'Bonded Warehouse', status: 'OPERATIONAL' }
            ];

            wh.forEach((w, i) => {
                const y = 145 + (i * 65);
                ctx.fillStyle = i % 2 === 0 ? '#13284c' : '#0B172E';
                roundRect(ctx, 315, y, 895, 55, 6, true, false);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 12px Inter, sans-serif';
                ctx.fillText(w.name, 335, y + 32);

                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 11px monospace';
                ctx.fillText(w.code, 640, y + 32);

                ctx.fillStyle = '#94A3B8';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(w.cap, 760, y + 32);

                ctx.fillStyle = '#F59E0B';
                ctx.font = 'bold 10px monospace';
                ctx.fillText(w.temp, 900, y + 32);

                ctx.fillStyle = '#10B981';
                ctx.font = 'bold 10px monospace';
                ctx.fillText(w.status, 1060, y + 32);
            });
        }

        function renderUsersScene(t) {
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 85, 945, 480, 12, true, false);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 14px Inter, sans-serif';
            ctx.fillText('User & Access Management (Role-Based Access Control)', 315, 115);

            const users = [
                { name: 'SaniaTrace System Admin', email: 'admin@saniatrace.test', role: 'ADMIN', roleCol: '#38BDF8', access: 'Hak Penuh Sistem & Master' },
                { name: 'Global Logistics Dispatcher', email: 'operator@saniatrace.test', role: 'OPERATOR', roleCol: '#F59E0B', access: 'Input Checkpoint & Exception' },
                { name: 'Nusantara Global Trading', email: 'customer@saniatrace.test', role: 'CUSTOMER', roleCol: '#10B981', access: 'Isolasi Kargo Milik Sendiri' },
                { name: 'Apex Pacific Imports', email: 'customer2@saniatrace.test', role: 'CUSTOMER', roleCol: '#10B981', access: 'Isolasi Kargo Milik Sendiri' }
            ];

            users.forEach((u, i) => {
                const y = 145 + (i * 60);
                ctx.fillStyle = i % 2 === 0 ? '#13284c' : '#0B172E';
                roundRect(ctx, 315, y, 895, 50, 6, true, false);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 12px Inter, sans-serif';
                ctx.fillText(u.name, 335, y + 30);

                ctx.fillStyle = '#94A3B8';
                ctx.font = '11px monospace';
                ctx.fillText(u.email, 560, y + 30);

                ctx.fillStyle = u.roleCol;
                ctx.font = 'bold 10px monospace';
                roundRect(ctx, 770, y + 16, 95, 20, 4, false, true);
                ctx.fillText(u.role, 785, y + 30);

                ctx.fillStyle = '#CBD5E1';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(u.access, 890, y + 30);
            });
        }

        function renderAuditLogsScene(t) {
            ctx.fillStyle = '#102242';
            roundRect(ctx, 290, 85, 945, 480, 12, true, false);

            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 14px Inter, sans-serif';
            ctx.fillText('System Audit Logs (Immutable Security Audit Trail)', 315, 115);

            const logs = [
                { time: '2026-11-27 14:10:04', actor: 'admin@saniatrace.test', action: 'ADMIN_OVERRIDE', target: 'Shipment #1', detail: 'Revisi SLA Target: 24h → 12h', ip: '127.0.0.1' },
                { time: '2026-11-27 13:45:22', actor: 'operator@saniatrace.test', action: 'DISPATCH_EVENT', target: 'TrackingEvent #4', detail: 'Posisi FL360 Arabian Sea', ip: '192.168.1.10' },
                { time: '2026-11-27 11:20:15', actor: 'operator@saniatrace.test', action: 'EXCEPTION_HOLD', target: 'ShipmentException #1', detail: 'Status: OPEN (Customs Inspection)', ip: '192.168.1.10' }
            ];

            logs.forEach((lg, i) => {
                const y = 145 + (i * 65);
                ctx.fillStyle = i % 2 === 0 ? '#13284c' : '#0B172E';
                roundRect(ctx, 315, y, 895, 55, 6, true, false);

                ctx.fillStyle = '#64748B';
                ctx.font = '10px monospace';
                ctx.fillText(lg.time, 330, y + 32);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 11px Inter, sans-serif';
                ctx.fillText(lg.actor, 470, y + 32);

                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 10px monospace';
                ctx.fillText(lg.action, 650, y + 32);

                ctx.fillStyle = '#CBD5E1';
                ctx.font = '11px Inter, sans-serif';
                ctx.fillText(lg.detail, 780, y + 32);

                ctx.fillStyle = '#94A3B8';
                ctx.font = '10px monospace';
                ctx.fillText(`IP: ${lg.ip}`, 1110, y + 32);
            });
        }

        // --- Mouse Cursor & Click Effect ---

        function renderCursor() {
            // Draw Click Ripple if active
            if (clickRippleOpacity > 0) {
                ctx.strokeStyle = `rgba(56, 189, 248, ${clickRippleOpacity})`;
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.arc(cursorX, cursorY, clickRippleRadius, 0, Math.PI * 2);
                ctx.stroke();
            }

            // Draw Pointer Arrow
            ctx.save();
            ctx.translate(cursorX, cursorY);
            ctx.fillStyle = '#FFFFFF';
            ctx.strokeStyle = '#000000';
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.moveTo(0, 0);
            ctx.lineTo(0, 18);
            ctx.lineTo(4, 14);
            ctx.lineTo(9, 23);
            ctx.lineTo(12, 21);
            ctx.lineTo(7, 12);
            ctx.lineTo(13, 12);
            ctx.closePath();
            ctx.fill();
            ctx.stroke();
            ctx.restore();
        }

        // --- Canvas Helpers ---

        function roundRect(ctx, x, y, width, height, radius, fill, stroke) {
            if (typeof radius === 'undefined') radius = 5;
            ctx.beginPath();
            ctx.moveTo(x + radius, y);
            ctx.lineTo(x + width - radius, y);
            ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
            ctx.lineTo(x + width, y + height - radius);
            ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
            ctx.lineTo(x + radius, y + height);
            ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
            ctx.lineTo(x, y + radius);
            ctx.quadraticCurveTo(x, y, x + radius, y);
            ctx.closePath();
            if (fill) ctx.fill();
            if (stroke) ctx.stroke();
        }

        // Initial render frame
        jumpToScene(0);
        renderBaseFrame(scenes[0]);
        scenes[0].render(0);
        renderCursor();
    </script>
</body>
</html>
