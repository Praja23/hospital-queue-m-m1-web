from flask import Flask, jsonify, request
import mysql.connector
from datetime import datetime

app = Flask(__name__)
app.secret_key = 'GrokXAI_2025!P@ssw0rd'  # Kembali pake secret_key

def get_db_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",  # Ganti kalo pake password
        database="antrian"
    )

@app.route('/api/analisis', methods=['GET'])
def analisis_data():
    conn = get_db_connection()
    cursor = conn.cursor()
    
    tanggal = request.args.get('tanggal', default=None)
    if tanggal:
        cursor.execute("SELECT no_antrian, status, waktu_masuk, waktu_selesai FROM antrian WHERE tgl_masuk = %s", (tanggal,))
    else:
        cursor.execute("SELECT no_antrian, status, waktu_masuk, waktu_selesai FROM antrian")
    data = cursor.fetchall()
    cursor.close()
    conn.close()

    if not data:
        return jsonify({"error": "Tidak ada data"}), 404

    total_pasien = len(data)
    status_count = {}
    for row in data:
        status_count[row[1]] = status_count.get(row[1], 0) + 1

    # Hitung waktu antrian dari waktu_masuk ke waktu_selesai
    avg_waktu_antrian = 0
    done_count = status_count.get('Done', 0)
    if done_count > 0:
        for row in data:
            if row[1] == 'Done' and row[2] and row[3]:  # Cek waktu_masuk dan waktu_selesai
                waktu_mulai = row[2].strftime('%Y-%m-%d %H:%M:%S')
                waktu_selesai = row[3].strftime('%Y-%m-%d %H:%M:%S')
                selisih = (datetime.strptime(waktu_selesai, '%Y-%m-%d %H:%M:%S') - datetime.strptime(waktu_mulai, '%Y-%m-%d %H:%M:%S')).total_seconds() / 60
                avg_waktu_antrian += selisih / done_count
                print(f"Debug: Pasien {row[0]} - Waktu Mulai: {waktu_mulai}, Waktu Selesai: {waktu_selesai}, Selisih: {selisih} menit")

    # Hitung langsung waktu tunggu dari data
    waktu_tunggu_antrian_rata_rata = avg_waktu_antrian if done_count > 0 else 0

    lambda_rate = total_pasien / (24 * 60)  # Kedatangan per menit
    mu_rate = 1 / (avg_waktu_antrian / 60) if avg_waktu_antrian > 0 else 1  # Pelayanan per menit
    rho = lambda_rate / mu_rate if mu_rate > 0 else 0
    p0 = 1 - rho if rho < 1 else 0
    lq = (rho ** 2) / (1 - rho) if rho < 1 else float('inf')
    l = rho + lq
    wq = lq / lambda_rate if lambda_rate > 0 else 0
    w = wq + (1 / mu_rate) if mu_rate > 0 else 0

    return jsonify({
        "tanggal": tanggal if tanggal else "Seluruh Data",
        "total_pasien": total_pasien,
        "distribusi_status": status_count,
        "probabilitas_kosong": float(p0),
        "utilisasi_server": float(rho),
        "panjang_antrian_rata_rata": float(lq),
        "panjang_sistem_rata_rata": float(l),
        "waktu_tunggu_antrian_rata_rata": float(waktu_tunggu_antrian_rata_rata),  # Pake selisih beneran
        "waktu_tunggu_total_rata_rata": float(w * 60)  # Tetep pake model M/M/1
    })

if __name__ == '__main__':
    app.run(debug=True, host='0.0.0.0', port=5000)