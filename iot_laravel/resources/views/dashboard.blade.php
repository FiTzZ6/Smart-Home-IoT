<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard IoT - Monitoring Suhu & Gas</title>

    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #eef2f3, #d9e2ec);
            padding: 40px;
            color: #333;
        }

        h2 {
            margin-bottom: 30px;
        }

        .container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 25px;
            width: 280px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .card h3 {
            margin: 0 0 10px;
            font-size: 18px;
        }

        .value {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .unit {
            font-size: 18px;
            font-weight: normal;
        }

        .status {
            font-size: 14px;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-block;
        }

        .aman {
            background: #e0f7e9;
            color: #2e7d32;
        }

        .bahaya {
            background: #ffebee;
            color: #c62828;
            animation: pulse 1.2s infinite;
        }

        .bahaya-card {
            border: 2px solid #e53935;
            box-shadow: 0 0 20px rgba(229, 57, 53, 0.5);
        }

        .waktu {
            margin-top: 15px;
            font-size: 12px;
            color: #666;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(229,57,53,0.6); }
            70% { box-shadow: 0 0 0 15px rgba(229,57,53,0); }
            100% { box-shadow: 0 0 0 0 rgba(229,57,53,0); }
        }
    </style>
</head>

<body>

    <h2>📡 Dashboard Monitoring IoT</h2>

    <div class="container">

        <!-- SUHU -->
        <div class="card" id="card-suhu">
            <h3>🌡️ Suhu</h3>
            <div class="value">
                <span id="suhu">--</span>
                <span class="unit">°C</span>
            </div>
            <span class="status" id="status-suhu">-</span>
            <div class="waktu">Update: <span id="waktu">-</span></div>
        </div>

        <!-- GAS -->
        <div class="card" id="card-gas">
            <h3>🔥 Gas MQ-2</h3>
            <div class="value" id="gas">--</div>
            <span class="status" id="status-gas">-</span>
        </div>

        <!-- KELEMBAPAN -->
        <div class="card">
            <h3>💧 Kelembapan</h3>
            <div class="value">
                <span id="hum">--</span>
                <span class="unit">%</span>
            </div>
        </div>

    </div>

    <script>
        function formatWaktu(waktu) {
            const d = new Date(waktu);
            return d.toLocaleString();
        }

        function loadData() {
            fetch("{{ url('/api/iot/latest') }}")
                .then(res => res.json())
                .then(data => {
                    if (!data) return;

                    // nilai
                    document.getElementById('suhu').innerText = data.suhu;
                    document.getElementById('gas').innerText = data.gas_analog;
                    document.getElementById('hum').innerText = data.kelembapan;
                    document.getElementById('waktu').innerText = formatWaktu(data.created_at);

                    // SUHU
                    const cardSuhu = document.getElementById('card-suhu');
                    const statusSuhu = document.getElementById('status-suhu');

                    if (data.status_suhu === 'BAHAYA') {
                        statusSuhu.innerText = 'BAHAYA';
                        statusSuhu.className = 'status bahaya';
                        cardSuhu.classList.add('bahaya-card');
                    } else {
                        statusSuhu.innerText = 'AMAN';
                        statusSuhu.className = 'status aman';
                        cardSuhu.classList.remove('bahaya-card');
                    }

                    // GAS
                    const cardGas = document.getElementById('card-gas');
                    const statusGas = document.getElementById('status-gas');

                    if (data.status_gas === 'BAHAYA') {
                        statusGas.innerText = 'BAHAYA';
                        statusGas.className = 'status bahaya';
                        cardGas.classList.add('bahaya-card');
                    } else {
                        statusGas.innerText = 'AMAN';
                        statusGas.className = 'status aman';
                        cardGas.classList.remove('bahaya-card');
                    }
                })
                .catch(err => console.error(err));
        }

        loadData();
        setInterval(loadData, 1000);
    </script>

</body>

</html>
