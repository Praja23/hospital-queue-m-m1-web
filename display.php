<?php 
include "config/koneksi.php";
?>   

<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <title>Display Antrian</title>
  <link rel="shortcut icon" type="image/x-icon" href="assets/app-assets/images/ico/favicon.ico">
  <link rel="stylesheet" type="text/css" href="assets/app-assets/css/bootstrap.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      overflow: hidden;
      height: 100vh;
      width: 100vw;
    }
    .display-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      grid-template-rows: auto 1fr 1fr;
      height: 100vh;
      width: 100vw;
      gap: 0;
    }
    /* Header */
    .header {
      grid-column: 1 / -1;
      background: rgba(255, 255, 255, 0.98);
      padding: 25px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      border-bottom: 4px solid #667eea;
    }
    .header-left h1 {
      font-size: 36px;
      color: #2c3e50;
      font-weight: 700;
      margin: 0;
    }
    .header-left p {
      font-size: 16px;
      color: #7f8c8d;
      margin: 5px 0 0 0;
    }
    .header-right {
      text-align: right;
    }
    .current-time {
      font-size: 32px;
      font-weight: 700;
      color: #667eea;
      font-family: 'Courier New', monospace;
    }
    .current-date {
      font-size: 14px;
      color: #7f8c8d;
      margin-top: 5px;
    }
    /* Left Section - Antrian */
    .antrian-section {
      grid-column: 1;
      grid-row: 2 / 4;
      display: flex;
      flex-direction: column;
      gap: 30px;
      padding: 30px;
      background: rgba(255, 255, 255, 0.05);
    }
    .antrian-box {
      background: white;
      border-radius: 25px;
      padding: 40px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      position: relative;
      overflow: hidden;
      flex: 1;
    }
    .antrian-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 8px;
    }
    .antrian-box.current::before {
      background: linear-gradient(90deg, #667eea, #764ba2);
    }
    .antrian-box.next::before {
      background: linear-gradient(90deg, #11998e, #38ef7d);
    }
    .antrian-label {
      font-size: 24px;
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 2px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .status-dot {
      width: 16px;
      height: 16px;
      border-radius: 50%;
      animation: pulse-dot 2s infinite;
    }
    .status-dot.blue {
      background: #667eea;
      box-shadow: 0 0 20px #667eea;
    }
    .status-dot.green {
      background: #38ef7d;
      box-shadow: 0 0 20px #38ef7d;
    }
    @keyframes pulse-dot {
      0%, 100% { 
        transform: scale(1); 
        opacity: 1; 
      }
      50% { 
        transform: scale(1.3); 
        opacity: 0.7; 
      }
    }
    .antrian-number {
      font-size: 160px;
      font-weight: 900;
      color: #2c3e50;
      font-family: 'Courier New', monospace;
      letter-spacing: 10px;
      line-height: 1;
      text-shadow: 5px 5px 10px rgba(0,0,0,0.1);
      transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    .antrian-number.update {
      animation: bounce-number 0.6s ease;
    }
    @keyframes bounce-number {
      0% { transform: scale(1); }
      50% { transform: scale(1.2) rotate(5deg); color: #667eea; }
      100% { transform: scale(1); }
    }
    /* Right Section - Video */
    .video-section {
      grid-column: 2;
      grid-row: 2 / 4;
      padding: 30px 30px 30px 0;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    .video-container {
      background: white;
      border-radius: 25px;
      overflow: hidden;
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
      height: 100%;
      position: relative;
    }
    .video-container video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .video-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
      padding: 20px 30px;
      color: white;
    }
    .video-overlay h3 {
      font-size: 20px;
      margin: 0 0 5px 0;
      font-weight: 600;
    }
    .video-overlay p {
      font-size: 14px;
      margin: 0;
      opacity: 0.9;
    }
    /* Playlist indicator */
    .playlist-indicator {
      display: flex;
      gap: 8px;
      margin-top: 10px;
    }
    .playlist-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: rgba(255,255,255,0.4);
      transition: all 0.3s;
    }
    .playlist-dot.active {
      background: white;
      width: 30px;
      border-radius: 5px;
    }
    /* Responsive */
    @media (max-width: 1024px) {
      .display-container {
        grid-template-columns: 1fr;
        grid-template-rows: auto 1fr 1fr 1fr;
      }
      .video-section {
        grid-column: 1;
        grid-row: 4;
        padding: 0 30px 30px 30px;
      }
      .antrian-number {
        font-size: 120px;
      }
    }
  </style>
</head>
<body>

  <div class="display-container">
    <!-- Header -->
    <div class="header">
      <div class="header-left">
        <h1>🦷 Semester 5 TI-B</h1>
        <p>Sistem Informasi Antrian Pasien</p>
      </div>
      <div class="header-right">
        <div class="current-time" id="currentTime">00:00:00</div>
        <div class="current-date" id="currentDate">Loading...</div>
      </div>
    </div>
    <!-- Left Section - Antrian -->
    <div class="antrian-section">
      <!-- Antrian Saat Ini -->
      <div class="antrian-box current">
        <div class="antrian-label">
          <span class="status-dot blue"></span>
          Antrian Saat Ini
        </div>
        <div class="antrian-number" id="sekarang">000</div>
      </div>
      <!-- Antrian Selanjutnya -->
      <div class="antrian-box next">
        <div class="antrian-label">
          <span class="status-dot green"></span>
          Selanjutnya
        </div>
        <div class="antrian-number" id="selanjutnya">001</div>
      </div>
    </div>
    <!-- Right Section - Video -->
    <div class="video-section">
      <div class="video-container">
        <video id="videoPlayer" autoplay playsinline>
          <source src="assets/video/health1.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
        <div class="video-overlay">
          <h3 id="videoTitle">Tips Kesehatan Gigi</h3>
          <p id="videoDesc">Sikat gigi 2x sehari untuk kesehatan optimal</p>
          <div class="playlist-indicator" id="playlistIndicator">
            <div class="playlist-dot active"></div>
            <div class="playlist-dot"></div>
            <div class="playlist-dot"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Scripts -->
  <script src="assets/app-assets/js/core/libraries/jquery.min.js"></script>
  <script src="assets/sweetalert.js"></script>
  <script>
    // ============================================
    // SETTING VOLUME - SATU TEMPAT SAJA
    // ============================================
    const VIDEO_VOLUME = 0.5;  // ← VOLUME VIDEO (0.7%) - UBAH DISINI SAJA!
    const BELL_VOLUME = 1;    // ← VOLUME BEL
    const TTS_VOLUME = 1;       // ← VOLUME PANGGILAN
    const REPEAT_COUNT = 3;     // ← JUMLAH PENGULANGAN PANGGILAN

    let previousAntrianSekarang = '000';
    let previousAntrianSelanjutnya = '001';
    let currentVideoIndex = 0;
    let isFirstLoad = true;
    let femaleVoice = null;
    let audioContext = null;
    let isAnnouncing = false;

    // Playlist video
    const videoPlaylist = [
      {
        src: 'assets/video/health1.mp4',
        title: 'Tips Kesehatan Gigi',
        desc: 'Sikat gigi 2x sehari untuk kesehatan optimal'
      },
      {
        src: 'assets/video/health2.mp4',
        title: 'Cara Menyikat Gigi yang Benar',
        desc: 'Teknik menyikat gigi yang direkomendasikan dokter'
      },
      {
        src: 'assets/video/health3.mp4',
        title: 'Pentingnya Pemeriksaan Rutin',
        desc: 'Cek kesehatan gigi setiap 6 bulan sekali'
      }
    ];

    // Jalankan saat halaman load
    window.onload = function(){
      updateClock();
      setInterval(updateClock, 1000);
      cekantri();
      startAutoRefresh();
      initVideoPlayer();
      initTextToSpeech();
      initAudioContext();
      // Enable video sound on user interaction
      document.addEventListener('click', enableVideoSound, { once: true });
    }

    // Enable video sound (fix autoplay policy)
    function enableVideoSound() {
      const videoPlayer = document.getElementById('videoPlayer');
      videoPlayer.muted = false;
      videoPlayer.volume = VIDEO_VOLUME; // Pastikan volume di-set di awal interaksi
      videoPlayer.play().catch(e => console.log('Video play error:', e));
      console.log('🔊 Video sound enabled at', (VIDEO_VOLUME * 100).toFixed(1) + '%');
    }

    // Initialize Audio Context for beep sound
    function initAudioContext() {
      audioContext = new (window.AudioContext || window.webkitAudioContext)();
      console.log('✅ Audio Context initialized');
    }
    
    // Generate hospital bell sound (ding dong)
    function playBellSound() {
      if (!audioContext) return;
      // Ding (nada tinggi)
      const oscillator1 = audioContext.createOscillator();
      const gainNode1 = audioContext.createGain();
      oscillator1.connect(gainNode1);
      gainNode1.connect(audioContext.destination);
      oscillator1.frequency.value = 800;
      oscillator1.type = 'sine';
      gainNode1.gain.setValueAtTime(BELL_VOLUME, audioContext.currentTime);
      gainNode1.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
      oscillator1.start(audioContext.currentTime);
      oscillator1.stop(audioContext.currentTime + 0.3);
      // Dong (nada rendah)
      setTimeout(() => {
        const oscillator2 = audioContext.createOscillator();
        const gainNode2 = audioContext.createGain();
        oscillator2.connect(gainNode2);
        gainNode2.connect(audioContext.destination);
        oscillator2.frequency.value = 600;
        oscillator2.type = 'sine';
        gainNode2.gain.setValueAtTime(BELL_VOLUME, audioContext.currentTime);
        gainNode2.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.4);
        oscillator2.start(audioContext.currentTime);
        oscillator2.stop(audioContext.currentTime + 0.4);
      }, 150);
    }

    // Initialize Text-to-Speech dengan suara perempuan
    function initTextToSpeech() {
      if ('speechSynthesis' in window) {
        function loadVoices() {
          const voices = window.speechSynthesis.getVoices();
          femaleVoice = voices.find(voice => 
            voice.lang.includes('id') && voice.name.toLowerCase().includes('female')
          ) || voices.find(voice => 
            voice.lang.includes('id')
          ) || voices.find(voice => 
            voice.name.toLowerCase().includes('female')
          );
          if (femaleVoice) {
            console.log('✅ Female voice found:', femaleVoice.name);
          } else {
            console.log('⚠️ Female voice not found, using default');
          }
        }
        loadVoices();
        if (speechSynthesis.onvoiceschanged !== undefined) {
          speechSynthesis.onvoiceschanged = loadVoices;
        }
      }
    }

    // Speak function (single call)
    function speakOnce(nomorAntrian, callback) {
      const text = `Nomor antrian ${nomorAntrian.split('').join(' ')} silakan menuju ruangan`;
      const utterance = new SpeechSynthesisUtterance(text);
      if (femaleVoice) {
        utterance.voice = femaleVoice;
      }
      utterance.lang = 'id-ID';
      utterance.rate = 0.75;
      utterance.pitch = 1.1;
      utterance.volume = TTS_VOLUME;
      utterance.onend = function() {
        console.log('✅ Speech completed');
        if (callback) callback();
      };
      utterance.onerror = function(event) {
        console.error('Speech error:', event);
        if (callback) callback();
      };
      window.speechSynthesis.speak(utterance);
    }

    //Function untuk pemanggilan suara 3x REPEAT
    function speakAntrian(nomorAntrian) {
      if (isAnnouncing) {
        console.log('⚠️ Already announcing, skipping...');
        return;
      }
      isAnnouncing = true;
      window.speechSynthesis.cancel();
      const videoPlayer = document.getElementById('videoPlayer');
      
      // MUTE VIDEO
      videoPlayer.muted = true;
      console.log('🔇 Video MUTED for announcement');

      // Play bell
      playBellSound();

      let currentRepeat = 0;
      function announceNext() {
        if (currentRepeat < REPEAT_COUNT) {
          currentRepeat++;
          console.log(`📢 Announcement ${currentRepeat} of ${REPEAT_COUNT}`);
          setTimeout(() => {
            speakOnce(nomorAntrian, function() {
              // Delay antar pengulangan (1.5 detik)
              setTimeout(announceNext, 1500);
            });
          }, currentRepeat === 1 ? 800 : 0);
        } else {
          // Selesai semua pengulangan
          setTimeout(() => {
            videoPlayer.muted = false;
            // =========================================================================
            // PERBAIKAN KUNCI 1: Setel ulang volume secara eksplisit setelah unmute.
            // =========================================================================
            videoPlayer.volume = VIDEO_VOLUME; 
            console.log('🔊 Video UNMUTED - Volume di-reset ke', (VIDEO_VOLUME * 100).toFixed(1) + '%');
            isAnnouncing = false;
          }, 500);
        }
      }
      announceNext();
    }

    // Update jam dan tanggal real-time
    function updateClock() {
      const now = new Date();
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const seconds = String(now.getSeconds()).padStart(2, '0');
      $('#currentTime').text(`${hours}:${minutes}:${seconds}`);
      const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
      const dateStr = now.toLocaleDateString('id-ID', options);
      $('#currentDate').text(dateStr);
    }

    // Auto refresh setiap 3 detik
    function startAutoRefresh() {
      setInterval(function() {
        cekantri();
      }, 3000);
    }

   //Function utama untuk mengecek antrian
    function cekantri(){
      $.ajax({
        type: "GET",
        url: "cekantri.php",//TERHUBUNG KE FILE cekantri.php
        success: function (data) {
          var antrianSekarang = data;
          var antrianSelanjutnya = parseInt(data) + 1;
          var formattedSekarang = formatNomorAntrian(antrianSekarang);
          var formattedSelanjutnya = formatNomorAntrian(antrianSelanjutnya.toString());
          
           //DETEKSI PERUBAHAN NOMOR
          if (formattedSekarang !== previousAntrianSekarang) {
            updateNumberWithAnimation('#sekarang', formattedSekarang);
            if (!isFirstLoad && formattedSekarang !== '000') {
              setTimeout(() => {
                speakAntrian(formattedSekarang);//MEMANGGIL FUNCTION SUARA
              }, 500);
            }
            previousAntrianSekarang = formattedSekarang;
          }
          if (formattedSelanjutnya !== previousAntrianSelanjutnya) {
            updateNumberWithAnimation('#selanjutnya', formattedSelanjutnya);
            previousAntrianSelanjutnya = formattedSelanjutnya;
          }
          isFirstLoad = false;
        }
      }); 
    }

    // Format nomor antrian menjadi 3 digit
    function formatNomorAntrian(nomor) {
      if (nomor == 0 || nomor == '0') {
        return '000';
      }
      if (nomor.length == 1) {
        return '00' + nomor;
      } else if (nomor.length == 2) {
        return '0' + nomor;
      } else {
        return nomor;
      }
    }

    // Update nomor dengan animasi
    function updateNumberWithAnimation(selector, newValue) {
      $(selector).addClass('update');
      setTimeout(function() {
        $(selector).html(newValue);
      }, 300);
      setTimeout(function() {
        $(selector).removeClass('update');
      }, 600);
    }

    // Initialize video player dengan playlist
    function initVideoPlayer() {
      const videoPlayer = document.getElementById('videoPlayer');
      videoPlayer.volume = VIDEO_VOLUME; // Set volume awal
      videoPlayer.muted = true; // Mulai dengan muted agar autoplay lebih handal
      console.log('🎬 Video player initialized with volume:', (VIDEO_VOLUME * 100).toFixed(1) + '%');
      
      loadVideo(0);

      videoPlayer.addEventListener('ended', function() {
        console.log('🎬 Video ended, switching to next...');
        nextVideo();
      });
      videoPlayer.addEventListener('error', function(e) {
        console.error('❌ Video error:', e);
        setTimeout(() => {
          nextVideo();
        }, 2000);
      });
      videoPlayer.addEventListener('canplay', function() {
        console.log('✅ Video ready:', videoPlaylist[currentVideoIndex].title);
      });
    }

    // Load video berdasarkan index
    function loadVideo(index) {
      if (index >= videoPlaylist.length) {
        index = 0;
      }
      const video = videoPlaylist[index];
      const videoPlayer = document.getElementById('videoPlayer');
      
      console.log('🎥 Loading video', index + 1, ':', video.title);
      videoPlayer.src = video.src;
      videoPlayer.load();

      const playPromise = videoPlayer.play();
      if (playPromise !== undefined) {
        playPromise
          .then(() => {
            console.log('▶️ Playing:', video.title);
          })
          .catch(error => {
            console.log('⚠️ Autoplay dicegah, akan dimulai setelah interaksi user.');
            // Kode di bawah ini untuk skenario darurat jika autoplay gagal meski sudah di-unmute
            videoPlayer.muted = true;
            videoPlayer.play().then(() => {
              setTimeout(() => {
                videoPlayer.muted = false;
                // =========================================================================
                // PERBAIKAN KUNCI 2: Setel ulang volume secara eksplisit di sini juga.
                // =========================================================================
                videoPlayer.volume = VIDEO_VOLUME; 
                console.log('✅ Video fallback unmuted, volume di-reset ke', (VIDEO_VOLUME * 100).toFixed(1) + '%');
              }, 100);
            });
          });
      }
      
      $('#videoTitle').text(video.title);
      $('#videoDesc').text(video.desc);
      updatePlaylistIndicator(index);
      currentVideoIndex = index;
    }

    // Update playlist indicator dots
    function updatePlaylistIndicator(index) {
      const indicators = $('#playlistIndicator');
      indicators.empty();
      for (let i = 0; i < videoPlaylist.length; i++) {
        const dotClass = i === index ? 'playlist-dot active' : 'playlist-dot';
        indicators.append(`<div class="${dotClass}"></div>`);
      }
    }

    // Next video
    function nextVideo() {
      currentVideoIndex++;
      if (currentVideoIndex >= videoPlaylist.length) {
        currentVideoIndex = 0;
      }
      loadVideo(currentVideoIndex);
    }
  </script>

</body>
</html>