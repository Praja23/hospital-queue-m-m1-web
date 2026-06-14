from flask import Flask, jsonify, request
import mysql.connector
from datetime import datetime

app = Flask(__name__)
app.secret_key = 'GrokXAI_2025!P@ssw0rd'

def get_db_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="antrian"
    )

@app.route('/api/analisis', methods=['GET'])
def analisis_data():
    conn = get_db_connection()
    cursor = conn.cursor()
    tanggal = request.args.get('tanggal')
    
    # Query untuk mengambil data antrian dengan status 'Done'
    query = """
        SELECT no_antrian, waktu_masuk, waktu_selesai 
        FROM antrian 
        WHERE waktu_selesai IS NOT NULL AND status = 'Done'
    """
    params = []
    if tanggal:
        query += " AND DATE(waktu_masuk) = %s"
        params.append(tanggal)
    
    cursor.execute(query, params)
    rows = cursor.fetchall()
    cursor.close()
    conn.close()
    
    # Jika tidak ada data, return default
    if not rows:
        return jsonify({
            "tanggal": tanggal or "Seluruh Data",
            "total_pasien": 0,
            "distribusi_status": {},
            "probabilitas_kosong": 100.0,
            "utilisasi_server": 0.0,
            "panjang_antrian_rata_rata": 0.0,
            "panjang_sistem_rata_rata": 0.0,
            "waktu_tunggu_antrian_rata_rata": 0.0,
            "waktu_tunggu_total_rata_rata": 0.0,
            "warning": "Tidak ada data Done untuk tanggal ini."
        })
    
    # Sort data berdasarkan waktu masuk (dari yang paling awal)
    data = sorted(rows, key=lambda x: x[1])
    total_pasien = len(data)
    
    # HITUNG PERIODE OBSERVASI 
    # Ambil waktu pertama dan terakhir dari data yang sudah di-sort
    # Hitung periode observasi
    pertama = data[0][1]
    terakhir = data[-1][2]

    # Hitung selisih waktu dalam menit: (terakhir - pertama) dalam menit
    periode_menit = (terakhir - pertama).total_seconds() / 60

     # Konversi ke jam dan pastikan minimal 0.001 jam untuk hindari pembagian nol
    periode_jam = max(periode_menit / 60, 0.001)
    
    # PERHITUNGAN λ (Tingkat Kedatangan)
    lambda_rate = total_pasien / periode_jam
    
    # Hitung waktu pelayanan untuk setiap pasien
    tunggu_list = []
    pelayanan_list = []
    server_ready = pertama
    
    # Loop setiap pasien untuk hitung waktu tunggu dan pelayanan
    for row in data:
        masuk = row[1] # Waktu masuk pasien
        selesai = row[2]# Waktu selesai pasien
        
        
        # Mulai pelayanan = max(waktu masuk, server siap)
        mulai = max(masuk, server_ready)
        
         # Hitung waktu tunggu = waktu mulai pelayanan - waktu masuk
        tunggu = (mulai - masuk).total_seconds() / 60# konversi ke menit
        
         # Hitung durasi pelayanan = waktu selesai - waktu mulai pelayanan
        durasi = (selesai - mulai).total_seconds() / 60
        
        tunggu_list.append(tunggu)
        pelayanan_list.append(durasi)
        
        # Update waktu server siap
        server_ready = selesai
    
    # Rata-rata waktu tunggu empiris
    avg_wq_empiris = sum(tunggu_list) / total_pasien
    
    # Rata-rata waktu pelayanan
    avg_pelayanan = sum(pelayanan_list) / total_pasien
    
    # HITUNG μ (TINGKAT PELAYANAN)
    mu_rate = 60 / avg_pelayanan if avg_pelayanan > 0 else 0
    
    # ITUNG ρ (UTILISASI SERVER)
    # Gunakan min() untuk batasi maksimal 0.999 agar sistem tetap stabil
    rho = min(lambda_rate / mu_rate, 0.999) if mu_rate > 0 else 0
    
    # ===== PERHITUNGAN MM1 TEORITIS =====
    
    # PERHITUNGAN P₀ (Probabilitas Sistem Kosong)
    p0 = 1 - rho
    
    # PERHITUNGAN Lq (Panjang Antrian Rata-rata)
    lq = (rho ** 2) / (1 - rho) if rho < 1 else 999
    
    # PERHITUNGAN Ls (Panjang Sistem Rata-rata)
    ls = rho / (1 - rho) if rho < 1 else 999
    
    # Wq (Waktu tunggu dalam antrian - TEORITIS) dalam MENIT
    wq_teori_jam = lq / lambda_rate if lambda_rate > 0 else 0
    wq_teori = wq_teori_jam * 60  # ✅ KONVERSI KE MENIT
    
    # Ws (Waktu tunggu total - TEORITIS) dalam MENIT
    ws_teori_jam = ls / lambda_rate if lambda_rate > 0 else 0
    ws_teori = ws_teori_jam * 60  # ✅ KONVERSI KE MENIT
    
    # ===== TAMBAHAN PARAMETER YANG DIKEMBALIKAN =====
    return jsonify({
        "tanggal": tanggal or "Seluruh Data",
        "total_pasien": total_pasien,
        "distribusi_status": {"Done": total_pasien},
        
        # 6 PARAMETER UTAMA M/M/1
        "probabilitas_kosong": round(p0 * 100, 2),
        "utilisasi_server": round(rho, 3),
        "panjang_antrian_rata_rata": round(lq, 3),
        "panjang_sistem_rata_rata": round(ls, 3),
        "waktu_tunggu_antrian_rata_rata": round(wq_teori, 3),
        "waktu_tunggu_total_rata_rata": round(ws_teori, 3),
        
        # PARAMETER TAMBAHAN UNTUK ANALISIS
        "lambda_per_jam": round(lambda_rate, 3),           # Tingkat kedatangan
        "mu_per_jam": round(mu_rate, 3),                   # Tingkat pelayanan
        "waktu_pelayanan_rata_rata": round(avg_pelayanan, 3), # Waktu layanan rata2
        "periode_observasi_jam": round(periode_jam, 3),    # Durasi observasi
        "waktu_tunggu_empiris": round(avg_wq_empiris, 3),  # Waktu tunggu aktual
        "waktu_total_empiris": round(avg_wq_empiris + avg_pelayanan, 3), # Total waktu aktual
        
        "catatan": "Analisis M/M/1 menggunakan rumus teoritis. Data empiris menunjukkan nilai aktual dari historis."
    })

if __name__ == '__main__':
    app.run(debug=True, host='0.0.0.0', port=5000)