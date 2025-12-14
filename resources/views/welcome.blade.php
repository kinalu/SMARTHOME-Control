<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Home Dashboard</title>

    <!-- Fonts & Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
            background: #0f2027;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364) !important;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            color: #fff;
            overflow-x: hidden;
        }


        .section-title {
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* ===== SENSOR ===== */
        .sensor-card {
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .sensor-value {
            font-size: 3rem;
            font-weight: 700;
        }

        /* ===== FORM ===== */
        .form-card {
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }

        .form-select,
        .form-control {
            background: rgba(0, 0, 0, 0.4) !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff !important;
            border-radius: 12px;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.6);
        }

        .btn-primary {
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            border: none;
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
        }

        /* ===== LED ===== */
        .smart-card {
            background: #1f1f1f;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            transition: 0.3s;
        }

        .smart-card:hover {
            transform: translateY(-5px);
        }

        .lamp-icon {
            font-size: 50px;
            color: #555;
            transition: 0.5s;
        }

        .lamp-on {
            color: #ffd54f;
            text-shadow: 0 0 20px #ffd54f;
        }

        .btn-toggle {
            width: 70px;
            border-radius: 25px;
            font-weight: 600;
            background: #2c2c2c;
            color: #fff;
            border: none;
        }

        .btn-toggle.on:hover {
            background: #28a745;
            box-shadow: 0 0 15px #00ff00;
        }

        .btn-toggle.off:hover {
            background: #ff4d98;
            box-shadow: 0 0 15px #ff69b4;
        }

        .footer-btn {
            padding: 14px 30px;
            border-radius: 25px;
            font-weight: 600;
            background: #2c2c2c;
            color: #fff;
            border: none;
            margin: 5px;
        }

        .footer-btn.on:hover {
            box-shadow: 0 0 20px #00bfff;
        }

        .footer-btn.off:hover {
            box-shadow: 0 0 20px #ff4d4d;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <!-- ===== TITLE ===== -->
        <h1 class="text-center mb-5 section-title">
            SMART HOME DASHBOARD
        </h1>

        <!-- ===== SENSOR ===== -->
        <div class="row justify-content-center g-4 mb-5">
            <div class="col-md-4">
                <div class="sensor-card">
                    <div>Temperature</div>
                    <div class="sensor-value">
                        <span id="temperature">--</span>°C
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="sensor-card">
                    <div>Humidity</div>
                    <div class="sensor-value">
                        <span id="humidity">--</span>%
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== FORM ===== -->
        <h3 class="text-center mb-4 section-title">
            Sensor Threshold
        </h3>

        <div class="row justify-content-center mb-5">
            <div class="col-md-6">
                <div class="form-card">
                    <form action="/update-nilai-maksimal" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label">Jenis Nilai Maksimum</label>
                            <select name="jenis_nilai" class="form-select" required>
                                <option value="">Pilih Nilai</option>
                                <option value="max_temperature">🔥 Maksimum Temperature</option>
                                <option value="max_humidity">💧 Maksimum Humidity</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Nilai Batas</label>
                            <input type="number" step="0.1" name="nilai" class="form-control" required>
                        </div>

                        <button class="btn btn-primary w-100">
                            Simpan Threshold
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ===== LED ===== -->
        <h3 class="text-center mb-4 section-title">
            Lighting Control
        </h3>

        <div class="row">
            @for ($i = 1; $i <= 6; $i++)
                <div class="col-md-4 mb-4">
                    <div class="smart-card text-center">
                        <div class="lamp-icon mb-2" id="lamp-{{ $i }}">💡</div>
                        <h5>LED {{ $i }}</h5>
                        <button class="btn btn-toggle on" onclick="toggleLED({{ $i }}, true)">ON</button>
                        <button class="btn btn-toggle off" onclick="toggleLED({{ $i }}, false)">OFF</button>
                    </div>
                </div>
            @endfor
        </div>

        <div class="text-center mt-4">
            <button class="footer-btn on" onclick="toggleAll(true)">ALL ON</button>
            <button class="footer-btn off" onclick="toggleAll(false)">ALL OFF</button>
        </div>

    </div>

    <!-- JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>
        function getData() {
            $.get("/get-data", function(res) {
                $("#temperature").text(res.temperature);
                $("#humidity").text(res.humidity);
            });
        }
        setInterval(getData, 2000);

        function toggleLED(id, state) {
            const lamp = document.getElementById(`lamp-${id}`);
            state ? lamp.classList.add('lamp-on') : lamp.classList.remove('lamp-on');
            fetch(`/led/${id}/${state ? 'on' : 'off'}`);
        }

        function toggleAll(state) {
            for (let i = 1; i <= 6; i++) toggleLED(i, state);
            fetch(`/led/auto/${state ? 'on' : 'off'}`);
        }
    </script>

</body>

</html>
